<?php

declare(strict_types=1);

namespace Tests\Support\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeds two Shield-compatible users plus a small project tree for each,
 * so model tests have a known, multi-user starting state to exercise
 * cross-user isolation.
 */
final class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // -- user 1 (alice) ---------------------------------------------
        $this->db->table('users')->insert([
            'username'   => 'alice',
            'active'     => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $aliceId = $this->db->insertID();

        $this->db->table('auth_identities')->insert([
            'user_id' => $aliceId,
            'type'    => 'email_password',
            'name'    => 'alice@example.com',
            'secret'  => password_hash('password1234', PASSWORD_BCRYPT),
        ]);

        $this->db->table('auth_groups_users')->insert([
            'user_id'    => $aliceId,
            'group'      => 'user',
            'created_at' => $now,
        ]);

        // alice's project tree
        $this->db->table('projects')->insert([
            'user_id'       => $aliceId,
            'name'          => 'sapp',
            'github_owner'  => 'e-torch-eu',
            'github_repo'   => 'sapp',
            'sort_order'    => 0,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
        $aliceProject = $this->db->insertID();

        $this->db->table('projects')->insert([
            'user_id'       => $aliceId,
            'name'          => 'badge-dashboard',
            'github_owner'  => 'e-torch-eu',
            'github_repo'   => 'badge-dashboard',
            'sort_order'    => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
        $aliceProject2 = $this->db->insertID();

        $this->db->table('categories')->insert([
            'project_id' => $aliceProject,
            'name'       => 'CI',
            'sort_order' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $aliceCi = $this->db->insertID();

        $this->db->table('categories')->insert([
            'project_id' => $aliceProject,
            'name'       => 'Deploy',
            'sort_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $aliceDeploy = $this->db->insertID();

        $this->db->table('badges')->insert([
            'category_id'   => $aliceCi,
            'label'         => 'Production build',
            'workflow_file' => 'production.yml',
            'sort_order'    => 0,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
        $this->db->table('badges')->insert([
            'category_id'   => $aliceCi,
            'label'         => 'Lint',
            'workflow_file' => 'lint.yml',
            'sort_order'    => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
        $this->db->table('badges')->insert([
            'category_id'   => $aliceDeploy,
            'label'         => 'Staging deploy',
            'workflow_file' => 'staging.yml',
            'sort_order'    => 0,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        // empty project for alice (no categories) - tests empty results
        $this->db->table('projects')->insert([
            'user_id'       => $aliceId,
            'name'          => 'empty',
            'github_owner'  => 'alice',
            'github_repo'   => 'empty',
            'sort_order'    => 2,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        // -- user 2 (bob) -----------------------------------------------
        $this->db->table('users')->insert([
            'username'   => 'bob',
            'active'     => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $bobId = $this->db->insertID();

        $this->db->table('auth_identities')->insert([
            'user_id' => $bobId,
            'type'    => 'email_password',
            'name'    => 'bob@example.com',
            'secret'  => password_hash('password1234', PASSWORD_BCRYPT),
        ]);

        $this->db->table('auth_groups_users')->insert([
            'user_id'    => $bobId,
            'group'      => 'user',
            'created_at' => $now,
        ]);

        $this->db->table('projects')->insert([
            'user_id'       => $bobId,
            'name'          => 'bob-repo',
            'github_owner'  => 'bob',
            'github_repo'   => 'bob-repo',
            'sort_order'    => 0,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
        $bobProject = $this->db->insertID();

        $this->db->table('categories')->insert([
            'project_id' => $bobProject,
            'name'       => 'Bob CI',
            'sort_order' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $bobCat = $this->db->insertID();

        $this->db->table('badges')->insert([
            'category_id'   => $bobCat,
            'label'         => 'Bob build',
            'workflow_file' => 'ci.yml',
            'sort_order'    => 0,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
    }
}
