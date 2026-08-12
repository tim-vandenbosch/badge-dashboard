<?php

declare(strict_types=1);

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Validation\Validation;
use Config\Services;
use Config\Validation as ValidationConfig;

/**
 * Exercises the rule groups defined in app/Config/Validation.php.
 *
 * We intentionally avoid touching the global shared Validation instance
 * here. Each test gets a fresh validator configured with our app's
 * Validation config so that rules from one test cannot leak into the
 * next.
 *
 * @internal
 */
final class ValidationTest extends CIUnitTestCase
{
    private ValidationConfig $config;

    protected function setUp(): void
    {
        parent::setUp();
        $this->config = config('Validation');
    }

    private function freshValidator(): Validation
    {
        return Services::validation($this->config, false);
    }

    /**
     * Run the requested rule group against the supplied payload and
     * return whether the payload passed.
     */
    private function check(array $data, string $group): bool
    {
        $validation = $this->freshValidator();
        $validation->setRuleGroup($group);

        return $validation->run($data);
    }

    // ---- project rules ----------------------------------------------------

    public function testProjectRulesAcceptValidPayload(): void
    {
        $this->assertTrue($this->check([
            'name'         => 'sapp',
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'sapp',
            'sort_order'   => '0',
        ], 'project'));
    }

    public function testProjectRulesRejectMissingName(): void
    {
        $this->assertFalse($this->check([
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'sapp',
        ], 'project'));
    }

    public function testProjectRulesRejectInvalidOwner(): void
    {
        $this->assertFalse($this->check([
            'name'         => 'sapp',
            'github_owner' => '-leading-dash',
            'github_repo'  => 'sapp',
        ], 'project'));
    }

    public function testProjectRulesRejectInvalidRepo(): void
    {
        $this->assertFalse($this->check([
            'name'         => 'sapp',
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'has spaces',
        ], 'project'));
    }

    public function testProjectRulesRejectTooLongName(): void
    {
        $this->assertFalse($this->check([
            'name'         => str_repeat('a', 121),
            'github_owner' => 'e-torch-eu',
            'github_repo'  => 'sapp',
        ], 'project'));
    }

    public function testProjectRulesAcceptLongishOwner(): void
    {
        // 39 chars total — exactly at the documented limit.
        $this->assertTrue($this->check([
            'name'         => 'sapp',
            'github_owner' => str_repeat('a', 39),
            'github_repo'  => 'sapp',
        ], 'project'));
    }

    public function testProjectRulesRejectOwnerAbove39Chars(): void
    {
        $this->assertFalse($this->check([
            'name'         => 'sapp',
            'github_owner' => str_repeat('a', 40),
            'github_repo'  => 'sapp',
        ], 'project'));
    }

    // ---- category rules ---------------------------------------------------

    public function testCategoryRulesAcceptValidPayload(): void
    {
        $this->assertTrue($this->check([
            'project_id' => '1',
            'name'       => 'CI',
            'sort_order' => '0',
        ], 'category'));
    }

    public function testCategoryRulesRejectMissingName(): void
    {
        $this->assertFalse($this->check([
            'project_id' => '1',
        ], 'category'));
    }

    public function testCategoryRulesRejectEmptyName(): void
    {
        $this->assertFalse($this->check([
            'project_id' => '1',
            'name'       => '',
        ], 'category'));
    }

    public function testCategoryRulesAcceptMissingProjectId(): void
    {
        // project_id is permit_empty, so the controller is allowed to
        // attach it from the URL.
        $this->assertTrue($this->check([
            'name' => 'CI',
        ], 'category'));
    }

    public function testCategoryRulesRejectNonNaturalProjectId(): void
    {
        $this->assertFalse($this->check([
            'project_id' => '0',
            'name'       => 'CI',
        ], 'category'));
    }

    // ---- badge rules ------------------------------------------------------

    public function testBadgeRulesAcceptValidPayload(): void
    {
        $this->assertTrue($this->check([
            'category_id'   => '1',
            'label'         => 'Production build',
            'workflow_file' => 'production.yml',
            'sort_order'    => '0',
        ], 'badge'));
    }

    public function testBadgeRulesAcceptFullUrlAsWorkflowFile(): void
    {
        $this->assertTrue($this->check([
            'category_id'   => '1',
            'label'         => 'Release',
            'workflow_file' => 'https://github.com/octocat/hello-world/actions/workflows/release.yml',
        ], 'badge'));
    }

    public function testBadgeRulesRejectMissingLabel(): void
    {
        $this->assertFalse($this->check([
            'category_id'   => '1',
            'workflow_file' => 'ci.yml',
        ], 'badge'));
    }

    public function testBadgeRulesRejectMissingWorkflowFile(): void
    {
        $this->assertFalse($this->check([
            'category_id' => '1',
            'label'       => 'Build',
        ], 'badge'));
    }

    public function testBadgeRulesAcceptArbitraryWorkflowString(): void
    {
        // The format checks on workflow_file were intentionally dropped;
        // any non-empty string up to 2000 chars should be accepted.
        $this->assertTrue($this->check([
            'category_id'   => '1',
            'label'         => 'Custom',
            'workflow_file' => 'weird but ok',
        ], 'badge'));
    }

    public function testBadgeRulesRejectWorkflowFileOver2000Chars(): void
    {
        $this->assertFalse($this->check([
            'category_id'   => '1',
            'label'         => 'X',
            'workflow_file' => str_repeat('a', 2001),
        ], 'badge'));
    }
}
