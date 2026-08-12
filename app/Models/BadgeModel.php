<?php

declare(strict_types=1);

namespace App\Models;

use App\Entities\Badge;
use CodeIgniter\Model;

final class BadgeModel extends Model
{
    protected $table         = 'badges';
    protected $primaryKey    = 'id';
    protected $returnType    = Badge::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id',
        'label',
        'workflow_file',
        'sort_order',
    ];

    public function forCategory(int $categoryId, int $userId): array
    {
        $categoryModel = model(CategoryModel::class);
        if ($categoryModel->findOwned($categoryId, $userId) === null) {
            return [];
        }

        return $this->where('category_id', $categoryId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('label', 'ASC')
            ->findAll();
    }

    public function findOwned(int $id, int $userId): ?Badge
    {
        $badge = $this->find($id);
        if ($badge === null) {
            return null;
        }

        $categoryModel = model(CategoryModel::class);
        if ($categoryModel->findOwned($badge->category_id, $userId) === null) {
            return null;
        }

        return $badge;
    }
}
