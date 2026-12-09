<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminCrudApiTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'admin12345',
            'role' => 'admin',
        ]);
    }

    private function deleteUploadedImage(string $filename): void
    {
        $path = public_path('images/'.$filename);

        if ($filename && file_exists($path)) {
            unlink($path);
        }
    }

    // --- Web auth & guards ---

    public function test_guest_is_redirected_from_admin_dashboard_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_login_page_renders(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('Endmin Login');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $this->adminUser();

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@example.com',
            'password' => 'admin12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_rejects_wrong_password(): void
    {
        $this->adminUser();

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@example.com',
            'password' => 'salah-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // --- Web collections CRUD ---

    public function test_admin_collections_index_lists_existing_collections(): void
    {
        $admin = $this->adminUser();
        Collection::factory()->create(['title' => 'Mars at Dawn']);

        $this->actingAs($admin)
            ->get(route('admin.collections.index'))
            ->assertOk()
            ->assertSee('Mars at Dawn');
    }

    public function test_admin_can_create_collection_with_image(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->post(route('admin.collections.store'), [
            'title' => 'Nebula Lullaby',
            'creator' => 'Selene Park',
            'price_eth' => '2.30',
            'collection' => 'Deep Space',
            'description' => 'Soft violet clouds.',
            'image' => UploadedFile::fake()->image('nebula.jpg'),
        ])->assertRedirect(route('admin.collections.index'));

        $this->assertDatabaseHas('collections', [
            'title' => 'Nebula Lullaby',
            'creator' => 'Selene Park',
            'collection' => 'Deep Space',
        ]);

        $this->deleteUploadedImage((string) Collection::where('title', 'Nebula Lullaby')->value('image'));
    }

    public function test_admin_can_update_collection_without_replacing_image(): void
    {
        $admin = $this->adminUser();
        $collection = Collection::factory()->create(['image' => 'mars.jpg']);

        $this->actingAs($admin)->put(route('admin.collections.update', $collection), [
            'title' => 'Mars at Dawn (Revised)',
            'creator' => $collection->creator,
            'price_eth' => '1.00',
            'collection' => $collection->collection,
            'description' => $collection->description,
        ])->assertRedirect(route('admin.collections.index'));

        $this->assertDatabaseHas('collections', [
            'id' => $collection->id,
            'title' => 'Mars at Dawn (Revised)',
            'image' => 'mars.jpg',
        ]);
    }

    public function test_admin_can_delete_collection(): void
    {
        $admin = $this->adminUser();
        $collection = Collection::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.collections.destroy', $collection))
            ->assertRedirect(route('admin.collections.index'));

        $this->assertDatabaseMissing('collections', ['id' => $collection->id]);
    }

    public function test_admin_can_stream_collections_pdf(): void
    {
        $admin = $this->adminUser();
        Collection::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.collections.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    // --- Web users JSON CRUD (DataTables on admin.users page) ---

    public function test_users_data_endpoint_returns_phone_address_role(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->getJson(route('admin.users.data'))
            ->assertOk()
            ->assertJsonPath('data.0.email', 'admin@example.com')
            ->assertJsonStructure(['data' => [['id', 'name', 'email', 'phone', 'address', 'role']]]);
    }

    public function test_web_user_crud_via_json_endpoints(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)->postJson(route('admin.users.store'), [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'phone' => '0812000000',
            'address' => 'Jakarta',
            'role' => 'user',
        ])->assertCreated()->assertJsonPath('data.email', 'budi@example.com');

        $budi = User::where('email', 'budi@example.com')->firstOrFail();

        // Update without password keeps the existing password.
        $this->actingAs($admin)->putJson(route('admin.users.update', $budi), [
            'name' => 'Budi Diubah',
            'email' => 'budi@example.com',
            'phone' => '0812999999',
            'address' => 'Bandung',
            'role' => 'admin',
        ])->assertOk()->assertJsonPath('data.name', 'Budi Diubah');

        $this->actingAs($admin)
            ->deleteJson(route('admin.users.destroy', $budi))
            ->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $budi->id]);
    }

    public function test_admin_cannot_delete_own_account_via_web(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->deleteJson(route('admin.users.destroy', $admin))
            ->assertUnprocessable();
    }

    // --- API auth ---

    public function test_api_register_forces_user_role_and_returns_token(): void
    {
        $this->postJson(route('api.register'), [
            'name' => 'Publik',
            'email' => 'publik@example.com',
            'password' => 'rahasia123',
            'role' => 'admin',
        ])->assertCreated()
            ->assertJsonPath('user.role', 'user')
            ->assertJsonStructure(['access_token']);

        $this->assertDatabaseHas('users', ['email' => 'publik@example.com', 'role' => 'user']);
    }

    public function test_api_login_success_and_failure(): void
    {
        $this->adminUser();

        $this->postJson(route('api.login'), [
            'email' => 'admin@example.com',
            'password' => 'password-salah',
        ])->assertUnauthorized();

        $this->postJson(route('api.login'), [
            'email' => 'admin@example.com',
            'password' => 'admin12345',
        ])->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonStructure(['access_token']);
    }

    // --- API users & collections (Sanctum protected) ---

    public function test_api_resources_require_authentication(): void
    {
        $this->getJson('/api/users')->assertUnauthorized();
        $this->getJson('/api/collections')->assertUnauthorized();
        $this->getJson('/api/users-list')->assertUnauthorized();
    }

    public function test_api_users_crud_with_sanctum_token(): void
    {
        $admin = $this->adminUser();
        Sanctum::actingAs($admin);

        $this->getJson(route('list-users'))
            ->assertOk()
            ->assertJsonPath('data.0.email', 'admin@example.com');

        $this->postJson('/api/users', [
            'name' => 'Api User',
            'email' => 'api@example.com',
            'password' => 'rahasia123',
            'role' => 'user',
        ])->assertCreated();

        $apiUser = User::where('email', 'api@example.com')->firstOrFail();

        $this->getJson('/api/users/'.$apiUser->id)
            ->assertOk()
            ->assertJsonPath('data.email', 'api@example.com');

        $this->putJson('/api/users/'.$apiUser->id, [
            'name' => 'Api User Diubah',
            'email' => 'api@example.com',
        ])->assertOk()->assertJsonPath('data.name', 'Api User Diubah');

        $this->deleteJson('/api/users/'.$apiUser->id)->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $apiUser->id]);

        $this->deleteJson('/api/users/'.$admin->id)->assertUnprocessable();
    }

    public function test_api_collections_crud_with_sanctum_token(): void
    {
        $admin = $this->adminUser();
        Sanctum::actingAs($admin);

        $this->postJson('/api/collections', [
            'title' => 'Aurora Over the Dome',
            'creator' => 'Mira Okafor',
            'price_eth' => '1.25',
            'collection' => 'Cosmic Phenomena',
            'description' => 'Green and violet auroras.',
            'image' => UploadedFile::fake()->image('aurora.jpg'),
        ])->assertCreated()->assertJsonPath('data.title', 'Aurora Over the Dome');

        $collection = Collection::where('title', 'Aurora Over the Dome')->firstOrFail();

        $this->getJson('/api/collections/'.$collection->id)
            ->assertOk()
            ->assertJsonPath('data.creator', 'Mira Okafor');

        $this->putJson('/api/collections/'.$collection->id, [
            'title' => 'Aurora Over the Dome',
            'creator' => 'Mira Okafor',
            'price_eth' => '1.50',
            'collection' => 'Cosmic Phenomena',
            'description' => 'Green and violet auroras.',
        ])->assertOk()->assertJsonPath('data.price_eth', '1.5000');

        $this->deleteJson('/api/collections/'.$collection->id)->assertOk();
        $this->assertDatabaseMissing('collections', ['id' => $collection->id]);
    }

    public function test_public_collection_pages_still_work(): void
    {
        Collection::factory()->create(['title' => 'Mars at Dawn', 'image' => 'mars.jpg']);

        $this->get(route('collection.index'))->assertOk()->assertSee('Mars at Dawn');
        $this->get(route('collection.show', Collection::firstOrFail()))->assertOk();
    }
}
