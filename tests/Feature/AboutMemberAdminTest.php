<?php

use App\Models\AboutMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('about member management', function () {
    it('stores a new about member through the admin panel', function () {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'Ee363636..',

        ]);

        $response = $this->actingAs($admin)->post('/admin/about-members', [
            'name' => 'Aylin Demir',
            'position' => 'Kurucu Ortak',
            'type' => 'board',
            'department' => 'Yönetim',
            'level' => 1,
            'sort_order' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('about_members', [
            'name' => 'Aylin Demir',
            'position' => 'Kurucu Ortak',
            'type' => 'board',
        ]);
    });
});
