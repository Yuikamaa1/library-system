<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordTest extends TestCase
{
    public function test_auth_flow_change_password()
    {
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'kamau',
                'username' => 'brian',
                'password' => bcrypt('password123'),
                'role' => 'admin'
            ]);
        }

        // Reset to known state
        $user->password = bcrypt('password123');
        $user->save();

        // 1. Log in with old password
        $response = $this->post('/', [
            'username' => 'brian',
            'password' => 'password123',
        ]);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        // 2. Change password
        $response = $this->actingAs($user)->post('/change-password', [
            'name' => 'kamau',
            'c_password' => 'password123',
            'password' => 'NewSecurePass_789!',
            'password_confirmation' => 'NewSecurePass_789!',
        ]);
        $response->assertSessionHas('success');

        // 3. Log out
        $response = $this->post('/logout');
        $response->assertRedirect('/');
        $this->assertGuest();

        // 4. Log in with new password
        $response = $this->post('/', [
            'username' => 'brian',
            'password' => 'NewSecurePass_789!',
        ]);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        
        echo "\nSUCCESS! Login -> Change Password -> Logout -> Login with new password worked perfectly.\n";
    }
}
