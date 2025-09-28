<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Models\Beat;

class AdminController extends Controller
{
    /**
     * Obtener detalles de un usuario por ID.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        return response()->json($user, 200);
    }

    /**
     * Actualizar detalles de un usuario.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateUser(Request $request, $id)
    {
        // Validar los datos de entrada
        $validatedData = $this->validateUpdateRequest($request, $id);

        if ($validatedData->fails()) {
            return response()->json([
                'error' => $validatedData->errors()
            ], 422);
        }

        try {
            // Buscar el usuario
            $user = User::findOrFail($id);

            // Actualizar campos del usuario
            $user->fill($request->only(['name', 'email', 'avatar']));
            $user->save();

            return response()->json([
                'message' => 'Usuario actualizado con éxito',
                'user' => $user
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validar la solicitud de actualización de usuario.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Contracts\Validation\Validator
     */
    private function validateUpdateRequest(Request $request, $id)
    {
        return Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'avatar' => 'nullable|url',
        ]);
    }

    public function getStats() {
        $userCount = User::count();
        $beatCount = Beat::count();

        return response()->json([
            'users_count' => $userCount,
            'beats_count' => $beatCount
        ]);
    }

}
