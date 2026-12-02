<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerificationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_endpoint_verify_student_responde_a_token_invalido(): void
    {
        $response = $this->getJson('/api/verify-student/token-invalido-123');

        // Ajusta el código esperado según devuelva tu VerificationController (ej. 404 o 400)
        $response->assertStatus(404);
    }
}
