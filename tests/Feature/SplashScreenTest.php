<?php

use App\Models\User;

test('halaman katalog dan halaman login memuat splash screen intro fruitopia', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeHtml('id="fruitopia-splash"');

    $this->get(route('login'))
        ->assertOk()
        ->assertSeeHtml('id="fruitopia-splash"');
});

test('dashboard admin tidak menampilkan splash screen agar admin langsung bekerja', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertDontSeeHtml('id="fruitopia-splash"');
});
