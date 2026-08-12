<?php

declare(strict_types=1);

namespace Tests\Support;

use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;
use Faker\Factory;

/**
 * Base test case for tests that need the database + Shield auth.
 *
 * - Migrates all migrations (Shield + app) once per test.
 * - Seeds the demo user (idempotent).
 * - Provides loginAs() / createUser() helpers backed by Shield.
 */
abstract class DatabaseTestCase extends CIUnitTestCase
{
    use AuthenticationTesting;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    /**
     * The seed file that runs once before each test class.
     */
    protected $seed = 'DemoSeeder';

    /**
     * Run migrations for both the app and Shield namespaces.
     * The CIUnitTestCase default of `Tests\Support` would skip Shield.
     *
     * @var list<string>|null
     */
    protected $namespace = null;

    /**
     * Run migrations fresh before each test.
     */
    protected $refresh = true;

    /**
     * Preload the faker generator.
     *
     * @var \Faker\Generator
     */
    protected $faker;

    /**
     * @var UserModel
     */
    protected $userModel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->faker     = Factory::create();
        $this->userModel = model(UserModel::class);
    }

    /**
     * Create and persist a new Shield user with the given credentials.
     */
    protected function createUser(
        ?string $email = null,
        ?string $username = null,
        ?string $password = null
    ): User {
        $email    = $email    ?? $this->faker->unique()->safeEmail();
        $username = $username ?? $this->faker->unique()->userName();
        $password = $password ?? 'password1234';

        $user = new User([
            'username' => $username,
            'email'    => $email,
            'password' => $password,
        ]);

        $this->userModel->save($user);
        $user = $this->userModel->findById($this->userModel->getInsertID());

        // Ensure user has the default 'user' group membership so auth helpers work.
        $this->userModel->addToDefaultGroup($user);

        return $user;
    }

    /**
     * Log the given user into the session authenticator.
     */
    protected function loginAs(User $user): self
    {
        return $this->actingAs($user);
    }

    /**
     * Forget any logged-in user. Useful when asserting the
     * "unauthenticated" branch of a controller — without this,
     * the previous test's `actingAs()` lingers in the auth session.
     */
    protected function logout(): void
    {
        auth('session')->logout();
    }

    /**
     * Return the demo user created by the seeder, creating it if necessary.
     */
    protected function demoUser(): User
    {
        $user = $this->userModel->findByCredentials(['email' => 'demo@example.com']);
        if ($user !== null) {
            return $user;
        }

        return $this->createUser('demo@example.com', 'demo', 'password1234');
    }

    /**
     * Decode the JSON body of a TestResponse.
     *
     * When CI_ENVIRONMENT=development, PHP's HTML error formatter wraps the
     * response body in a `<!DOCTYPE html><html><body><p>...</p>` envelope if
     * any error is emitted during response output. This helper unwraps that
     * envelope so tests can assert against the JSON payload regardless of
     * environment.
     *
     * @return array<string, mixed>
     */
    protected function decodeJson(TestResponse $response): array
    {
        $body = (string) $response->getBody();

        $decoded = json_decode($body, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        // Try to extract a JSON blob from inside the <p>...</p> wrapper that
        // PHP's HTML error output prepends to the response body.
        if (preg_match('/<p>(.*?)<\/p>/s', $body, $m)) {
            $decoded = json_decode($m[1], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        $this->fail(
            'Response body is not valid JSON: ' . $body . ' (' . json_last_error_msg() . ')'
        );
    }
}
