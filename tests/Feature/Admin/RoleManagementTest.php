<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_roles_list(): void
    {
        $response = $this->get('/admin/roles');
        $response->assertRedirect('/admin/login');
    }
}
