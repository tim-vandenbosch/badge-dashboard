<?php

declare(strict_types=1);

namespace App\Entities;

use CodeIgniter\Entity\Entity;

final class Category extends Entity
{
    protected $attributes = [
        'id'         => null,
        'project_id' => null,
        'name'       => null,
        'sort_order' => 0,
        'created_at' => null,
        'updated_at' => null,
        'deleted_at' => null,
    ];

    protected $casts = [
        'id'         => 'integer',
        'project_id' => 'integer',
        'sort_order' => 'integer',
    ];

    protected $datamap = [];
}
