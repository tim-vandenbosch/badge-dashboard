<?php

declare(strict_types=1);

namespace Tests\Database;

use App\Models\CategoryModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\Database\Seeds\TestDataSeeder;

/**
 * @internal
 */
final class CategoryModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $seed = TestDataSeeder::class;

    private CategoryModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new CategoryModel();
    }

    private function aliceId(): int
    {
        return (int) $this->db->table('users')->where('username', 'alice')->get()->getRow()->id;
    }

    private function bobId(): int
    {
        return (int) $this->db->table('users')->where('username', 'bob')->get()->getRow()->id;
    }

    private function aliceSappId(): int
    {
        return (int) $this->db->table('projects')
            ->where('user_id', $this->aliceId())
            ->where('name', 'sapp')
            ->get()
            ->getRow()
            ->id;
    }

    public function testForProjectReturnsCategoriesForOwnedProject(): void
    {
        $categories = $this->model->forProject($this->aliceSappId(), $this->aliceId());

        $this->assertCount(2, $categories);
        $this->assertSame('CI', $categories[0]->name);
        $this->assertSame('Deploy', $categories[1]->name);
    }

    public function testForProjectReturnsEmptyForNonOwner(): void
    {
        $this->assertSame([], $this->model->forProject($this->aliceSappId(), $this->bobId()));
    }

    public function testForProjectReturnsEmptyForUnknownProject(): void
    {
        $this->assertSame([], $this->model->forProject(99999, $this->aliceId()));
    }

    public function testFindOwnedReturnsCategoryForOwner(): void
    {
        $ciId = (int) $this->db->table('categories')
            ->where('project_id', $this->aliceSappId())
            ->where('name', 'CI')
            ->get()
            ->getRow()
            ->id;

        $found = $this->model->findOwned($ciId, $this->aliceId());
        $this->assertNotNull($found);
        $this->assertSame('CI', $found->name);
    }

    public function testFindOwnedReturnsNullForOtherUser(): void
    {
        $ciId = (int) $this->db->table('categories')
            ->where('project_id', $this->aliceSappId())
            ->where('name', 'CI')
            ->get()
            ->getRow()
            ->id;

        $this->assertNull($this->model->findOwned($ciId, $this->bobId()));
    }

    public function testFindOwnedReturnsNullForUnknownCategory(): void
    {
        $this->assertNull($this->model->findOwned(99999, $this->aliceId()));
    }
}
