<?php

declare(strict_types=1);

namespace Tests\Support\Database\Seeds;

use App\Database\Seeds\DemoSeeder as AppDemoSeeder;
use CodeIgniter\Database\Seeder;

/**
 * Stub class required by CodeIgniter's DatabaseTestTrait.
 *
 * DatabaseTestTrait's seed loader uses a file-based lookup at
 * `tests/_support/Database/Seeds/<Name>.php` and resolves the seed
 * name to `APP_NAMESPACE\Database\Seeds\<Name>`. That means the
 * framework instantiates the real `App\Database\Seeds\DemoSeeder`
 * (autoloaded by composer) and never this stub. The class declaration
 * below only exists so the trait's file existence check passes.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        throw new \LogicException(
            'Tests\\Support\\Database\\Seeds\\DemoSeeder is a stub; '
            . 'the framework instantiates App\\Database\\Seeds\\DemoSeeder instead.'
        );
    }
}