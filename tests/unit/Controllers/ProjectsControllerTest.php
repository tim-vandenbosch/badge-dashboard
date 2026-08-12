<?php

declare(strict_types=1);

namespace Tests\unit\Controllers;

use App\Models\ProjectModel;
use Tests\Support\DatabaseTestCase;

/**
 * @internal
 */
final class ProjectsControllerTest extends DatabaseTestCase
{
    private ProjectModel $projects;

    protected function setUp(): void
    {
        parent::setUp();
        $this->projects = new ProjectModel();
    }

    public function testIndexRedirectsWhenUnauthenticated(): void
    {
        $this->logout();

        $response = $this->get('/projects');
        $this->assertTrue($response->isRedirect());
    }

    public function testIndexReturnsOkWhenAuthenticated(): void
    {
        $this->loginAs($this->createUser());

        $response = $this->get('/projects');
        $this->assertTrue($response->isOK());
    }

    public function testCreateReturnsForm(): void
    {
        $this->loginAs($this->createUser());

        $response = $this->get('/projects/create');
        $this->assertTrue($response->isOK());
        $this->assertStringContainsString('<form', (string) $response->getBody());
    }

    public function testStoreCreatesProject(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);

        $response = $this->post('/projects', [
            'name'         => 'sapp',
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'sapp',
            'sort_order'   => 0,
        ]);

        $this->assertTrue($response->isRedirect(), 'Non-AJAX POST should redirect.');

        $rows = $this->projects->forUser((int) $user->id);
        $this->assertCount(1, $rows);
        $this->assertSame('sapp', $rows[0]->name);
    }

    public function testStoreRejectsInvalidInput(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);

        // Empty everything → fails required rules.
        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post('/projects', [
                'name'         => '',
                'github_owner' => '',
                'github_repo'  => '',
            ]);

        $this->assertSame(422, $response->response()->getStatusCode());

        $body = $this->decodeJson($response);
        $this->assertSame('error', $body['status']);
        $this->assertArrayHasKey('name', $body['errors']);
        $this->assertArrayHasKey('github_owner', $body['errors']);
        $this->assertArrayHasKey('github_repo', $body['errors']);
    }

    public function testStoreRejectsInvalidOwnerFormat(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post('/projects', [
                'name'         => 'demo',
                'github_owner' => '!!! invalid !!!',
                'github_repo'  => 'demo',
            ]);

        $this->assertSame(422, $response->response()->getStatusCode());
        $body = $this->decodeJson($response);
        $this->assertArrayHasKey('github_owner', $body['errors']);
    }

    public function testEditReturnsForm(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);

        $id = $this->projects->insert([
            'user_id'      => $user->id,
            'name'         => 'sapp',
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'sapp',
        ], true);

        $response = $this->get("/projects/{$id}");

        $this->assertTrue($response->isOK());
        $this->assertStringContainsString('sapp', (string) $response->getBody());
    }

    public function testEditOfOtherUsersProjectRedirects(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');
        $this->loginAs($intruder);

        $id = $this->projects->insert([
            'user_id'      => $owner->id,
            'name'         => 'private',
            'github_owner' => 'someone',
            'github_repo'  => 'private-repo',
        ], true);

        $response = $this->get("/projects/{$id}");
        $this->assertTrue($response->isRedirect(), 'Cross-tenant edit must redirect (notFound).');
    }

    public function testUpdateChangesFields(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);

        $id = $this->projects->insert([
            'user_id'      => $user->id,
            'name'         => 'old',
            'github_owner' => 'me',
            'github_repo'  => 'old',
        ], true);

        $response = $this->withSession([])
            ->post("/projects/{$id}", [
                'name'         => 'new',
                'github_owner' => 'me',
                'github_repo'  => 'new',
            ]);

        $this->assertTrue($response->isRedirect());
        $row = $this->projects->findOwned($id, (int) $user->id);
        $this->assertSame('new', $row->name);
        $this->assertSame('new', $row->github_repo);
    }

    public function testDeleteRemovesProject(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);

        $id = $this->projects->insert([
            'user_id'      => $user->id,
            'name'         => 'gone',
            'github_owner' => 'me',
            'github_repo'  => 'gone',
        ], true);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post("/projects/{$id}/delete");

        $this->assertTrue($response->isOK());
        $body = $this->decodeJson($response);
        $this->assertSame('ok', $body['status']);
        $this->assertNull($this->projects->findOwned($id, (int) $user->id));
    }

    public function testDeleteOfOtherUsersProjectReturns404(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');
        $this->loginAs($intruder);

        $id = $this->projects->insert([
            'user_id'      => $owner->id,
            'name'         => 'private',
            'github_owner' => 'someone',
            'github_repo'  => 'private-repo',
        ], true);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post("/projects/{$id}/delete");

        $this->assertSame(404, $response->response()->getStatusCode());
    }
}