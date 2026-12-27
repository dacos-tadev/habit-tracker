<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HabitController
{
    public function store(Request $request, #[CurrentUser] User $user): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);

        $user->addHabit($data['name']);

        return to_route('today');
    }
}
