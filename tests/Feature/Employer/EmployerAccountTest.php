<?php

namespace Tests\Feature\Employer;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployerAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_account_routes_are_disabled(): void
    {
        $this->get('/perusahaan/daftar')->assertNotFound();
        $this->get('/perusahaan/masuk')->assertNotFound();
        $this->get('/perusahaan/dashboard')->assertNotFound();
    }
}
