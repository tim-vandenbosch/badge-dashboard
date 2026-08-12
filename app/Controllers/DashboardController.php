<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProjectModel;

final class DashboardController extends BaseController
{
    public function index(): string
    {
        $projects = model(ProjectModel::class)
            ->forUser($this->currentUserId());

        return view('layout', [
            'pageTitle' => 'Badge Dashboard',
            'content'   => view('dashboard/index', ['projects' => $projects]),
        ]);
    }
}
