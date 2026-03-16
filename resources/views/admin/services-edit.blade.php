@extends('admin.layout')
@section('page-title','Edit Service')
@section('content')

@php
$tiers = [
    1 => ['eyebrow'=>'Tier 1','name'=>'Concept Design','tagline'=>'Best for single room planning or early renovation ideas',
          'includes'=>['Design consultation (virtual or in-person)','Space planning + layout strategy','Material and finish direction','Mood board + concept visuals','Design summary document']],
    2 => ['eyebrow'=>'Tier 2','name'=>'Design Development','tagline'=>'Holistic planning for multiple rooms or partial renovations',
          'includes'=>['Everything in Concept Design','Detailed space planning','Lighting plan suggestions','Virtual staging for visualization','Basic architectural drawings']],
    3 => ['eyebrow'=>'Tier 3','name'=>'Design + Build Vision','tagline'=>'Full planning for renovations or whole-home transformations',
          'includes'=>['Full design concept development','Architectural space planning','Custom built-ins / millwork guidance','Contractor-ready drawings','Virtual renderings']],
];
$tier = $tiers[$id] ?? $tiers[1];
@endphp

<div style="max-width:600px">
    <form action="{{ route('admin.services.update', $id) }}" method="POST">
        @csrf @method('PUT')

        <div style="background:var(--base-white);border:1px solid var(--border);border-radius:10px;padding:24px;margin-bottom:16px">

            <div class="form-group">
                <label class="form-label">Tier Label</label>
                <input class="form-input" name="eyebrow" value="{{ $tier['eyebrow'] }}">
            </div>

            <div class="form-group">
                <label class="form-label">Service Name</label>
                <input class="form-input" name="name" value="{{ $tier['name'] }}">
            </div>

            <div class="form-group">
                <label class="form-label">Tagline</label>
                <input class="form-input" name="tagline" value="{{ $tier['tagline'] }}">
            </div>

            <div class="form-group">
                <label class="form-label">Includes (one per line)</label>
                <textarea class="form-textarea" name="includes" rows="6" style="resize:vertical">{{ implode("\n", $tier['includes']) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-select" name="featured">
                    <option value="0">Visible</option>
                    <option value="1" {{ $id == 2 ? 'selected' : '' }}>Featured (Most Popular)</option>
                </select>
            </div>
        </div>

        <div style="display:flex;gap:8px">
            <button type="submit" class="btn-primary" style="padding:10px 24px;font-size:12px">
                Save Changes
            </button>
            <a href="{{ route('admin.services') }}"
               style="padding:10px 16px;border:1px solid var(--border);border-radius:999px;font-size:11px;color:var(--muted);text-decoration:none">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection