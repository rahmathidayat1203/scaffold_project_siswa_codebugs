<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Memastikan halaman beranda scaffold dapat diakses dan merender layout Bootstrap 5.
     */
    public function testHalamanBerandaDapatDiakses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Fondasi Proyek Laravel Siap Digunakan');
        $response->assertSee('Bootstrap 5, CSS Standar & Vanilla JS');
    }

    /**
     * Memastikan halaman dashboard awal scaffold dapat diakses.
     */
    public function testHalamanDashboardAwalDapatDiakses(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Awal');
        $response->assertSee('MVC Standar');
    }
}
