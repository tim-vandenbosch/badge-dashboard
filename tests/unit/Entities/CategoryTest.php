<?php

declare(strict_types=1);

namespace Tests\Unit\Entities;

use App\Entities\Category;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CategoryTest extends CIUnitTestCase
{
    public function testCastsAreApplied(): void
    {
        $category = new Category([
            'project_id' => '5',
            'sort_order' => '2',
        ]);

        $this->assertSame(5, $category->project_id);
        $this->assertSame(2, $category->sort_order);
    }

    public function testDefaultSortOrderIsZero(): void
    {
        $category = new Category();

        $this->assertSame(0, $category->sort_order);
    }
}
