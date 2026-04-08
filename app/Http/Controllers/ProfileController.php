<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse //passe d'abbord par profileUpdateRequest pour règle de validation.
    {
        $request->user()->fill($request->validated());//gère les champs text (pas mes chemin iamges)

        if ($request->user()->isDirty('email')) { //si c'est le meme email on touche pas.
            $request->user()->email_verified_at = null;
        }

        if ($request->hasFile('picture_profil')) { //verifi que ya 'un fichier
            $path = $request->file('picture_profil')->store('picture_profil_folder' , 'public'); //store le fichier
            $request->user()->picture_profil = $path; //envoie le fichier dans la migration
        };

        $request->user()->save(); //enregistre ma requete

        return Redirect::route('profile.edit')->with('status', 'profile-updated'); // redirige vers profile.edit
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
