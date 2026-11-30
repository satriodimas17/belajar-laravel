<?php

/**
 * Tes bawaan Laravel: halaman beranda harus bisa dibuka (HTTP 200).
 * Nama    : Dimas Satrio Wicaksono
 */

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Dimas Satrio Wicaksono');
    }
}
