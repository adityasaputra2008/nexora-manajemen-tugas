<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): RedirectResponse
    {
        session()->reflash();

        return redirect()->route('home')->with('open_auth_modal', 'register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'nip' => ['required', 'string', 'max:50', 'unique:'.User::class],
            'department_id' => ['required', 'exists:departments,id'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nip' => $validated['nip'],
            'department_id' => $validated['department_id'],
            'phone' => $validated['phone'] ?? null,
            'role' => 'member',
            'status' => 'pending',
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::log(
            action: 'user_registered',
            description: "Pendaftaran akun baru oleh {$user->name} ({$user->nip}) menunggu persetujuan.",
            category: 'auth',
            subject: $user,
            userId: $user->id
        );

        return redirect()->route('registration.status', ['identifier' => $user->nip])
            ->with('status', 'Pendaftaran berhasil dikirim. Akun Anda sedang dalam antrean verifikasi Administrator/Koordinator.');
    }
}
