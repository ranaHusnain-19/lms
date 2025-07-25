<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Notifications\RealtorWelcomeNotification;

class RegisteredUserController extends Controller
{

    // app/Http/Controllers/Auth/RegisteredUserController.php
    public function index()
    {
        // Direct role check (alternative)
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    
        $realtors = User::where('role', 'user')
                    ->orderBy('created_at', 'desc')
                    ->get(['name', 'email', 'created_at', 'role']);
    
        return view('admin.view-realtors', compact('realtors'));
    }

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Only allow admin access
        $this->authorize('create', User::class);
        
        return view('auth.register', [
            'roles' => ['user', 'admin'] // Or get from config/enum
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Only allow admin access
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:user,admin'], // Validate role
        ]);

        $plainPassword = $validated['password'];

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($plainPassword),
            'role' => $request->role, // Use the selected role
            'email_verified_at' => now(), 
        ]);

        event(new Registered($user));

        // Send greeting email
        $user->notify(new RealtorWelcomeNotification($user, $plainPassword));

        // Don't login as the new user - redirect back to admin dashboard
        return redirect()->route('admin.realtors.index')
            ->with('success', 'User created successfully');
    }
}