<?php

declare(strict_types=1);

namespace Tests\Database;

use App\Models\ProjectModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\Database\Seeds\TestDataSeeder;

/**
 * @internal
 */
final class ProjectModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $seed = TestDataSeeder::class;

    private ProjectModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new ProjectModel();
    }

    public function testForUserReturnsOnlyProjectsForThatUser(): void
    {
        $aliceId = $this->db->table('users')->where('username', 'alice')->get()->getRow()->id;
        $bobId   = $this->db->table('users')->where('username', 'bob')->get()->getRow()->id;

        $aliceProjects = $this->model->forUser((int) $aliceId);
        $bobProjects   = $this->model->forUser((int) $bobId);

        $this->assertCount(3, $aliceProjects, 'Alice has three seeded projects');
        $this->assertCount(1, $bobProjects, 'Bob has one seeded project');
    }

    public function testForUserAttachesCategoriesAndBadges(): void
    {
        $aliceId = (int) $this->db->table('users')->where('username', 'alice')->get()->getRow()->id;

        $projects = $this->model->forUser($aliceId);

        // The sapp project has 2 categories (CI, Deploy)
        $sapp = null;
        foreach ($projects as $p) {
            if ($p->name === 'sapp') {
                $sapp = $p;
                break;
            }
        }
        $this->assertNotNull($sapp);
        $this->assertCount(2, $sapp->categories);

        // Categories should be sorted by sort_order: CI(0), Deploy(1)
        $this->assertSame('CI', $sapp->categories[0]->name);
        $this->assertSame('Deploy', $sapp->categories[1]->name);

        // CI has 2 badges, Deploy has 1
        $this->assertCount(2, $sapp->categories[0]->badges);
        $this->assertCount(1, $sapp->categories[1]->badges);

        // Badges are sorted by sort_order: Production build(0), Lint(1)
        $this->assertSame('Production build', $sapp->categories[0]->badges[0]->label);
        $this->assertSame('Lint', $sapp->categories[0]->badges[1]->label);
    }

    public function testForUserEmptyResultForUnknownUser(): void
    {
        $this->assertSame([], $this->model->forUser(99999));
    }

    public function testForUserExcludesSoftDeletedProjects(): void
    {
        $aliceId = (int) $this->db->table('users')->where('username', 'alice')->get()->getRow()->id;

        // Create a throwaway project just for this test so other tests
        // (which assume the seeded fixture) are unaffected by the delete.
        $newId = $this->model->insert([
            'user_id'      => $aliceId,
            'name'         => 'throwaway-' . uniqid(),
            'github_owner' => 'alice',
            'github_repo'  => 'throwaway',
        ], true);

        $before = $this->model->forUser($aliceId);
        $this->assertNotEmpty(array_filter($before, static fn ($p) => $p->id === $newId));

        // Soft delete: with $useSoftDeletes=true the row stays in the
        // table but `find*` excludes it.
        $this->model->delete($newId);

        $after = $this->model->forUser($aliceId);
        $this->assertEmpty(array_filter($after, static fn ($p) => $p->id === $newId));
    }

    public function testFindOwnedReturnsProjectForOwner(): void
    {
        $aliceId = (int) $this->db->table('users')->where('username', 'alice')->get()->getRow()->id;
        $sapp = $this->db->table('projects')
            ->where('user_id', $aliceId)
            ->where('name', 'sapp')
            ->get()
            ->getRow();

        $found = $this->model->findOwned((int) $sapp->id, $aliceId);
        $this->assertNotNull($found);
        $this->assertSame('sapp', $found->name);
    }

    public function testFindOwnedReturnsNullForOtherUser(): void
    {
        $aliceId = (int) $this->db->table('users')->where('username', 'alice')->get()->getRow()->id;
        $bobId   = (int) $this->db->table('users')->where('username', 'bob')->get()->getRow()->id;
        $sapp = $this->db->table('projects')
            ->where('user_id', $aliceId)
            ->where('name', 'sapp')
            ->get()
            ->getRow();

        $this->assertNull($this->model->findOwned((int) $sapp->id, $bobId));
    }

    public function testFindOwnedReturnsNullForUnknownProject(): void
    {
        $aliceId = (int) $this->db->table('users')->where('username', 'alice')->get()->getRow()->id;
        $this->assertNull($this->model->findOwned(99999, $aliceId));
    }
}
