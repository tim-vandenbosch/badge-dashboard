<?php

declare(strict_types=1);

namespace App\Entities;

use CodeIgniter\Entity\Entity;

final class Project extends Entity
{
    protected $attributes = [
        'id'           => null,
        'user_id'      => null,
        'name'         => null,
        'github_owner' => null,
        'github_repo'  => null,
        'sort_order'   => 0,
        'created_at'   => null,
        'updated_at'   => null,
        'deleted_at'   => null,
    ];

    protected $casts = [
        'id'         => 'integer',
        'user_id'    => 'integer',
        'sort_order' => 'integer',
    ];

    protected $datamap = [];

    public function getActionsUrl(): string
    {
        return 'https://github.com/' . $this->github_owner . '/' . $this->github_repo . '/actions';
    }
}
