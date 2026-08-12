<?php

declare(strict_types=1);

namespace Tests\unit\Entities;

use App\Entities\Category;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 *
 * The Category entity has no helper methods — these tests simply ensure the
 * entity is constructible and casts values the way a consumer would expect.
 */
final class CategoryTest extends CIUnitTestCase
{
    public function testConstructsFromArray(): void
    {
        $category = new Category([
            'id'         => 1,
            'project_id' => 2,
            'name'       => 'CI',
        ]);

        $this->assertSame(1, (int) $category->id);
        $this->assertSame(2, (int) $category->project_id);
        $this->assertSame('CI', $category->name);
    }
}