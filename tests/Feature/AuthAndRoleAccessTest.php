<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_and_register_pages(): void
    {
        $this->get(route('login'))->assertStatus(200)->assertSee('Masuk ke NexaMarket');
        $this->get(route('register'))->assertStatus(200)->assertSee('Buat Akun Baru');
    }

    public function test_user_can_register_and_gets_user_role_and_cart(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Mahasiswa Baru',
            'email' => 'mahasiswa@test.com',
            'phone' => '081299998888',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'mahasiswa@test.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertNotNull($user->cart);
    }

    public function test_admin_and_user_login_redirect_to_respective_dashboards(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@marketplace.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $user = User::factory()->create([
            'email' => 'user@marketplace.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('user.dashboard'));
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'user@marketplace.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'user@marketplace.test',
            'password' => 'salah123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_middleware_blocks_unauthorized_direct_url_access(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        // Guest diarahkan ke login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('user.dashboard'))->assertRedirect(route('login'));
        $this->get(route('profile.edit'))->assertRedirect(route('login'));

        // User biasa dilarang membuka halaman admin (403)
        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);

        // User biasa bisa membuka dashboard user
        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertStatus(200)
            ->assertSee('Akun Pembeli');

        // Admin bisa membuka dashboard admin
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Administrator');

        // Admin tidak membuka dashboard khusus pembeli (403)
        $this->actingAs($admin)
            ->get(route('user.dashboard'))
            ->assertStatus(403);
    }

    public function test_authenticated_user_can_update_profile_and_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@test.com',
            'password' => Hash::make('passwordLama123'),
            'role' => 'user',
        ]);

        $fakeAvatar = UploadedFile::fake()->image('avatar.jpg', 200, 200);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nama Baru',
                'email' => 'baru@test.com',
                'phone' => '08123450000',
                'avatar' => $fakeAvatar,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@test.com', $user->email);
        $this->assertNotNull($user->avatar);

        try {
            $this->assertFileExists(public_path($user->avatar));

            // Uji password lama salah
            $this->actingAs($user)
                ->from(route('profile.edit'))
                ->put(route('profile.password'), [
                    'current_password' => 'passwordSalah',
                    'password' => 'passwordBaru123',
                    'password_confirmation' => 'passwordBaru123',
                ])
                ->assertSessionHasErrors('current_password');

            $this->assertTrue(Hash::check('passwordLama123', $user->fresh()->password));

            // Uji password lama benar
            $this->actingAs($user)
                ->put(route('profile.password'), [
                    'current_password' => 'passwordLama123',
                    'password' => 'passwordBaru123',
                    'password_confirmation' => 'passwordBaru123',
                ])
                ->assertRedirect(route('profile.edit'))
                ->assertSessionHas('password_success');

            $this->assertTrue(Hash::check('passwordBaru123', $user->fresh()->password));
        } finally {
            if ($user->avatar && File::exists(public_path($user->avatar))) {
                File::delete(public_path($user->avatar));
            }
        }
    }
}
