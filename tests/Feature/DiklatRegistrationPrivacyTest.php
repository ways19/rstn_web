<?php

namespace Tests\Feature;

use App\Models\DiklatProgram;
use App\Models\DiklatRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiklatRegistrationPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_registration_data_requires_the_access_token(): void
    {
        $this->withoutVite();
        $registration = $this->createRegistration();

        $this->get(route('information.diklat.registration.success', $registration->registration_number))
            ->assertNotFound();

        $this->get(route('information.diklat.registration.proof', $registration->registration_number))
            ->assertNotFound();

        $this->post(route('information.diklat.track.search'), [
            'token' => $registration->registration_number,
        ])->assertSessionHasErrors('token')
            ->assertDontSee('Sensitive Applicant');

        $this->get(route('information.diklat.registration.success', $registration->access_token))
            ->assertOk()
            ->assertSee('Sensitive Applicant')
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('Referrer-Policy', 'no-referrer');

        $this->post(route('information.diklat.track.search'), [
            'token' => $registration->access_token,
        ])->assertOk()
            ->assertSee('Sensitive Applicant')
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('Referrer-Policy', 'no-referrer');
    }

    private function createRegistration(): DiklatRegistration
    {
        $program = DiklatProgram::create([
            'category' => 'pelatihan',
            'name' => 'Private training program',
        ]);

        return DiklatRegistration::create([
            'diklat_program_id' => $program->id,
            'registration_number' => 'DKL-20261001-123456',
            'access_token' => str_repeat('A', 64),
            'full_name' => 'Sensitive Applicant',
            'institution' => 'Sensitive Institution',
            'phone' => '08123456789',
            'email' => 'applicant@example.test',
            'status' => 'diajukan',
        ]);
    }
}
