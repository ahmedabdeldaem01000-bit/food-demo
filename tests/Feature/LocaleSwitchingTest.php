<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class LocaleSwitchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_switch_to_arabic_and_storefront_uses_rtl(): void
    {
        $this->from(route('login.show'))
            ->post(route('locale.update'), ['locale' => 'ar'])
            ->assertRedirect(route('login.show'))
            ->assertSessionHas('locale', 'ar');

        $this->get(route('login.show'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('تسجيل الدخول');
    }

    public function test_guest_can_switch_back_to_english(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->from(route('login.show'))
            ->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('login.show'))
            ->assertSessionHas('locale', 'en');

        $this->get(route('login.show'))
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('Log in');
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->from(route('login.show'))
            ->post(route('locale.update'), ['locale' => 'fr'])
            ->assertRedirect(route('login.show'))
            ->assertSessionHasErrors('locale');
    }

    public function test_selected_locale_survives_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['locale' => 'ar'])
            ->post(route('logout'))
            ->assertRedirect(route('login.show'))
            ->assertSessionHas('locale', 'ar');

        $this->get(route('login.show'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false);
    }
}
