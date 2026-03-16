<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AdminPortfolioController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $query  = Project::latest();
        if (in_array($filter, ['published', 'draft'])) {
            $query->where('status', $filter);
        }
        $projects = $query->paginate(12)->withQueryString();
        return view('admin.portfolio.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.portfolio.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'category'    => 'required|string|max:255',
            'year'        => 'required|integer',
            'description' => 'nullable|string',
            'status'      => 'in:published,draft',
            'images.*'    => 'nullable|image|max:10240',
        ]);

        $project = Project::create([
            'title'       => $request->title,
            'location'    => $request->location,
            'category'    => $request->category,
            'year'        => $request->year,
            'description' => $request->description,
            'status'      => $request->status ?? 'draft',
        ]);

        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $file) {
                if ($file->isValid()) {
                    $path    = $file->store("projects/{$project->id}", 'public');
                    $paths[] = Storage::url($path);
                }
            }
            DB::table('projects')
                ->where('id', $project->id)
                ->update(['images' => json_encode($paths)]);
        }

        return redirect()->route('admin.portfolio')
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        return view('admin.portfolio.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'category'    => 'required|string|max:255',
            'year'        => 'required|integer',
            'description' => 'nullable|string',
            'status'      => 'in:published,draft',
            'images.*'    => 'nullable|image|max:10240',
        ]);

        // Update scalar fields via raw DB
        DB::table('projects')->where('id', $project->id)->update([
            'title'       => $request->title,
            'location'    => $request->location,
            'category'    => $request->category,
            'year'        => $request->year,
            'description' => $request->description,
            'status'      => $request->status ?? $project->status,
            'updated_at'  => now(),
        ]);

        if ($request->hasFile('images')) {
            // Read raw value directly from DB
            $raw = DB::table('projects')->where('id', $project->id)->value('images');

            // Safely decode — if corrupted/null, start with empty array
            $decoded  = json_decode($raw, true);
            $existing = (is_array($decoded) && !empty($decoded)) ? $decoded : [];

            // If replace checked OR existing data was corrupted → start fresh
            if ($request->input('replace_images') || !is_array($decoded)) {
                Storage::deleteDirectory("projects/{$project->id}");
                $existing = [];
            }

            // Store each uploaded file
            $newPaths = [];
            foreach ($request->file('images') as $file) {
                if ($file->isValid()) {
                    $path       = $file->store("projects/{$project->id}", 'public');
                    $newPaths[] = Storage::url($path);
                }
            }

            // Merge and save
            $final = array_values(array_merge($existing, $newPaths));

            DB::table('projects')
                ->where('id', $project->id)
                ->update(['images' => json_encode($final)]);
        }

        return redirect()->route('admin.portfolio')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        Storage::deleteDirectory("projects/{$project->id}");
        $project->delete();
        return redirect()->route('admin.portfolio')
            ->with('success', 'Project deleted.');
    }
}
