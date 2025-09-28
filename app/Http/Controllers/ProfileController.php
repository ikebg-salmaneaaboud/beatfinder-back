<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    public function getUserProfile(Request $request)
    {
        $user = $request->user();
        return response()->json($user);
    }

    public function updateUserProfile(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|url',
        ]);

        $user = $request->user();
        $user->update($request->only('name', 'avatar'));

        return response()->json(['message' => 'Perfil actualizado correctamente.']);
    }
}