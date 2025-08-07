<?php

namespace Tests\Feature;

use Tests\TestCase;

class BasicTest extends TestCase
{
    public function test_home_page_returns_200(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_login_page_returns_200(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_register_page_returns_200(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_unauthenticated_user_cannot_access_projects(): void
    {
        $response = $this->get('/projects');
        $response->assertRedirect('/login');
    }

    public function test_unauthenticated_user_cannot_access_tasks(): void
    {
        $response = $this->get('/tasks');
        $response->assertRedirect('/login');
    }
} 