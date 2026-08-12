<?php

declare(strict_types=1);

namespace Tests\unit\Models;

use App\Entities\Project;
use App\Models\CategoryModel;
use App\Models\ProjectModel;
use Tests\Support\DatabaseTestCase;

/**
 * @internal
 */
final class ProjectModelTest extends DatabaseTestCase
{
    private ProjectModel $projects;

    protected function setUp(): void
    {
        parent::setUp();
        $this->projects = new ProjectModel();
    }

    public function testForUserReturnsEmptyForNewUser(): void
    {
        $user = $this->createUser();

        $result = $this->projects->forUser((int) $user->id);

        $this->assertSame([], $result);
    }

    public function testInsertAndFindOwned(): void
    {
        $user = $this->createUser();

        $id = $this->projects->insert([
            'user_id'      => $user->id,
            'name'         => 'sapp',
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'sapp',
            'sort_order'   => 0,
        ], true);

        $this->assertIsInt($id);
        $this->assertGreaterThan(0, $id);

        $row = $this->projects->findOwned($id, (int) $user->id);
        $this->assertInstanceOf(Project::class, $row);
        $this->assertSame('sapp', $row->name);
        $this->assertSame('e-torch-eu', $row->github_owner);
        $this->assertSame('sapp', $row->github_repo);
        $this->assertSame(0, $row->sort_order);
    }

    public function testFindOwnedBlocksOtherUsers(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');

        $id = $this->projects->insert([
            'user_id'      => $owner->id,
            'name'         => 'private',
            'github_owner' => 'someone',
            'github_repo'  => 'private-repo',
        ], true);

        $this->assertNull($this->projects->findOwned($id, (int) $intruder->id));
    }

    public function testFindOwnedReturnsNullForMissingRow(): void
    {
        $user = $this->createUser();

        $this->assertNull($this->projects->findOwned(99_999, (int) $user->id));
    }

    public function testForUserReturnsProjectsWithCategoriesAndBadges(): void
    {
        $user = $this->createUser();
        $categories = new CategoryModel();

        $projectId = $this->projects->insert([
            'user_id'      => $user->id,
            'name'         => 'p1',
            'github_owner' => 'me',
            'github_repo'  => 'p1',
        ], true);

        $categories->insert([
            'project_id' => $projectId,
            'name'       => 'CI',
        ], true);

        $result = $this->projects->forUser((int) $user->id);

        $this->assertCount(1, $result);
        $project = $result[0];
        $this->assertSame('p1', $project->name);
        $this->assertIsArray($project->categories);
        $this->assertCount(1, $project->categories);
        $this->assertSame('CI', $project->categories[0]->name);
        $this->assertIsArray($project->categories[0]->badges);
        $this->assertSame([], $project->categories[0]->badges);
    }

    public function testForUserScopingDoesNotLeakAcrossUsers(): void
    {
        $a = $this->createUser('a@example.com');
        $b = $this->createUser('b@example.com');

        $this->projects->insert([
            'user_id'      => $a->id,
            'name'         => 'a-only',
            'github_owner' => 'a',
            'github_repo'  => 'repo-a',
        ], true);
        $this->projects->insert([
            'user_id'      => $b->id,
            'name'         => 'b-only',
            'github_owner' => 'b',
            'github_repo'  => 'repo-b',
        ], true);

        $aResult = $this->projects->forUser((int) $a->id);
        $bResult = $this->projects->forUser((int) $b->id);

        $this->assertCount(1, $aResult);
        $this->assertCount(1, $bResult);
        $this->assertSame('a-only', $aResult[0]->name);
        $this->assertSame('b-only', $bResult[0]->name);
    }

    public function testUpdateChangesFields(): void
    {
        $user = $this->createUser();
        $id = $this->projects->insert([
            'user_id'      => $user->id,
            'name'         => 'old',
            'github_owner' => 'me',
            'github_repo'  => 'old',
        ], true);

        $this->projects->update($id, ['name' => 'new']);

        $row = $this->projects->findOwned($id, (int) $user->id);
        $this->assertSame('new', $row->name);
    }

    public function testDeleteSoftDeletesRow(): void
    {
        $user = $this->createUser();
        $id = $this->projects->insert([
            'user_id'      => $user->id,
            'name'         => 'gone',
            'github_owner' => 'me',
            'github_repo'  => 'gone',
        ], true);

        $this->projects->delete($id);

        $this->assertNull($this->projects->findOwned($id, (int) $user->id));
    }
}