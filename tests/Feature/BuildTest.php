<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Hero;
use App\Models\Build;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuildTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_create_build_page_requires_authentication()
    {
        $response = $this->get('/builds/create');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_create_build_page()
    {
        $user = User::first();
        
        $response = $this->actingAs($user)->get('/builds/create');

        $response->assertStatus(200);
        $response->assertViewIs('public.builds.create');
    }

    public function test_show_build_page_returns_404_for_non_existent_slug()
    {
        $response = $this->get('/builds/non-existent-slug');

        $response->assertStatus(404);
    }

    public function test_show_build_page_returns_200_for_existing_build()
    {
        $build = Build::where('status', 'published')->first();

        $response = $this->get('/builds/' . $build->slug);

        $response->assertStatus(200);
    }
}
