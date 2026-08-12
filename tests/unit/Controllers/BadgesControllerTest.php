<?php

declare(strict_types=1);

namespace Tests\unit\Controllers;

use App\Models\BadgeModel;
use App\Models\CategoryModel;
use App\Models\ProjectModel;
use Tests\Support\DatabaseTestCase;

/**
 * @internal
 */
final class BadgesControllerTest extends DatabaseTestCase
{
    private BadgeModel $badges;
    private CategoryModel $categories;
    private ProjectModel $projects;

    protected function setUp(): void
    {
        parent::setUp();
        $this->badges     = new BadgeModel();
        $this->categories = new CategoryModel();
        $this->projects   = new ProjectModel();
    }

    private function makeProjectAndCategory(int $userId): int
    {
        $pid = $this->projects->insert([
            'user_id'      => $userId,
            'name'         => 'project',
            'github_owner' => 'me',
            'github_repo'  => 'project',
        ], true);

        return $this->categories->insert([
            'project_id' => $pid,
            'name'       => 'CI',
        ], true);
    }

    public function testIndexRedirectsWhenUnauthenticated(): void
    {
        $cid = $this->makeProjectAndCategory(1);

        $response = $this->get("/categories/{$cid}/badges");
        $this->assertTrue($response->isRedirect());
    }

    public function testIndexReturnsOkForOwnCategory(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $cid = $this->makeProjectAndCategory((int) $user->id);

        $response = $this->get("/categories/{$cid}/badges");

        $this->assertTrue($response->isOK());
        $this->assertStringContainsString('CI', (string) $response->getBody());
    }

    public function testIndexRedirectsWhenCategoryBelongsToOtherUser(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');
        $this->loginAs($intruder);

        $cid = $this->makeProjectAndCategory((int) $owner->id);

        $response = $this->get("/categories/{$cid}/badges");
        $this->assertTrue($response->isRedirect());
    }

    public function testStoreCreatesBadge(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $cid = $this->makeProjectAndCategory((int) $user->id);

        $response = $this->withSession([])
            ->post("/categories/{$cid}/badges", [
                'label'         => 'Production build',
                'workflow_file' => 'production.yml',
            ]);

        $this->assertTrue($response->isRedirect());
        $this->assertCount(1, $this->badges->forCategory($cid, (int) $user->id));
    }

    public function testStoreAcceptsFullGithubUrl(): void
    {
        // Bug history: full URLs were truncated to a path. Make sure we now
        // persist the entire URL verbatim.
        $user = $this->createUser();
        $this->loginAs($user);
        $cid = $this->makeProjectAndCategory((int) $user->id);

        $full = 'https://github.com/tobemanaged/invoice.prosite.be/actions/workflows/ci.yml';

        $response = $this->withSession([])
            ->post("/categories/{$cid}/badges", [
                'label'         => 'CI',
                'workflow_file' => $full,
            ]);

        $this->assertTrue($response->isRedirect());
        $rows = $this->badges->forCategory($cid, (int) $user->id);
        $this->assertCount(1, $rows);
        $this->assertSame($full, $rows[0]->workflow_file);
    }

    public function testStoreRejectsEmptyLabel(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $cid = $this->makeProjectAndCategory((int) $user->id);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post("/categories/{$cid}/badges", [
                'label'         => '',
                'workflow_file' => 'production.yml',
            ]);

        $this->assertSame(422, $response->response()->getStatusCode());
        $body = $this->decodeJson($response);
        $this->assertArrayHasKey('label', $body['errors']);
    }

    public function testStoreRejectsEmptyWorkflowFile(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $cid = $this->makeProjectAndCategory((int) $user->id);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post("/categories/{$cid}/badges", [
                'label'         => 'CI',
                'workflow_file' => '',
            ]);

        $this->assertSame(422, $response->response()->getStatusCode());
        $body = $this->decodeJson($response);
        $this->assertArrayHasKey('workflow_file', $body['errors']);
    }

    public function testStoreAcceptsNestedWorkflowPath(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $cid = $this->makeProjectAndCategory((int) $user->id);

        $response = $this->withSession([])
            ->post("/categories/{$cid}/badges", [
                'label'         => 'CI nested',
                'workflow_file' => 'ci/build.yml',
            ]);

        $this->assertTrue($response->isRedirect());
        $rows = $this->badges->forCategory($cid, (int) $user->id);
        $this->assertSame('ci/build.yml', $rows[0]->workflow_file);
    }

    public function testEditReturnsForm(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $cid = $this->makeProjectAndCategory((int) $user->id);

        $bid = $this->badges->insert([
            'category_id'   => $cid,
            'label'         => 'Production build',
            'workflow_file' => 'production.yml',
        ], true);

        $response = $this->get("/badges/{$bid}");

        $this->assertTrue($response->isOK());
        $this->assertStringContainsString('Production build', (string) $response->getBody());
    }

    public function testEditOfOtherUsersBadgeRedirects(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');
        $this->loginAs($intruder);

        $cid = $this->makeProjectAndCategory((int) $owner->id);
        $bid = $this->badges->insert([
            'category_id'   => $cid,
            'label'         => 'secret',
            'workflow_file' => 'secret.yml',
        ], true);

        $response = $this->get("/badges/{$bid}");
        $this->assertTrue($response->isRedirect());
    }

    public function testUpdateChangesLabel(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $cid = $this->makeProjectAndCategory((int) $user->id);

        $bid = $this->badges->insert([
            'category_id'   => $cid,
            'label'         => 'old',
            'workflow_file' => 'production.yml',
        ], true);

        $response = $this->withSession([])
            ->post("/badges/{$bid}", [
                'label'         => 'new',
                'workflow_file' => 'production.yml',
            ]);

        $this->assertTrue($response->isRedirect());
        $row = $this->badges->findOwned($bid, (int) $user->id);
        $this->assertSame('new', $row->label);
    }

    public function testDeleteRemovesBadge(): void
    {
        $user = $this->createUser();
        $this->loginAs($user);
        $cid = $this->makeProjectAndCategory((int) $user->id);

        $bid = $this->badges->insert([
            'category_id'   => $cid,
            'label'         => 'gone',
            'workflow_file' => 'production.yml',
        ], true);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post("/badges/{$bid}/delete");

        $this->assertSame(200, $response->response()->getStatusCode());
        $body = $this->decodeJson($response);
        $this->assertSame('ok', $body['status']);
        $this->assertSame($cid, $body['category_id']);
        $this->assertNull($this->badges->findOwned($bid, (int) $user->id));
    }

    public function testDeleteOfOtherUsersBadgeReturns404(): void
    {
        $owner    = $this->createUser('owner@example.com');
        $intruder = $this->createUser('intruder@example.com');
        $this->loginAs($intruder);

        $cid = $this->makeProjectAndCategory((int) $owner->id);
        $bid = $this->badges->insert([
            'category_id'   => $cid,
            'label'         => 'secret',
            'workflow_file' => 'secret.yml',
        ], true);

        $response = $this->withSession([])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post("/badges/{$bid}/delete");

        $this->assertSame(404, $response->response()->getStatusCode());
    }
}