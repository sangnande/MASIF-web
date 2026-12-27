<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_homepage_is_rendered_by_laravel_with_backend_data_and_assets(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Bersama')
            ->assertSee('window.MASIF_DATA', false)
            ->assertSee('Nama Ketua (contoh)')
            ->assertSee('css/style.css')
            ->assertSee('js/script.js')
            ->assertSee('assets/logo-masif.png');
    }
}
