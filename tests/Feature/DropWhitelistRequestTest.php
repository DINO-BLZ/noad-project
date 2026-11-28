<?php

namespace Tests\Feature;

use App\Actions\Drops\ApproveWhitelistAction;
use App\Models\Category;
use App\Models\Drop;
use App\Models\DropWhitelist;
use App\Models\Product;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DropWhitelistRequestTest extends TestCase
{
    use RefreshDatabase;

    private function makeDrop(array $overrides = []): Drop
    {
        return Drop::create(array_merge([
            'name' => 'Test Drop',
            'slug' => 'test-drop-'.uniqid(),
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(3),
            'status' => 'active',
        ], $overrides));
    }

    private function makeProductWithStock(Drop $drop, int $stock): void
    {
        $category = Category::create(['name' => 'Test', 'slug' => 'cat-'.uniqid()]);

        $product = Product::create([
            'name' => 'T-shirt',
            'slug' => 'tshirt-'.uniqid(),
            'price' => 25.00,
            'category_id' => $category->id,
        ]);

        Variant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'stock' => $stock,
            'sku' => 'SKU-'.uniqid(),
            'color' => 'Blue',
        ]);

        $drop->products()->sync([$product->id]);
    }

    public function test_user_can_request_whitelist_for_an_active_drop_with_stock(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop();
        $this->makeProductWithStock($drop, 5);

        $response = $this->actingAs($user)->post(route('drops.request-whitelist', $drop->slug));

        $response->assertRedirect();
        $this->assertDatabaseHas('drop_whitelists', [
            'drop_id' => $drop->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    public function test_request_is_refused_for_an_ended_drop(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop([
            'status' => 'ended',
            'start_date' => now()->subDays(5),
            'end_date' => now()->subDay(),
        ]);
        $this->makeProductWithStock($drop, 5);

        $response = $this->actingAs($user)->post(route('drops.request-whitelist', $drop->slug));

        $response->assertForbidden();
        $this->assertDatabaseMissing('drop_whitelists', [
            'drop_id' => $drop->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_request_is_refused_when_drop_is_sold_out(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop();
        $this->makeProductWithStock($drop, 0);

        $response = $this->actingAs($user)->post(route('drops.request-whitelist', $drop->slug));

        $response->assertForbidden();
        $this->assertDatabaseMissing('drop_whitelists', [
            'drop_id' => $drop->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_duplicate_pending_request_does_not_create_a_second_row(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop();
        $this->makeProductWithStock($drop, 5);

        DropWhitelist::create([
            'drop_id' => $drop->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->actingAs($user)->post(route('drops.request-whitelist', $drop->slug));

        $this->assertDatabaseCount('drop_whitelists', 1);
    }

    public function test_request_after_a_rejection_resets_status_to_pending(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop();
        $this->makeProductWithStock($drop, 5);

        $whitelist = DropWhitelist::create([
            'drop_id' => $drop->id,
            'user_id' => $user->id,
            'status' => 'rejected',
        ]);

        $this->actingAs($user)->post(route('drops.request-whitelist', $drop->slug));

        $this->assertDatabaseCount('drop_whitelists', 1);
        $this->assertEquals('pending', $whitelist->fresh()->status);
    }

    public function test_request_when_already_approved_does_not_change_status(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop();
        $this->makeProductWithStock($drop, 5);

        $whitelist = DropWhitelist::create([
            'drop_id' => $drop->id,
            'user_id' => $user->id,
            'status' => 'approved',
        ]);

        $this->actingAs($user)->post(route('drops.request-whitelist', $drop->slug));

        $this->assertEquals('approved', $whitelist->fresh()->status);
    }

    public function test_guest_cannot_request_whitelist(): void
    {
        $drop = $this->makeDrop();
        $this->makeProductWithStock($drop, 5);

        $response = $this->post(route('drops.request-whitelist', $drop->slug));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('drop_whitelists', 0);
    }

    public function test_whitelist_page_shows_real_drops_58_wilayas_and_no_fake_demo_rows(): void
    {
        $user = User::factory()->create();
        $activeDrop = $this->makeDrop(['name' => 'Real Active Drop']);
        $this->makeProductWithStock($activeDrop, 5);

        $endedDrop = $this->makeDrop([
            'name' => 'Old Ended Drop',
            'start_date' => now()->subDays(5),
            'end_date' => now()->subDay(),
        ]);
        $this->makeProductWithStock($endedDrop, 5);

        $response = $this->actingAs($user)->get(route('whitelist.index'));

        $response->assertOk()
            ->assertSee('REAL ACTIVE DROP')
            ->assertDontSee('OLD ENDED DROP')
            ->assertDontSee('URBAN ARMOUR')
            ->assertDontSee('WL-01-8842-ALG')
            ->assertSee('58 - El Meniaa')
            ->assertSee('Aucune candidature whitelist enregistrée pour le moment.');
    }

    public function test_whitelist_form_validates_and_persists_all_fields(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop();
        $this->makeProductWithStock($drop, 5);

        $response = $this->actingAs($user)->post(route('whitelist.store'), [
            'drop_id' => $drop->id,
            'name' => 'Amine Benali',
            'email' => 'amine@example.com',
            'phone' => '+213 550 12 34 56',
            'wilaya' => '16 - Alger',
            'preferred_size' => 'L',
            'motivation' => 'Fan de la première heure',
            'terms_whitelist' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('drop_whitelists', [
            'drop_id' => $drop->id,
            'user_id' => $user->id,
            'full_name' => 'Amine Benali',
            'email' => 'amine@example.com',
            'phone' => '0550123456',
            'wilaya' => '16 - Alger',
            'preferred_size' => 'L',
            'motivation' => 'Fan de la première heure',
            'terms_accepted' => true,
            'status' => 'pending',
        ]);
    }

    public function test_whitelist_form_rejects_invalid_wilaya_and_missing_terms(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop();
        $this->makeProductWithStock($drop, 5);

        $response = $this->actingAs($user)->post(route('whitelist.store'), [
            'drop_id' => $drop->id,
            'name' => 'Amine Benali',
            'email' => 'amine@example.com',
            'phone' => '0550123456',
            'wilaya' => 'autre',
            'preferred_size' => 'L',
        ]);

        $response->assertSessionHasErrors(['wilaya', 'terms_whitelist']);
        $this->assertDatabaseCount('drop_whitelists', 0);
    }

    public function test_whitelist_form_rejects_invalid_phone_numbers_with_a_french_error(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop();
        $this->makeProductWithStock($drop, 5);

        foreach (['0455123456', '055512345', '05551234567', 'abc', ''] as $phone) {
            $response = $this->actingAs($user)->post(route('whitelist.store'), [
                'drop_id' => $drop->id,
                'name' => 'Amine Benali',
                'email' => 'amine@example.com',
                'phone' => $phone,
                'wilaya' => '16 - Alger',
                'preferred_size' => 'L',
                'terms_whitelist' => '1',
            ]);

            $response->assertSessionHasErrors('phone');
            $this->assertStringContainsString(
                'numéro',
                session('errors')->getBag('default')->first('phone')
            );
        }

        $this->assertDatabaseCount('drop_whitelists', 0);
    }

    public function test_approving_whitelist_generates_access_key_and_window_and_renders_on_index(): void
    {
        $user = User::factory()->create();
        $drop = $this->makeDrop([
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(5),
        ]);
        $this->makeProductWithStock($drop, 5);

        $whitelist = DropWhitelist::create([
            'drop_id' => $drop->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $approved = app(ApproveWhitelistAction::class)->execute($drop, $whitelist);

        $this->assertNotNull($approved->access_key);
        $this->assertStringStartsWith('WL-', $approved->access_key);
        $this->assertNotNull($approved->access_window);

        $this->actingAs($user)
            ->get(route('whitelist.index'))
            ->assertOk()
            ->assertSee($approved->access_key)
            ->assertSee($approved->access_window)
            ->assertSee(route('drops.show', $drop));
    }
}
