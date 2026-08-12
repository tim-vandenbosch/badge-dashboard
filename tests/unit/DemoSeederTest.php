<?php

declare(strict_types=1);

namespace Tests\unit;

use App\Database\Seeds\DemoSeeder;
use App\Models\BadgeModel;
use App\Models\CategoryModel;
use App\Models\ProjectModel;
use CodeIgniter\Shield\Models\UserModel;
use Tests\Support\DatabaseTestCase;

/**
 * @internal
 *
 * Verifies the DemoSeeder:
 *  - creates the demo user (idempotently on first run)
 *  - creates the e-torch-eu/sapp project
 *  - creates the CI category
 *  - creates the Production build badge
 *  - can be re-run without duplication
 */
final class DemoSeederTest extends DatabaseTestCase
{
    protected $seed = DemoSeeder::class;

    public function testSeedCreatesDemoUser(): void
    {
        $users = model(UserModel::class);
        $user  = $users->findByCredentials(['email' => 'demo@example.com']);

        $this->assertNotNull($user, 'Demo user should exist after seeding.');
        $this->assertSame('demo@example.com', $user->email);
    }

    public function testSeedCreatesSappProject(): void
    {
        $user = model(UserModel::class)->findByCredentials(['email' => 'demo@example.com']);
        $this->assertNotNull($user);

        $projects = (new ProjectModel())->forUser((int) $user->id);
        $this->assertCount(1, $projects);
        $this->assertSame('e-torch-eu', $projects[0]->github_owner);
        $this->assertSame('sapp',       $projects[0]->github_repo);
    }

    public function testSeedCreatesCICategory(): void
    {
        $user  = model(UserModel::class)->findByCredentials(['email' => 'demo@example.com']);
        $this->assertNotNull($user);

        $projectModel  = new ProjectModel();
        $categoryModel = new CategoryModel();

        $projects   = $projectModel->forUser((int) $user->id);
        $categories = $categoryModel->forProject((int) $projects[0]->id, (int) $user->id);

        $this->assertCount(1, $categories);
        $this->assertSame('CI', $categories[0]->name);
    }

    public function testSeedCreatesProductionBuildBadge(): void
    {
        $user  = model(UserModel::class)->findByCredentials(['email' => 'demo@example.com']);
        $this->assertNotNull($user);

        $projectModel  = new ProjectModel();
        $categoryModel = new CategoryModel();
        $badgeModel    = new BadgeModel();

        $projects   = $projectModel->forUser((int) $user->id);
        $categories = $categoryModel->forProject((int) $projects[0]->id, (int) $user->id);
        $badges     = $badgeModel->forCategory((int) $categories[0]->id, (int) $user->id);

        $this->assertCount(1, $badges);
        $this->assertSame('Production build', $badges[0]->label);
        $this->assertSame('production.yml',    $badges[0]->workflow_file);
    }

    public function testSeedIsIdempotent(): void
    {
        $user = model(UserModel::class)->findByCredentials(['email' => 'demo@example.com']);
        $this->assertNotNull($user);

        $projectModel = new ProjectModel();
        $beforeCount  = count($projectModel->forUser((int) $user->id));

        // Re-run the same seeder.
        $seeder = \Config\Database::seeder();
        $seeder->call(DemoSeeder::class);

        $afterCount = count($projectModel->forUser((int) $user->id));

        $this->assertSame($beforeCount, $afterCount);
    }
}