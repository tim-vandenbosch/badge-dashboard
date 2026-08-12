<?php

declare(strict_types=1);

namespace App\Models;

use App\Entities\Project;
use CodeIgniter\Model;

final class ProjectModel extends Model
{
    protected $table         = 'projects';
    protected $primaryKey    = 'id';
    protected $returnType    = Project::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id',
        'name',
        'github_owner',
        'github_repo',
        'sort_order',
    ];

    /**
     * Return projects owned by the current user with their categories and
     * categories' badges, sorted by sort_order and name.
     */
    public function forUser(int $userId): array
    {
        $projects = $this->where('user_id', $userId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();

        if ($projects === []) {
            return [];
        }

        $categoryModel = model(CategoryModel::class);
        $badgeModel    = model(BadgeModel::class);

        foreach ($projects as $project) {
            $categories = $categoryModel
                ->where('project_id', $project->id)
                ->orderBy('sort_order', 'ASC')
                ->orderBy('name', 'ASC')
                ->findAll();

            foreach ($categories as $category) {
                $category->badges = $badgeModel
                    ->where('category_id', $category->id)
                    ->orderBy('sort_order', 'ASC')
                    ->orderBy('label', 'ASC')
                    ->findAll();
            }

            $project->categories = $categories;
        }

        return $projects;
    }

    public function findOwned(int $id, int $userId): ?Project
    {
        return $this->where('id', $id)
            ->where('user_id', $userId)
            ->first();
    }
}
