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

    public function getBadgeUrl(string $owner, string $repo): string
    {
        return 'https://github.com/' . $owner . '/' . $repo
             . '/actions/workflows/' . $this->workflow_file . '/badge.svg';
    }

    public function getActionUrl(string $owner, string $repo): string
    {
        return 'https://github.com/' . $owner . '/' . $repo
             . '/actions/workflows/' . $this->workflow_file;
    }
}
