<?php

declare(strict_types=1);

namespace Tests\unit\Entities;

use App\Entities\Badge;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class BadgeTest extends CIUnitTestCase
{
    public function testGetActionUrlBuildsFromOwnerRepoAndFile(): void
    {
        $badge = new Badge([
            'workflow_file' => 'production.yml',
        ]);

        $expected = 'https://github.com/e-torch-eu/sapp/actions/workflows/production.yml';

        $this->assertSame($expected, $badge->getActionUrl('e-torch-eu', 'sapp'));
    }

    public function testGetActionUrlSupportsNestedPaths(): void
    {
        $badge = new Badge([
            'workflow_file' => 'ci/build.yml',
        ]);

        $this->assertSame(
            'https://github.com/me/repo/actions/workflows/ci/build.yml',
            $badge->getActionUrl('me', 'repo')
        );
    }

    public function testGetActionUrlReturnsFullUrlVerbatim(): void
    {
        $url = 'https://github.com/tobemanaged/invoice.prosite.be/actions/workflows/ci.yml';

        $badge = new Badge([
            'workflow_file' => $url,
        ]);

        // When the workflow_file is already a full URL, it should be returned as-is,
        // ignoring the owner/repo passed in (they are irrelevant in this case).
        $this->assertSame($url, $badge->getActionUrl('e-torch-eu', 'sapp'));
    }

    public function testGetBadgeUrlAppendsBadgeSvgToActionUrl(): void
    {
        $badge = new Badge([
            'workflow_file' => 'production.yml',
        ]);

        $this->assertSame(
            'https://github.com/e-torch-eu/sapp/actions/workflows/production.yml/badge.svg',
            $badge->getBadgeUrl('e-torch-eu', 'sapp')
        );
    }

    public function testGetBadgeUrlForFullActionUrl(): void
    {
        $badge = new Badge([
            'workflow_file' => 'https://github.com/me/repo/actions/workflows/ci.yml',
        ]);

        $this->assertSame(
            'https://github.com/me/repo/actions/workflows/ci.yml/badge.svg',
            $badge->getBadgeUrl('someone', 'else')
        );
    }
}