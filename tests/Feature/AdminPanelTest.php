<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

describes('admin panel', function () {
    it('allows admin login with username and creates a category with soft delete', function () {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'username' => 'adminuser',
            'user_title' => 'Admin User',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $loginResponse = $this->post('/login', [
            'username' => 'adminuser',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect('/');
        $this->assertAuthenticatedAs($admin);

        $createResponse = $this->actingAs($admin)->post('/admin/categories/add', [
            'name' => 'Test Category',
            'category_description' => 'A simple test category',
            'status' => 'active',
            'type' => 'products',
        ]);

        $createResponse->assertRedirect();
        $this->assertDatabaseHas('categories', ['name' => 'Test Category', 'status' => 'active']);

        $category = \App\Models\Category::where('name', 'Test Category')->firstOrFail();
        $this->actingAs($admin)->post('/admin/categories/' . $category->id . '/delete');

        $this->assertSoftDeleted('categories', ['id' => $category->id]);
    });
});
