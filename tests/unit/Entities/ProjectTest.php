<?php

declare(strict_types=1);

namespace Tests\unit\Entities;

use App\Entities\Project;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ProjectTest extends CIUnitTestCase
{
    public function testGetActionsUrlBuildsFromOwnerRepo(): void
    {
        $project = new Project([
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'sapp',
        ]);

        $this->assertSame(
            'https://github.com/e-torch-eu/sapp/actions',
            $project->getActionsUrl()
        );
    }

    public function testGetActionsUrlHandlesUnderscoredRepoNames(): void
    {
        $project = new Project([
            'github_owner' => 'tobemanaged',
            'github_repo'  => 'invoice.prosite.be',
        ]);

        $this->assertSame(
            'https://github.com/tobemanaged/invoice.prosite.be/actions',
            $project->getActionsUrl()
        );
    }
}