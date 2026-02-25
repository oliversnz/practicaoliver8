<?php

namespace App\Http\Controllers;

use App\Services\FileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    protected FileService $fileService;

    public function __construct(FileService $fileService)
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar la página de ajustes del perfil
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Actualizar información del perfil
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ], [
            'name.required'      => 'El nombre es obligatorio.',
            'email.required'     => 'El correo es obligatorio.',
            'email.unique'       => 'Este correo ya está en uso por otra cuenta.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'avatar.image'       => 'El archivo debe ser una imagen.',
            'avatar.max'         => 'La imagen no debe superar los 5MB.',
        ]);

        $user->name  = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // Procesar nueva foto de perfil
        if ($request->hasFile('avatar')) {
            $fileService = app(FileService::class);
            $oldAvatar   = $user->avatar;

            $uploadResult = $fileService->upload($request->file('avatar'), 'users');

            if ($uploadResult['success']) {
                $user->avatar = $uploadResult['path'];
                $user->save();

                if ($oldAvatar) {
                    $fileService->delete($oldAvatar);
                }
            } else {
                return back()
                    ->withInput()
                    ->with('error', 'No se pudo subir la imagen. Intenta nuevamente.');
            }
        }

        return back()->with('success', '¡Perfil actualizado correctamente!');
    }

    /**
     * Eliminar la foto de perfil actual
     */
    public function removeAvatar()
    {
        $user = Auth::user();

        if ($user->avatar) {
            $fileService = app(FileService::class);
            $fileService->delete($user->avatar);
            $user->avatar = null;
            $user->save();
        }

        return back()->with('success', 'Foto de perfil eliminada.');
    }
}
