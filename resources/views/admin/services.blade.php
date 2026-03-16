@extends('admin.layout')
@section('page-title','Services')
@section('content')

@push('admin-styles')
<style>
.sv-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.svc{background:var(--base-white);border:1px solid var(--border);border-radius:10px;padding:20px;position:relative;transition:box-shadow .2s;}
.svc.feat{border:1.5px solid var(--accent1);background:var(--base);}
.svt{font-size:9px;letter-spacing:.12em;text-transform:uppercase;color:var(--accent1);margin-bottom:4px;font-weight:600;}
.svn{font-family:"EB Garamond",serif;font-size:20px;font-weight:600;color:var(--dark);margin-bottom:6px;}
.svd{font-size:12px;color:var(--muted);line-height:1.5;margin-bottom:14px;}
.sva{display:flex;gap:6px;}
.svb{flex:1;padding:7px;border-radius:14px;font-family:inherit;font-size:10px;font-weight:600;cursor:pointer;text-align:center;transition:all .2s;}
.svb.e{background:none;border:1px solid var(--accent1);color:var(--accent2);text-decoration:none;display:block;}
.svb.e:hover{background:var(--base-deep);}
.svb.t{background:var(--base-deep);border:1px solid var(--border);color:var(--muted);}
.svb.t.on{background:var(--accent1);color:white;border-color:var(--accent1);}
</style>
@endpush

<div class="sv-grid">
    @foreach([
        ['id'=>1,'eyebrow'=>'Tier 1','name'=>'Concept Design',
         'tagline'=>'Best for single room planning or early renovation ideas',
         'includes'=>['Design consultation (virtual or in-person)','Space planning + layout strategy','Material and finish direction','Mood board + concept visuals','Design summary document'],
         'featured'=>false],
        ['id'=>2,'eyebrow'=>'Tier 2','name'=>'Design Development',
         'tagline'=>'Holistic planning for multiple rooms or partial renovations',
         'includes'=>['Everything in Concept Design','Detailed space planning','Lighting plan suggestions','Virtual staging for visualization','Basic architectural drawings'],
         'featured'=>true],
        ['id'=>3,'eyebrow'=>'Tier 3','name'=>'Design + Build Vision',
         'tagline'=>'Full planning for renovations or whole-home transformations',
         'includes'=>['Full design concept development','Architectural space planning','Custom built-ins / millwork guidance','Contractor-ready drawings','Virtual renderings'],
         'featured'=>false],
    ] as $tier)
    <div class="svc {{ $tier['featured'] ? 'feat' : '' }}">

        @if($tier['featured'])
        <div style="position:absolute;top:-10px;left:50%;transform:translateX(-50%);background:var(--accent2);color:white;font-size:9px;letter-spacing:.1em;text-transform:uppercase;padding:3px 14px;border-radius:999px;font-weight:600;white-space:nowrap;">
            Most Popular
        </div>
        @endif

        <div class="svt">{{ $tier['eyebrow'] }}</div>
        <div class="svn">{{ $tier['name'] }}</div>
        <div class="svd">{{ $tier['tagline'] }}</div>

        <div style="height:1px;background:var(--border);margin-bottom:12px"></div>

        <div style="font-size:9px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:8px;font-weight:600">Includes</div>
        <ul style="list-style:none;margin-bottom:16px">
            @foreach($tier['includes'] as $item)
            <li style="font-size:11px;color:var(--accent2);padding:3px 0;display:flex;align-items:flex-start;gap:6px;line-height:1.5">
                <span style="width:3px;height:3px;background:var(--accent1);border-radius:50%;margin-top:6px;flex-shrink:0;display:inline-block"></span>
                {{ $item }}
            </li>
            @endforeach
        </ul>

        <div class="sva">
            <a href="{{ route('admin.services.edit', $tier['id']) }}" class="svb e">Edit Details</a>
            <button class="svb t {{ $tier['featured'] ? 'on' : '' }}">
                {{ $tier['featured'] ? 'Featured ★' : 'Set Featured' }}
            </button>
        </div>
    </div>
    @endforeach
</div>
@endsection