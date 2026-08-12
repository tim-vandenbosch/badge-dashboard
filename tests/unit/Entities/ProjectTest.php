<?php

declare(strict_types=1);

namespace Tests\Unit\Entities;

use App\Entities\Project;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ProjectTest extends CIUnitTestCase
{
    public function testGetActionsUrlBuildsFromOwnerAndRepo(): void
    {
        $project = new Project([
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'sapp',
        ]);

        $this->assertSame(
            'https://github.com/e-torch-eu/sapp/actions',
            $project->getActionsUrl(),
        );
    }

    public function testGetActionsUrlWithDashesAndDots(): void
    {
        $project = new Project([
            'github_owner' => 'Some-Owner_1',
            'github_repo'  => 'mixed.name',
        ]);

        $this->assertSame(
            'https://github.com/Some-Owner_1/mixed.name/actions',
            $project->getActionsUrl(),
        );
    }

    public function testCastsAreApplied(): void
    {
        $project = new Project([
            'user_id'    => '42',
            'sort_order' => '3',
        ]);

        $this->assertSame(42, $project->user_id);
        $this->assertSame(3, $project->sort_order);
    }
}
