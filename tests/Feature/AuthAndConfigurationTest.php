<?php

namespace Tests\Feature;

use App\Models\Configuration\Category;
use App\Models\Configuration\City;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_protected_routes(): void
    {
        $this->get(route('home'))->assertRedirect(route('login'));
        $this->get(route('category.index'))->assertRedirect(route('login'));
        $this->get(route('city.index'))->assertRedirect(route('login'));
    }

    public function test_seeded_user_can_login_view_dashboard_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('login'))->assertOk()->assertSee('Login To Your Account');

        $this->post('/login', [
            'email' => 'admin@mobileshop.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin@mobileshop.com',
            'password' => '12345678',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Category')
            ->assertSee('City');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_authenticated_user_can_manage_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('category.index'))
            ->assertOk()
            ->assertSee('Categories List');

        $this->actingAs($user)
            ->postJson(route('category.store'), ['category_name' => 'Smartphones'])
            ->assertOk()
            ->assertJson(['status' => 200]);

        $category = Category::where('category_name', 'Smartphones')->firstOrFail();

        $this->actingAs($user)
            ->getJson(route('category.get_data'))
            ->assertOk()
            ->assertJsonFragment(['category_name' => 'Smartphones']);

        $this->actingAs($user)
            ->postJson(route('category.update', $category->id), ['category_name' => 'Mobile Phones'])
            ->assertOk()
            ->assertJson(['status' => 200]);

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'category_name' => 'Mobile Phones']);

        $this->actingAs($user)
            ->postJson(route('category.status'), ['id' => $category->id])
            ->assertOk()
            ->assertJson(['status' => 200, 'category_status' => 0]);

        $this->actingAs($user)
            ->getJson(route('category.delete', $category->id))
            ->assertOk()
            ->assertJson(['status' => 200]);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_authenticated_user_can_manage_cities(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('city.index'))
            ->assertOk()
            ->assertSee('City List');

        $this->actingAs($user)
            ->postJson(route('city.store'), ['city_name' => 'Lahore'])
            ->assertOk()
            ->assertJson(['status' => 200]);

        $city = City::where('city_name', 'Lahore')->firstOrFail();

        $this->actingAs($user)
            ->getJson(route('city.get_data'))
            ->assertOk()
            ->assertJsonFragment(['city_name' => 'Lahore']);

        $this->actingAs($user)
            ->postJson(route('city.update', $city->id), ['city_name' => 'Karachi'])
            ->assertOk()
            ->assertJson(['status' => 200]);

        $this->assertDatabaseHas('cities', ['id' => $city->id, 'city_name' => 'Karachi']);

        $this->actingAs($user)
            ->postJson(route('city.status'), ['id' => $city->id])
            ->assertOk()
            ->assertJson(['status' => 200, 'city_status' => 0]);

        $this->actingAs($user)
            ->getJson(route('city.delete', $city->id))
            ->assertOk()
            ->assertJson(['status' => 200]);

        $this->assertDatabaseMissing('cities', ['id' => $city->id]);
    }
}
