<?php

declare(strict_types=1);

namespace Tests\unit\Models;

use App\Entities\Badge;
use App\Models\BadgeModel;
use App\Models\CategoryModel;
use App\Models\ProjectModel;
use Tests\Support\DatabaseTestCase;

/**
 * @internal
 */
final class BadgeModelTest extends DatabaseTestCase
{
    private BadgeModel $badges;
    private CategoryModel $categories;
    private ProjectModel $projects;

    protected function setUp(): void
    {
        parent::setUp();
        $this->badges     = new BadgeModel();
        $this->categories = new CategoryModel();
        $this->projects   = new ProjectModel();
    }

    private function makeProjectAndCategory(int $userId): int
    {
        $projectId = $this->projects->insert([
            'user_id'      => $userId,
            'name'         => 'project',
            'github_owner' => 'me',
            'github_repo'  => 'project',
        ], true);

        return $this->categories->insert([
            'project_id' => $projectId,
            'name'       => 'CI',
        ], true);
    }

    public function testForCategoryReturnsEmptyByDefault(): void
    {
        $user = $this->createUser();
        $catId = $this->makeProjectAndCategory((int) $user->id);

        $this->assertSame([], $this->badges->forCategory($catId, (int) $user->id));
    }

    public function testInsertReturnsBadgeEntity(): void
    {
        $user = $this->createUser();
        $catId = $this->makeProjectAndCategory((int) $user->id);

        $id = $this->badges->insert([
            'category_id'   => $catId,
            'label'         => 'Production build',
            'workflow_file' => 'production.yml',
        ], true);

        $row = $this->badges->find($id);
        $this->assertInstanceOf(Badge::class, $row);
        $this->assertSame('Production build', $row->label);
        $this->assertSame('production.yml', $row->workflow_file);
    }

    public function testFindOwnedReturnsBadgeWhenOwnerMatches(): void
    {
        $user = $this->createUser();
        $catId = $this->makeProjectAndCategory((int) $user->id);

        $id = $this->badges->insert([
            'category_id'   => $catId,
            'label'         => 'Production build',
            'workflow_file' => 'production.yml',
        ], true);

        $row = $this->badges->findOwned($id, (int) $user->id);
        $this->assertNotNull($row);
        $this->assertSame('Production build', $row->label);
    }

    public function testFindOwnedBlocksOtherUsers(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');

        $catId = $this->makeProjectAndCategory((int) $owner->id);
        $id = $this->badges->insert([
            'category_id'   => $catId,
            'label'         => 'secret',
            'workflow_file' => 'secret.yml',
        ], true);

        $this->assertNull($this->badges->findOwned($id, (int) $intruder->id));
    }

    public function testFindOwnedReturnsNullForMissingRow(): void
    {
        $user = $this->createUser();

        $this->assertNull($this->badges->findOwned(99_999, (int) $user->id));
    }

    public function testForCategoryListsBadges(): void
    {
        $user = $this->createUser();
        $catId = $this->makeProjectAndCategory((int) $user->id);

        $this->badges->insert([
            'category_id'   => $catId,
            'label'         => 'Production build',
            'workflow_file' => 'production.yml',
        ]);
        $this->badges->insert([
            'category_id'   => $catId,
            'label'         => 'CI',
            'workflow_file' => 'ci.yml',
        ]);

        $rows = $this->badges->forCategory($catId, (int) $user->id);

        $this->assertCount(2, $rows);
    }

    public function testUpdateChangesLabel(): void
    {
        $user = $this->createUser();
        $catId = $this->makeProjectAndCategory((int) $user->id);

        $id = $this->badges->insert([
            'category_id'   => $catId,
            'label'         => 'old',
            'workflow_file' => 'production.yml',
        ], true);

        $this->badges->update($id, ['label' => 'new']);

        $row = $this->badges->find($id);
        $this->assertSame('new', $row->label);
    }

    public function testDeleteRemovesBadge(): void
    {
        $user = $this->createUser();
        $catId = $this->makeProjectAndCategory((int) $user->id);

        $id = $this->badges->insert([
            'category_id'   => $catId,
            'label'         => 'gone',
            'workflow_file' => 'production.yml',
        ], true);

        $this->badges->delete($id);

        $this->assertNull($this->badges->findOwned($id, (int) $user->id));
    }
}