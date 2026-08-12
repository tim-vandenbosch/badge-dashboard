<?php

declare(strict_types=1);

namespace Tests\unit\Models;

use App\Models\BadgeModel;
use App\Models\CategoryModel;
use App\Models\ProjectModel;
use Tests\Support\DatabaseTestCase;

/**
 * @internal
 */
final class CategoryModelTest extends DatabaseTestCase
{
    private CategoryModel $categories;
    private ProjectModel $projects;
    private BadgeModel $badges;

    protected function setUp(): void
    {
        parent::setUp();
        $this->categories = new CategoryModel();
        $this->projects   = new ProjectModel();
        $this->badges     = new BadgeModel();
    }

    private function makeProject(int $userId): int
    {
        return $this->projects->insert([
            'user_id'      => $userId,
            'name'         => 'project',
            'github_owner' => 'me',
            'github_repo'  => 'project',
        ], true);
    }

    public function testForProjectReturnsEmptyWhenNoCategories(): void
    {
        $user = $this->createUser();
        $projectId = $this->makeProject((int) $user->id);

        $this->assertSame([], $this->categories->forProject($projectId, (int) $user->id));
    }

    public function testInsertAndFindOwnedReturnsCategory(): void
    {
        $user = $this->createUser();
        $projectId = $this->makeProject((int) $user->id);

        $id = $this->categories->insert([
            'project_id' => $projectId,
            'name'       => 'CI',
            'sort_order' => 0,
        ], true);

        $this->assertIsInt($id);

        $row = $this->categories->findOwned($id, (int) $user->id);
        $this->assertNotNull($row);
        $this->assertSame('CI', $row->name);
        $this->assertSame($projectId, (int) $row->project_id);
    }

    public function testFindOwnedBlocksOtherUsers(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');

        $projectId = $this->makeProject((int) $owner->id);
        $id = $this->categories->insert([
            'project_id' => $projectId,
            'name'       => 'private',
        ], true);

        $this->assertNull($this->categories->findOwned($id, (int) $intruder->id));
    }

    public function testFindOwnedReturnsNullForMissingRow(): void
    {
        $user = $this->createUser();

        $this->assertNull($this->categories->findOwned(99_999, (int) $user->id));
    }

    public function testForProjectDoesNotIncludeBadges(): void
    {
        // CategoryModel::forProject() returns plain categories — only
        // ProjectModel::forUser() chains in badges. This test pins that
        // contract so it doesn't silently change.
        $user = $this->createUser();
        $projectId = $this->makeProject((int) $user->id);

        $catId = $this->categories->insert([
            'project_id' => $projectId,
            'name'       => 'CI',
        ], true);

        $this->badges->insert([
            'category_id'   => $catId,
            'label'         => 'Production build',
            'workflow_file' => 'production.yml',
        ]);

        $rows = $this->categories->forProject($projectId, (int) $user->id);

        $this->assertCount(1, $rows);
        $this->assertSame('CI', $rows[0]->name);
        // badges is NOT populated by forProject().
        $this->assertNull($rows[0]->badges ?? null);
    }

    public function testUpdateRenamesCategory(): void
    {
        $user = $this->createUser();
        $projectId = $this->makeProject((int) $user->id);

        $id = $this->categories->insert([
            'project_id' => $projectId,
            'name'       => 'old',
        ], true);

        $this->categories->update($id, ['name' => 'new']);

        $row = $this->categories->findOwned($id, (int) $user->id);
        $this->assertSame('new', $row->name);
    }

    public function testDeleteRemovesCategory(): void
    {
        $user = $this->createUser();
        $projectId = $this->makeProject((int) $user->id);

        $id = $this->categories->insert([
            'project_id' => $projectId,
            'name'       => 'gone',
        ], true);

        $this->categories->delete($id);

        $this->assertNull($this->categories->findOwned($id, (int) $user->id));
    }
}