<?php
// ============================================================
// app/Http/Controllers/PageController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\Project;

class PageController extends Controller
{
    public function home()
    {
        // ✅ Pull published projects from DB, grouped by category
        $all = Project::where('status', 'published')->latest()->get();

        // Group into categories, each with up to 8 items (padded by repeating)
        $TARGET_PER_CATEGORY = 8;
        $categories = [];

        foreach ($all->groupBy('category') as $catName => $items) {
            $original = $items->values()->toArray();
            $padded   = $original;

            // Pad up to target by repeating
            while (count($padded) < $TARGET_PER_CATEGORY) {
                foreach ($original as $item) {
                    $padded[] = $item;
                    if (count($padded) >= $TARGET_PER_CATEGORY) break;
                }
            }

            $categories[$catName] = array_slice($padded, 0, $TARGET_PER_CATEGORY);
        }

        $heroImage = asset('images/hero.jpg');

        return view('landing', compact('categories', 'heroImage'));
    }

    public function portfolio()
    {
        // ✅ Pass published projects + category list to portfolio view
        $all  = Project::where('status', 'published')->latest()->get();
        $cats = ['All', ...$all->pluck('category')->unique()->values()->toArray()];

        return view('pages.portfolio', compact('all', 'cats'));
    }

    public function services()
    {
        return view('pages.services');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
