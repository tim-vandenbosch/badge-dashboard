<?php

declare(strict_types=1);

namespace Tests\unit\Controllers;

use App\Models\CategoryModel;
use App\Models\ProjectModel;
use Tests\Support\DatabaseTestCase;

/**
 * @internal
 */
final class CategoriesControllerTest extends DatabaseTestCase
{
    private CategoryModel $categories;
    private ProjectModel $projects;

    protected function setUp(): void
    {
        parent::setUp();
        $this->categories = new CategoryModel();
        $this->projects   = new ProjectModel();
    }

    private function makeProject(int $userId): int
    {
        return $this->projects->insert([
            'user_id'      => $userId,
            'name'         => 'project',
            'github_owner' => 'me',
            'github_repo'  => 'project',
        ], true);
    }

    public function testIndexRedirectsWhenUnauthenticated(): void
    {
        $pid = $this->makeProject(1);

        $response = $this->get("/projects/{$pid}/categories");
        $this->assertTrue($response->isRedirect());
    }

    public function testIndexReturnsOkForOwnProject(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $pid = $this->makeProject((int) $user->id);

        $response = $this->get("/projects/{$pid}/categories");

        $this->assertTrue($response->isOK());
        $this->assertStringContainsString('project', (string) $response->getBody());
    }

    public function testIndexRedirectsWhenProjectBelongsToOtherUser(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');
        $this->loginAs($intruder);

        $pid = $this->makeProject((int) $owner->id);

        $response = $this->get("/projects/{$pid}/categories");
        $this->assertTrue($response->isRedirect(), 'Cross-tenant access must redirect.');
    }

    public function testStoreCreatesCategory(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $pid = $this->makeProject((int) $user->id);

        $response = $this->withSession([])
            ->post("/projects/{$pid}/categories", [
                'name'       => 'CI',
                'sort_order' => 0,
            ]);

        $this->assertTrue($response->isRedirect());
        $this->assertCount(1, $this->categories->forProject($pid, (int) $user->id));
    }

    public function testStoreRejectsEmptyName(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $pid = $this->makeProject((int) $user->id);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post("/projects/{$pid}/categories", [
                'name' => '',
            ]);

        $this->assertSame(422, $response->response()->getStatusCode());
        $body = $this->decodeJson($response);
        $this->assertArrayHasKey('name', $body['errors']);
    }

    public function testEditReturnsForm(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $pid = $this->makeProject((int) $user->id);

        $cid = $this->categories->insert([
            'project_id' => $pid,
            'name'       => 'CI',
        ], true);

        $response = $this->get("/categories/{$cid}");

        $this->assertTrue($response->isOK());
        $this->assertStringContainsString('CI', (string) $response->getBody());
    }

    public function testEditOfOtherUsersCategoryRedirects(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');
        $this->loginAs($intruder);

        $pid = $this->makeProject((int) $owner->id);
        $cid = $this->categories->insert([
            'project_id' => $pid,
            'name'       => 'private',
        ], true);

        $response = $this->get("/categories/{$cid}");
        $this->assertTrue($response->isRedirect());
    }

    public function testUpdateChangesName(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $pid = $this->makeProject((int) $user->id);

        $cid = $this->categories->insert([
            'project_id' => $pid,
            'name'       => 'old',
        ], true);

        $response = $this->withSession([])
            ->post("/categories/{$cid}", [
                'name' => 'new',
            ]);

        $this->assertTrue($response->isRedirect());
        $row = $this->categories->findOwned($cid, (int) $user->id);
        $this->assertSame('new', $row->name);
    }

    public function testDeleteRemovesCategory(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $pid = $this->makeProject((int) $user->id);

        $cid = $this->categories->insert([
            'project_id' => $pid,
            'name'       => 'gone',
        ], true);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post("/categories/{$cid}/delete");

        $this->assertSame(200, $response->response()->getStatusCode());
        $body = $this->decodeJson($response);
        $this->assertSame('ok', $body['status']);
        $this->assertNull($this->categories->findOwned($cid, (int) $user->id));
    }

    public function testDeleteOfOtherUsersCategoryReturns404(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');
        $this->loginAs($intruder);

        $pid = $this->makeProject((int) $owner->id);
        $cid = $this->categories->insert([
            'project_id' => $pid,
            'name'       => 'private',
        ], true);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post("/categories/{$cid}/delete");

        $this->assertSame(404, $response->response()->getStatusCode());
    }
}