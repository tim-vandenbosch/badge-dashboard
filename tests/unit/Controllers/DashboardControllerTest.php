<?php

declare(strict_types=1);

namespace Tests\unit\Controllers;

use Tests\Support\DatabaseTestCase;

/**
 * @internal
 */
final class DashboardControllerTest extends DatabaseTestCase
{
    public function testIndexRedirectsToLoginWhenUnauthenticated(): void
    {
        $this->logout();

        $response = $this->get('/');

        // The session auth filter redirects unauthenticated users to the login route.
        $this->assertTrue($response->isRedirect());
    }

    public function testIndexReturnsOkWhenAuthenticated(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);

        $response = $this->get('/');

        $this->assertTrue($response->isOK());
        $this->assertStringContainsString('Dashboard', (string) $response->getBody());
    }

    public function testIndexRendersProjectsAndBadgesForLoggedInUser(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);

        // Insert a project, category and badge belonging to the user.
        $projects = new \App\Models\ProjectModel();
        $cats     = new \App\Models\CategoryModel();
        $badges   = new \App\Models\BadgeModel();

        $pid = $projects->insert([
            'user_id'      => $user->id,
            'name'         => 'sapp',
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'sapp',
        ], true);

        $cid = $cats->insert([
            'project_id' => $pid,
            'name'       => 'CI',
        ], true);

        $badges->insert([
            'category_id'   => $cid,
            'label'         => 'Production build',
            'workflow_file' => 'production.yml',
        ]);

        $response = $this->get('/');

        $this->assertTrue($response->isOK());
        $body = (string) $response->getBody();
        $this->assertStringContainsString('sapp',                $body);
        $this->assertStringContainsString('CI',                  $body);
        $this->assertStringContainsString('Production build',    $body);
    }
}