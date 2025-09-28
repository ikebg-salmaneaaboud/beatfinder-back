<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class UserController extends Controller
{
    public function getUsers()
    {
        try {
            $users = User::all();
            return response()->json($users);
        } catch (\Exception $e) {
            \Log::error('Error al obtener los usuarios: ' . $e->getMessage());
            return response()->json(['error' => 'Error al obtener los usuarios'], 500);            
        }
    }

    public function getUser($id)
    {
        $user = User::find($id);
        if ($user) {
            return response()->json($user);
        }
        return response()->json(['message' => 'Usuario no encontrado.'], 404);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::find($id);
        if ($user && $request->user()->id === $user->id) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $id,
                'avatar' => 'nullable|url',
            ]);

            $user->update($request->only('name', 'email', 'avatar'));
            return response()->json(['message' => 'Perfil actualizado correctamente.']);
        }
        return response()->json(['message' => 'No autorizado para editar este perfil.'], 403);
    }


    public function updateUserStatus(Request $request, $id)
    {
        // Validar la entrada
        $request->validate([
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            // Buscar el usuario
            $user = User::findOrFail($id);

            // Actualizar el estado del usuario
            $user->status = $request->input('status');
            $user->save();

            return response()->json([
                'message' => 'Estado del usuario actualizado con éxito',
                'user' => $user
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el estado del usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    
    
}
