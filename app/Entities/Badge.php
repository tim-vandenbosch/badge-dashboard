<?php

declare(strict_types=1);

namespace App\Entities;

use CodeIgniter\Entity\Entity;

final class Badge extends Entity
{
    protected $attributes = [
        'id'            => null,
        'category_id'   => null,
        'label'         => null,
        'workflow_file' => null,
        'sort_order'    => 0,
        'created_at'    => null,
        'updated_at'    => null,
        'deleted_at'    => null,
    ];

    protected $casts = [
        'id'          => 'integer',
        'category_id' => 'integer',
        'sort_order'  => 'integer',
    ];

    protected $datamap = [];

    /**
     * Build the badge image URL. If workflow_file is a full GitHub
     * Actions URL (.../actions/workflows/<file>), use it directly.
     * Otherwise build it from the project's owner/repo + the file path.
     */
    public function getBadgeUrl(string $owner, string $repo): string
    {
        $base = $this->getActionUrl($owner, $repo);
        if (str_contains($base, '/actions/workflows/')) {
            return $base . '/badge.svg';
        }
        return $base;
    }

    /**
     * Resolve the action URL. workflow_file is either:
     * - a full URL (https://github.com/owner/repo/actions/workflows/<file>), used as-is
     * - a plain file path (ci.yml, ci/build.yml), combined with owner/repo
     */
    public function getActionUrl(string $owner, string $repo): string
    {
        $wf = (string) ($this->workflow_file ?? '');
        if (preg_match('#^https?://#i', $wf)) {
            return $wf;
        }
        return 'https://github.com/' . $owner . '/' . $repo
             . '/actions/workflows/' . ltrim($wf, '/');
    }
}
