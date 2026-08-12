<?php

declare(strict_types=1);

namespace Tests\Database;

use App\Models\BadgeModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\Database\Seeds\TestDataSeeder;

/**
 * @internal
 */
final class BadgeModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $seed = TestDataSeeder::class;

    private BadgeModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new BadgeModel();
    }

    private function aliceId(): int
    {
        return (int) $this->db->table('users')->where('username', 'alice')->get()->getRow()->id;
    }

    private function bobId(): int
    {
        return (int) $this->db->table('users')->where('username', 'bob')->get()->getRow()->id;
    }

    private function aliceCiId(): int
    {
        $aliceSapp = (int) $this->db->table('projects')
            ->where('user_id', $this->aliceId())
            ->where('name', 'sapp')
            ->get()
            ->getRow()
            ->id;

        return (int) $this->db->table('categories')
            ->where('project_id', $aliceSapp)
            ->where('name', 'CI')
            ->get()
            ->getRow()
            ->id;
    }

    public function testForCategoryReturnsBadgesForOwnedCategory(): void
    {
        $badges = $this->model->forCategory($this->aliceCiId(), $this->aliceId());

        $this->assertCount(2, $badges);
        $this->assertSame('Production build', $badges[0]->label);
        $this->assertSame('Lint', $badges[1]->label);
    }

    public function testForCategoryReturnsEmptyForOtherUser(): void
    {
        $this->assertSame([], $this->model->forCategory($this->aliceCiId(), $this->bobId()));
    }

    public function testForCategoryReturnsEmptyForUnknownCategory(): void
    {
        $this->assertSame([], $this->model->forCategory(99999, $this->aliceId()));
    }

    public function testFindOwnedReturnsBadgeForOwner(): void
    {
        $badgeId = (int) $this->db->table('badges')
            ->where('category_id', $this->aliceCiId())
            ->where('label', 'Production build')
            ->get()
            ->getRow()
            ->id;

        $found = $this->model->findOwned($badgeId, $this->aliceId());
        $this->assertNotNull($found);
        $this->assertSame('production.yml', $found->workflow_file);
    }

    public function testFindOwnedReturnsNullForOtherUser(): void
    {
        $badgeId = (int) $this->db->table('badges')
            ->where('category_id', $this->aliceCiId())
            ->where('label', 'Production build')
            ->get()
            ->getRow()
            ->id;

        $this->assertNull($this->model->findOwned($badgeId, $this->bobId()));
    }

    public function testFindOwnedReturnsNullForUnknownBadge(): void
    {
        $this->assertNull($this->model->findOwned(99999, $this->aliceId()));
    }
}
