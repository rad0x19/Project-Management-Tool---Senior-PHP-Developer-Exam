<?php

namespace Tests\Unit;

use Tests\TestCase;

class ExampleTest extends TestCase
{

    /**
     * Test that the application can boot.
     */
    public function test_application_can_boot(): void
    {
        $this->assertTrue(app()->bound('config'));
    }

    /**
     * Test that the application name is set.
     */
    public function test_application_name_is_set(): void
    {
        $this->assertNotEmpty(config('app.name'));
    }
} 