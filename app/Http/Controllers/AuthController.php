<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:client,producer,admin', 
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role 
        ]);

        event(new Registered($user));

        return response()->json(['message' => 'Usuario registrado exitosamente'], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Credenciales inválidas'], 401);
        }

        $token = $user->createToken('token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,  
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada exitosamente']);
    }

    public function verifyEmail(Request $request)
    {
        try {
            $user = User::find($request->id);
            
            if (!$user) {
                return redirect(env('FRONTEND_URL') . '/email-verification/error?message=usuario-no-encontrado');
            }

            if (!hash_equals(sha1($user->getEmailForVerification()), $request->hash)) {
                return redirect(env('FRONTEND_URL') . '/email-verification/error?message=url-invalida');
            }

            if ($user->hasVerifiedEmail()) {
                return redirect(env('FRONTEND_URL') . '/email-verification/error?message=ya-verificado');
            }

            $user->markEmailAsVerified();

            return redirect(env('FRONTEND_URL') . '/email-verification/success');
        } catch (\Exception $e) {
            return redirect(env('FRONTEND_URL') . '/email-verification/error?message=error-general');
        }
    }

    public function resendVerificationEmail(Request $request)
    {
        try {
            if ($request->user()->hasVerifiedEmail()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'El email ya está verificado'
                ], 400);
            }

            $request->user()->sendEmailVerificationNotification();

            return response()->json([
                'status' => 'success',
                'message' => 'Link de verificación enviado'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al enviar email de verificación',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}