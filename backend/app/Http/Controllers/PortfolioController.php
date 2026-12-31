<?php

namespace App\Http\Controllers;

use App\Models\{Experience, Profile, Project, Skill, SocialLink};
use Illuminate\Support\Facades\Storage;

class PortfolioController
{
    public function __invoke()
    {
        $disk = Storage::disk('public');
        $profile = Profile::firstOrFail()->only(['first_name','last_name','role','country','phone','email','cv']);
        $profile['cv'] = $disk->url($profile['cv']);
        $card = fn ($item) => $item->only(['title','description']) + ['image' => $disk->url($item->image)];

        return response()->json([
            'profile' => $profile,
            'projects' => Project::published()->get()->map(fn ($item) => $card($item) + $item->only(['tags','url','demo'])),
            'experiences' => Experience::published()->get()->map($card),
            'skills' => Skill::published()->get()->map(fn ($item) => [$item->title, $disk->url($item->image), $item->level]),
            'socials' => SocialLink::published()->get()->map(fn ($item) => [$item->title, $item->url]),
        ])->header('Cache-Control', 'no-store');
    }
}
