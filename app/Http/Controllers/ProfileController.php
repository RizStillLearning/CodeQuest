<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()->route('profile.edit')->with('status', 'Profilmu sudah disimpan.');
    }

    /**
     * Deletes the account with all its progress, XP, discussions, and replies
     * (their rows cascade).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'confirm_delete' => ['accepted'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Akunmu sudah dihapus. Terima kasih sudah belajar di CodeQuest.');
    }
}
