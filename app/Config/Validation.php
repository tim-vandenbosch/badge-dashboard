<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    // --------------------------------------------------------------------
    // Setup
    // --------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var list<string>
     */
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // --------------------------------------------------------------------
    // Rules
    // --------------------------------------------------------------------

    public array $project = [
        'name'         => 'required|max_length[120]',
        'github_owner' => 'required|max_length[80]|regex_match[/^[A-Za-z0-9](?:[A-Za-z0-9-]{0,38})$/]',
        'github_repo'  => 'required|max_length[120]|regex_match[/^[A-Za-z0-9._-]+$/]',
        'sort_order'   => 'permit_empty|integer',
    ];

    public array $project_errors = [
        'name' => [
            'required'   => 'Project name is required.',
            'max_length' => 'Project name must be 120 characters or fewer.',
        ],
        'github_owner' => [
            'required'    => 'GitHub owner is required.',
            'regex_match' => 'GitHub owner may only contain letters, digits and dashes (max 39 chars).',
        ],
        'github_repo' => [
            'required'    => 'GitHub repo is required.',
            'regex_match' => 'GitHub repo may only contain letters, digits, dots, dashes and underscores.',
        ],
    ];

    public array $category = [
        'project_id' => 'permit_empty|is_natural_no_zero',
        'name'       => 'required|max_length[120]',
        'sort_order' => 'permit_empty|integer',
    ];

    public array $category_errors = [
        'name' => [
            'required'   => 'Category name is required.',
            'max_length' => 'Category name must be 120 characters or fewer.',
        ],
    ];

    public array $badge = [
        'category_id'   => 'permit_empty|is_natural_no_zero',
        'label'         => 'required|max_length[120]',
        'workflow_file' => 'required|max_length[120]|regex_match[/^(?:https?:\/\/github\.com\/[A-Za-z0-9._-]+\/[A-Za-z0-9._-]+\/actions\/workflows\/)?[\/A-Za-z0-9._-]+\.(yml|yaml|toml|json)$/]',
        'sort_order'    => 'permit_empty|integer',
    ];

    public array $badge_errors = [
        'label' => [
            'required'   => 'Label is required.',
            'max_length' => 'Label must be 120 characters or fewer.',
        ],
        'workflow_file' => [
            'required'    => 'Workflow file is required (e.g. production.yml).',
            'regex_match' => 'Workflow file must end in .yml, .yaml, .toml or .json (e.g. production.yml, ci/build.yml, or a full GitHub URL like https://github.com/owner/repo/actions/workflows/ci.yml).',
        ],
    ];
}
