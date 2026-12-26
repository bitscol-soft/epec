<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\Award;
use App\Models\Section;
use App\Models\Team;

class AboutController extends Controller
{
    public function profile()
    {
        return view('frontend.company-profile', [
            'aboutSection' => AboutSection::first(),
        ]);
    }

    public function mission()
    {
        return view('frontend.mission-vision-values', [
            'aboutSection' => AboutSection::first(),
        ]);
    }

    public function md()
    {
        $messageSection = Section::where('section_name', '=', 'message-from-md')->first();

        return view('frontend.message-from-md', compact('messageSection'));
    }

    public function leadership()
    {
        $teams = Team::with('image')->where('role_id', '!=', 2)->get();

        return view('frontend.leadership-team', compact('teams'));
    }

    public function board()
    {
        $teams = Team::with('image')->where('role_id', '!=', 2)->get();

        return view('frontend.board-of-directors', compact('teams'));
    }

    public function awards()
    {
        $awards = Award::latest()->get();

        return view('frontend.awards-certifications', compact('awards'));
    }
}
