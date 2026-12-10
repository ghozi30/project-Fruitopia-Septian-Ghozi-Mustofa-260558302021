<?php

use App\Models\User;
use Livewire\Volt\Volt;

test('user baru yang register otomatis memiliki role buyer, is_active true, dan diarahkan ke home', function () {
    $component = Volt::test('pages.auth.register')
        ->set('name', 'Budi Santoso')
        ->set('email', 'budi@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123');

    $component->call('register');

    $component
        ->assertHasNoErrors()
        ->assertRedirect(route('home', absolute: false));

    $this->assertAuthenticated();

    $user = User::where('email', 'budi@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('buyer')
        ->and($user->is_active)->toBeTrue()
        ->and($user->isBuyer())->toBeTrue();
});

test('admin yang login diarahkan ke admin dashboard sedangkan buyer diarahkan ke home', function () {
    $admin = User::factory()->admin()->create([
        'email' => 'admin@fruitopia.com',
        'password' => bcrypt('password123'),
        'is_active' => true,
    ]);

    $adminComponent = Volt::test('pages.auth.login')
        ->set('form.email', $admin->email)
        ->set('form.password', 'password123');

    $adminComponent->call('login');

    $adminComponent
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.dashboard', absolute: false));

    auth()->logout();

    $buyer = User::factory()->buyer()->create([
        'email' => 'buyer@fruitopia.com',
        'password' => bcrypt('password123'),
        'is_active' => true,
    ]);

    $buyerComponent = Volt::test('pages.auth.login')
        ->set('form.email', $buyer->email)
        ->set('form.password', 'password123');

    $buyerComponent->call('login');

    $buyerComponent
        ->assertHasNoErrors()
        ->assertRedirect(route('home', absolute: false));
});

test('buyer yang mencoba membuka admin dashboard ditolak dengan status 403 forbidden', function () {
    $buyer = User::factory()->buyer()->create();

    $this->actingAs($buyer);

    $response = $this->get('/admin/dashboard');

    $response->assertForbidden();
});

test('admin dapat mengakses admin dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $response = $this->get('/admin/dashboard');

    $response->assertOk()
        ->assertSee('Dashboard Admin Fruitopia');
});

test('user dengan is_active false ditolak saat mencoba login', function () {
    $inactiveUser = User::factory()->inactive()->create([
        'email' => 'inactive@fruitopia.com',
        'password' => bcrypt('password123'),
    ]);

    $component = Volt::test('pages.auth.login')
        ->set('form.email', $inactiveUser->email)
        ->set('form.password', 'password123');

    $component->call('login');

    $component
        ->assertHasErrors(['form.email'])
        ->assertNoRedirect();

    $this->assertGuest();
});

test('user yang sudah login berhasil memperbarui name phone dan address di halaman profile', function () {
    $user = User::factory()->create([
        'name' => 'Nama Lama',
        'email' => 'profil@fruitopia.com',
        'phone' => '0811111111',
        'address' => 'Alamat Lama',
    ]);

    $this->actingAs($user);

    $component = Volt::test('profile.update-profile-information-form')
        ->assertSet('name', 'Nama Lama')
        ->assertSet('email', 'profil@fruitopia.com')
        ->assertSet('phone', '0811111111')
        ->assertSet('address', 'Alamat Lama')
        ->set('name', 'Nama Baru')
        ->set('phone', '089999888777')
        ->set('address', 'Jl. Buah Segar No. 99, Jakarta')
        ->call('updateProfileInformation');

    $component
        ->assertHasNoErrors()
        ->assertNoRedirect();

    $user->refresh();

    expect($user->name)->toBe('Nama Baru')
        ->and($user->phone)->toBe('089999888777')
        ->and($user->address)->toBe('Jl. Buah Segar No. 99, Jakarta');
});

test('user tidak aktif yang mengakses route yang diproteksi role dipaksa logout dan diarahkan ke login', function () {
    $inactiveUser = User::factory()->inactive()->create();

    $this->actingAs($inactiveUser);

    $response = $this->get('/dashboard');

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

test('route dashboard mengarahkan otomatis sesuai role', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);
    $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));

    auth()->logout();

    $buyer = User::factory()->buyer()->create();
    $this->actingAs($buyer);
    $this->get('/dashboard')->assertRedirect(route('home'));
});
