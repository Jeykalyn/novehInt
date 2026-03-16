@extends('admin.layout')
@section('page-title','Portfolio')
@section('content')

{{-- Filter tabs --}}
<div style="display:flex;gap:6px;margin-bottom:14px">
    @foreach(['all'=>'All','published'=>'Published','draft'=>'Draft'] as $f => $label)
    @php $count = $f==='all' ? $projects->total() : \App\Models\Project::where('status',$f)->count(); @endphp
    <a href="{{ route('admin.portfolio',['filter'=>$f]) }}"
       style="background:{{ request('filter','all')===$f?'var(--base-deep)':'none' }};border:1px solid var(--border);border-radius:14px;padding:4px 10px;font-size:10px;font-weight:600;color:{{ request('filter','all')===$f?'var(--accent2)':'var(--muted)' }};text-decoration:none;">
        {{ $label }} ({{ $count }})
    </a>
    @endforeach
</div>

{{-- Project grid --}}
<div class="p-grid" style="grid-template-columns:repeat(3,1fr);">
    @foreach($projects as $i => $p)
    @php
        $imgs  = $p->getImages();
        $thumb = !empty($imgs) ? $imgs[0] : null;
        $bgStyle = $thumb
            ? "background-image:url('{$thumb}');background-size:cover;background-position:center;"
            : "background:linear-gradient(135deg," . (['#EDD9CE,#E2C8BA','#F2E2D8,#EDD9CE','#E8D5C8,#F0E4DC'][$i%3]) . ");";
    @endphp
    <div class="p-item">
        <div class="p-thumb" style="{{ $bgStyle }}">
            @if(!$thumb)
            <span class="p-thumb-lbl">{{ $p->title }}</span>
            @endif
            <div class="p-acts">
                <a href="{{ route('admin.portfolio.edit', $p) }}" class="p-act edit">✎</a>
                <form action="{{ route('admin.portfolio.destroy', $p) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this project?')">
                    @csrf @method('DELETE')
                    <button class="p-act del">✕</button>
                </form>
            </div>
            <div class="p-stat {{ $p->status === 'published' ? 'pub' : 'dft' }}">{{ ucfirst($p->status) }}</div>
        </div>
        <div class="p-info">
            <div class="p-name">{{ $p->title }}</div>
            <div class="p-meta">{{ $p->location }} · {{ $p->category }} · {{ $p->year }}</div>
        </div>
    </div>
    @endforeach

    {{-- Add project card --}}
    <a href="{{ route('admin.portfolio.create') }}" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;background:none;border:1.5px dashed var(--border);border-radius:10px;min-height:160px;text-decoration:none;color:var(--muted);font-size:11px;font-weight:600;letter-spacing:.04em;opacity:.7;transition:opacity .15s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=.7">
        <span style="font-size:22px;line-height:1;">+</span>
        ADD PROJECT
    </a>
</div>

{{ $projects->links() }}

@endsection