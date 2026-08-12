<?php

declare(strict_types=1);

namespace Tests\unit;

use Config\Validation;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 *
 * Sanity-checks the validation rule sets defined in app/Config/Validation.php
 * without booting the framework's full validation engine. We instantiate the
 * config and inspect its rule arrays directly.
 */
final class ValidationTest extends CIUnitTestCase
{
    private Validation $config;

    protected function setUp(): void
    {
        parent::setUp();
        $this->config = new Validation();
    }

    public function testProjectRulesRequireNameOwnerAndRepo(): void
    {
        $this->assertStringContainsString('required', $this->config->project['name']);
        $this->assertStringContainsString('required', $this->config->project['github_owner']);
        $this->assertStringContainsString('required', $this->config->project['github_repo']);
    }

    public function testProjectRulesEnforceMaxLengths(): void
    {
        $this->assertStringContainsString('max_length[120]', $this->config->project['name']);
        $this->assertStringContainsString('max_length[80]',  $this->config->project['github_owner']);
        $this->assertStringContainsString('max_length[120]', $this->config->project['github_repo']);
    }

    public function testCategoryRulesRequireName(): void
    {
        $this->assertStringContainsString('required', $this->config->category['name']);
        $this->assertStringContainsString('max_length[120]', $this->config->category['name']);
    }

    public function testBadgeRulesRequireLabelAndWorkflowFile(): void
    {
        $this->assertStringContainsString('required', $this->config->badge['label']);
        $this->assertStringContainsString('required', $this->config->badge['workflow_file']);
        $this->assertStringContainsString('max_length[120]', $this->config->badge['label']);
    }

    public function testBadgeWorkflowFileIsFreeFormNoRegex(): void
    {
        // After the bug fix, workflow_file must NOT have regex_match — it is a free-form string.
        $this->assertStringNotContainsString('regex_match', $this->config->badge['workflow_file']);
        $this->assertStringContainsString('max_length[2000]', $this->config->badge['workflow_file']);
    }

    public function testProjectGithubOwnerHasTightRegex(): void
    {
        // The owner regex is the one validation that still uses regex_match.
        $this->assertStringContainsString('regex_match', $this->config->project['github_owner']);
    }
}