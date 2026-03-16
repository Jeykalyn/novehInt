<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminHomepageController extends Controller
{
    public function index()
    {
        return view('admin.homepage');
    }

    public function update(Request $request)
    {
        $request->validate([
            'title'    => 'required|string',
            'subtitle' => 'required|string',
            'cta'      => 'required|string',
            'location' => 'required|string',
        ]);

        return redirect()->route('admin.homepage')
            ->with('success', 'Homepage updated.');
    }

    public function uploadHero(Request $request)
    {
        $request->validate(['image' => 'required|image|max:10240']);
        $request->file('image')->storeAs('images', 'hero.jpg', 'public');
        return redirect()->route('admin.homepage')
            ->with('success', 'Hero image updated.');
    }
}
