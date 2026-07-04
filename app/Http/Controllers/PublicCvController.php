<?php

namespace App\Http\Controllers;

use App\Models\CvProfile;
use Illuminate\Http\Request;

class PublicCvController extends Controller
{
    /**
     * Tampilkan CV publik berdasarkan username.
     */
    public function show($username)
    {
        $cvProfile = CvProfile::with(['educations', 'experiences', 'skills', 'projects', 'certifications', 'languages'])
            ->where('username', $username)
            ->where('is_public', 1)
            ->firstOrFail();

        return view('public-cv', compact('cvProfile'));
    }
}
