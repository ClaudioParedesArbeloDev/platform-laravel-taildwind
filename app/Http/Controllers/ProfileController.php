<?php

namespace App\Http\Controllers;

use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class ProfileController extends Controller
{


    public function edit()
    {
        $user = auth()->user();
        return view('pages.dashboard.profile', compact('user'));
    }

    
    public function update(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
            'lastname' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // Accounts created through Auth0 have no local password to confirm.
        if ($user->password) {
            $rules['current_password'] = ['exclude_without:password', 'required', 'current_password'];
        }

        $request->validate($rules, [
            'current_password.required' => 'Ingresá tu contraseña actual para cambiarla.',
            'current_password.current_password' => 'La contraseña actual no es correcta.',
        ]);

        $user->update([
            'name' => $request->name,
            'lastname' => $request->lastname,
            'address' => $request->address,
            'phone' => $request->phone,
            'username' => $request->username,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        
        if ($request->hasFile('avatar')) {
            
           

            if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar->avatar)) {
                Storage::disk('public')->delete('avatars/' . $user->avatar->avatar);
                
            } 
            
           
            $upload = $request->file('avatar');
            $image = Image::read($upload)
                ->scale(height: 300);

            $avatarName = Str::random() . '.' . $upload->getClientOriginalExtension();
           
            Storage::disk('public')->put(
                'avatars/' . $avatarName,
                $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
            );
        
            
            $user->avatar()->updateOrCreate(
                ['user_id' => $user->id],
                ['avatar' => $avatarName]
                );
            }

        return redirect()->back()->with('success', 'Perfil actualizado correctamente');
    }
}
