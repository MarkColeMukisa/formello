<?php

namespace App\Http\Controllers;

use App\Forms\UserForm;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Show the create user form.
     */
    public function create(): View
    {
        // Instantiate the form in CREATE mode (pass the model class)
        $formello = new UserForm(User::class);

        return view('index', [
            'formello' => $formello,
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request): RedirectResponse
    {
        // Basic validation (Formello also handles field generation)
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        // Create user (password will be hashed via cast in the model)
        User::create($data);

        return redirect()->route('users.create')->with('status', 'User created successfully.');
    }
}
