<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $profile = Profile::with(['skills', 'projects'])->first();

        return view('welcome', compact('profile'));
    }
}
