<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ThemeAndMotionInterfaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_theme_controls_are_available_in_header_and_hamburger_menu(): void
    {
        $this->get(route('home.index'))
            ->assertOk()
            ->assertSee('class="theme-toggle theme-toggle--header"', false)
            ->assertSee('class="theme-toggle theme-toggle--menu"', false)
            ->assertSee('data-theme-toggle', false)
            ->assertSee('foodify-theme', false)
            ->assertSee('Create an account')
            ->assertDontSee('ui.auth.create_account');
    }

    public function test_mobile_motion_system_respects_reduced_motion_and_has_progress_indicator(): void
    {
        $this->get(route('home.index'))
            ->assertOk()
            ->assertSee('data-scroll-progress', false)
            ->assertSee('data-foodify-arrival', false);

        // Reduced-motion rules live in the external stylesheet, not the HTML response.
        $stylesheet = file_get_contents(resource_path('css/app.css'));
        $this->assertNotFalse($stylesheet);
        $this->assertStringContainsString('@media (prefers-reduced-motion: reduce)', $stylesheet);
    }
}
