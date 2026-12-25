<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_hides_which_emails_exist_and_limits_attempts(): void
    {
        $attempt = fn () => $this->from('/login')->post('/login', ['email' => 'nobody@example.test', 'password' => 'wrong']);

        $attempt()->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);
        foreach (range(2, 5) as $ignored) {
            $attempt()->assertRedirect('/login');
        }
        $attempt()->assertStatus(429);
    }
}
