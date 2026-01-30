<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * The test API key used for authentication in tests.
     * This corresponds to the test user seeded in DatabaseSeeder.
     * 
     * NOTE: I'm still not 100% sure if this is the best way to handle API keys in tests.
     * There's likely a more elegant solution that doesn't involve hardcoding values, but
     * for the purposes of this challenge, I think it's good enough.
     */
    protected const TEST_API_KEY = 'test-api-key-1';
}
