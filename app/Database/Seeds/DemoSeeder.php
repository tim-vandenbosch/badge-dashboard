<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use App\Models\CategoryModel;
use App\Models\ProjectModel;
use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Models\UserModel;

final class DemoSeeder extends Seeder
{
    public function run(): void
    {
        /** @var UserModel $users */
        $users = model(UserModel::class);

        $email    = 'demo@example.com';
        $username = 'demo';
        $password = 'password1234';

        $existing = $users->findByCredentials(['email' => $email]);

        if ($existing === null) {
            $user = $users->createNewUser([
                'username' => $username,
                'email'    => $email,
                'password' => $password,
            ]);
            $users->save($user);
            $user = $users->findById($users->getInsertID());
            $users->addToDefaultGroup($user);

            echo "Created demo user ({$email} / {$password})\n";
        } else {
            $user = $existing;
            echo "Demo user already exists ({$email})\n";
        }

        $projectModel = model(ProjectModel::class);
        $hasProject = $projectModel->where('user_id', $user->id)->first();

        if ($hasProject === null) {
            $projectId = $projectModel->insert([
                'user_id'      => $user->id,
                'name'         => 'sapp',
                'github_owner' => 'e-torch-eu',
                'github_repo'  => 'sapp',
                'sort_order'   => 0,
            ], true);

            $categoryModel = model(CategoryModel::class);
            $categoryId = $categoryModel->insert([
                'project_id' => $projectId,
                'name'       => 'CI',
                'sort_order' => 0,
            ], true);

            $badgeModel = model(\App\Models\BadgeModel::class);
            $badgeModel->insert([
                'category_id'   => $categoryId,
                'label'         => 'Production build',
                'workflow_file' => 'production.yml',
                'sort_order'    => 0,
            ]);

            echo "Seeded project e-torch-eu/sapp with one category and one badge.\n";
        } else {
            echo "Project already exists for demo user, skipping.\n";
        }
    }
}
