<?php

namespace App\Http\Controllers;

use App\Http\Requests\changePasswordRequest;
use App\Models\auther;
use App\Models\book;
use App\Models\book_issue;
use App\Models\category;
use App\Models\publisher;
use App\Models\Student;
use App\Models\Teacher;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class dashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'books' => book::count(),
            'students' => Student::count(),
            'issued_books' => book_issue::where('issue_status', 'N')->count(),
            'available_books' => Book::where('status', 'Available')->count(),
            'teacher' => Teacher::count(),
        ]);
    }

    public function change_password_view()
    {
        return view('reset_password');
    }

    public function change_password(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'c_password' => 'required|string',
            'password' => [
                'nullable', 
                'string', 
                'confirmed', 
                Password::min(8)->letters()->mixedCase()->numbers()->symbols()
            ],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Use Hash::check instead of raw password_verify for framework consistency
        if (!Hash::check($request->c_password, $user->password)) {
            Log::warning('Failed profile update attempt (invalid current password)', ['user_id' => $user->id]);
            return redirect()->back()->withErrors(['c_password' => 'The current password you entered is incorrect.']);
        }

        $user->name = $request->name;
        
        // Only update password if a new one is provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            Log::info('User updated password', ['user_id' => $user->id]);
        } else {
            Log::info('User updated profile (name only)', ['user_id' => $user->id]);
        }
        
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Account settings updated successfully.');
    }
}
