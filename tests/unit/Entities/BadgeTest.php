<?php

declare(strict_types=1);

namespace Tests\Unit\Entities;

use App\Entities\Badge;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class BadgeTest extends CIUnitTestCase
{
    public function testGetActionUrlBuildsFromPlainWorkflowFile(): void
    {
        $badge = new Badge(['workflow_file' => 'ci.yml']);

        $this->assertSame(
            'https://github.com/octocat/hello-world/actions/workflows/ci.yml',
            $badge->getActionUrl('octocat', 'hello-world'),
        );
    }

    public function testGetActionUrlPreservesLeadingSlashInPath(): void
    {
        $badge = new Badge(['workflow_file' => '/sub/ci.yml']);

        $this->assertSame(
            'https://github.com/octocat/hello-world/actions/workflows/sub/ci.yml',
            $badge->getActionUrl('octocat', 'hello-world'),
        );
    }

    public function testGetActionUrlSupportsNestedWorkflowPath(): void
    {
        $badge = new Badge(['workflow_file' => 'ci/build.yml']);

        $this->assertSame(
            'https://github.com/owner/repo/actions/workflows/ci/build.yml',
            $badge->getActionUrl('owner', 'repo'),
        );
    }

    public function testGetActionUrlReturnsFullUrlVerbatim(): void
    {
        $full = 'https://github.com/octocat/hello-world/actions/workflows/release.yml';
        $badge = new Badge(['workflow_file' => $full]);

        $this->assertSame($full, $badge->getActionUrl('octocat', 'hello-world'));
    }

    public function testGetActionUrlReturnsFullUrlEvenWhenOwnerDiffers(): void
    {
        // A full URL is always used as-is; the owner/repo parameters are
        // ignored for that case. This guards the "trust the user" contract.
        $full = 'https://github.com/foo/bar/actions/workflows/ci.yml';
        $badge = new Badge(['workflow_file' => $full]);

        $this->assertSame($full, $badge->getActionUrl('someone-else', 'elsewhere'));
    }

    public function testGetActionUrlHandlesEmptyWorkflowFile(): void
    {
        $badge = new Badge(['workflow_file' => '']);

        $this->assertSame(
            'https://github.com/owner/repo/actions/workflows/',
            $badge->getActionUrl('owner', 'repo'),
        );
    }

    public function testGetActionUrlIsCaseInsensitiveOnScheme(): void
    {
        $badge = new Badge(['workflow_file' => 'HTTPS://github.com/owner/repo/actions/workflows/ci.yml']);

        $this->assertSame(
            'HTTPS://github.com/owner/repo/actions/workflows/ci.yml',
            $badge->getActionUrl('ignored', 'ignored'),
        );
    }

    public function testGetBadgeUrlAppendsBadgeSvgForPlainFile(): void
    {
        $badge = new Badge(['workflow_file' => 'ci.yml']);

        $this->assertSame(
            'https://github.com/octocat/hello-world/actions/workflows/ci.yml/badge.svg',
            $badge->getBadgeUrl('octocat', 'hello-world'),
        );
    }

    public function testGetBadgeUrlForFullUrlDoesNotDoubleAppend(): void
    {
        // For a URL that already includes /actions/workflows/, the badge
        // helper appends /badge.svg exactly once.
        $full = 'https://github.com/octocat/hello-world/actions/workflows/ci.yml';
        $badge = new Badge(['workflow_file' => $full]);

        $this->assertSame(
            'https://github.com/octocat/hello-world/actions/workflows/ci.yml/badge.svg',
            $badge->getBadgeUrl('octocat', 'hello-world'),
        );
    }

    public function testSortOrderCastsToInteger(): void
    {
        $badge = new Badge(['sort_order' => '7']);

        $this->assertSame(7, $badge->sort_order);
    }
}
