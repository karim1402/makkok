<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Admin;
use App\Models\Store;
use App\Models\Delivery;
use Laravel\Passport\Passport;

class MultiGuardAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('passport:install');
    }

    /**
     * Test user registration
     */
    public function test_user_can_register()
    {
        $response = $this->postJson('/api/users/register', [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email'],
                    'token'
                ]
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'testuser@example.com',
        ]);
    }

    /**
     * Test user login
     */
    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'testuser@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/users/login', [
            'email' => 'testuser@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user',
                    'token'
                ]
            ]);
    }

    /**
     * Test user logout
     */
    public function test_user_can_logout()
    {
        $user = User::factory()->create();
        Passport::actingAs($user, [], 'api');

        $response = $this->postJson('/api/users/logout');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Successfully logged out'
            ]);
    }

    /**
     * Test admin registration
     */
    public function test_admin_can_register()
    {
        $response = $this->postJson('/api/admins/register', [
            'name' => 'Test Admin',
            'email' => 'testadmin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'admin' => ['id', 'name', 'email'],
                    'token'
                ]
            ]);

        $this->assertDatabaseHas('admins', [
            'email' => 'testadmin@example.com',
        ]);
    }

    /**
     * Test store registration with store_name
     */
    public function test_store_can_register_with_store_name()
    {
        $response = $this->postJson('/api/stores/register', [
            'name' => 'Store Owner',
            'store_name' => 'My Awesome Store',
            'email' => 'teststore@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'store' => ['id', 'name', 'store_name', 'email'],
                    'token'
                ]
            ]);

        $this->assertDatabaseHas('stores', [
            'email' => 'teststore@example.com',
            'store_name' => 'My Awesome Store',
        ]);
    }

    /**
     * Test delivery registration with phone
     */
    public function test_delivery_can_register_with_phone()
    {
        $response = $this->postJson('/api/deliveries/register', [
            'name' => 'Delivery Person',
            'phone' => '+1234567890',
            'email' => 'testdelivery@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'delivery' => ['id', 'name', 'phone', 'email'],
                    'token'
                ]
            ]);

        $this->assertDatabaseHas('deliveries', [
            'email' => 'testdelivery@example.com',
            'phone' => '+1234567890',
        ]);
    }

    /**
     * Test validation errors
     */
    public function test_registration_validation_errors()
    {
        $response = $this->postJson('/api/users/register', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'success',
                'errors' => [
                    'name',
                    'email',
                    'password',
                ]
            ]);
    }

    /**
     * Test invalid login credentials
     */
    public function test_invalid_login_credentials()
    {
        $user = User::factory()->create([
            'email' => 'testuser@example.com',
            'password' => bcrypt('correctpassword'),
        ]);

        $response = $this->postJson('/api/users/login', [
            'email' => 'testuser@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid credentials'
            ]);
    }

    /**
     * Test protected route without authentication
     */
    public function test_protected_route_requires_authentication()
    {
        $response = $this->postJson('/api/users/logout');

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.'
            ]);
    }
}
