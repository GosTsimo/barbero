<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    /**
     * Configuration commune pour tous les tests
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Configuration supplémentaire si nécessaire
    }
}
