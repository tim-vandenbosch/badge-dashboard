<?php

declare(strict_types=1);

namespace App\Models;

use App\Entities\Category;
use CodeIgniter\Model;

final class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = Category::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $allowedFields = [
        'project_id',
        'name',
        'sort_order',
    ];

    public function forProject(int $projectId, int $userId): array
    {
        $projectModel = model(ProjectModel::class);
        $project = $projectModel->findOwned($projectId, $userId);

        if ($project === null) {
            return [];
        }

        return $this->where('project_id', $projectId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    public function findOwned(int $id, int $userId): ?Category
    {
        $category = $this->find($id);
        if ($category === null) {
            return null;
        }

        $projectModel = model(ProjectModel::class);
        if ($projectModel->findOwned($category->project_id, $userId) === null) {
            return null;
        }

        return $category;
    }
}
