<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Passport\Passport;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Authenticate as the test user for OAuth2 tests.
     * This uses Laravel Passport's actingAs() method.
     * 
     * @return User The authenticated test user
     */
    protected function authenticateTestUser(): User
    {
        $user = User::where('email', 'test@example.com')->first();
        Passport::actingAs($user);
        return $user;
    }

    /**
     * Clear authentication for unauthenticated test scenarios.
     * Note: With Passport::actingAs(), we need to start a fresh test without calling actingAs.
     */
    protected function clearAuthentication(): void
    {
        // For Passport, we can't easily "forget" the mock authentication within a test
        // Tests that need unauthenticated requests should simply not call authenticateTestUser()
        $this->app->forgetInstance('auth');
        $this->app['auth']->forgetGuards();
    }
}
