{{-- ===== DASHBOARD ===== --}}
{{-- resources/views/admin/dashboard.blade.php --}}
@extends('admin.layout')
@section('page-title','Dashboard')
@section('topbar-actions')
<a href="{{ route('admin.portfolio.create') }}" class="btn-primary">+ Add Project</a>
@endsection
@section('content')
<div class="stat-grid">
    <div class="stat"><div class="stat-lbl">Total Projects</div><div class="stat-val">{{ \App\Models\Project::count() }}</div><div class="stat-sub">Published + Draft</div></div>
    <div class="stat"><div class="stat-lbl">New Inquiries</div><div class="stat-val">{{ \App\Models\Inquiry::where('status','new')->count() }}</div><div class="stat-sub">Awaiting reply</div></div>
    <div class="stat"><div class="stat-lbl">Total Inquiries</div><div class="stat-val">{{ \App\Models\Inquiry::count() }}</div><div class="stat-sub">All time</div></div>
    <div class="stat"><div class="stat-lbl">Published</div><div class="stat-val">{{ \App\Models\Project::where('status','published')->count() }}</div><div class="stat-sub">Live on site</div></div>
</div>

<div class="sec-head"><div class="sec-title">Recent Inquiries</div><a href="{{ route('admin.inquiries') }}" class="sec-link">View all →</a></div>
<div class="table-box" style="margin-bottom:20px">
    <div class="table-head" style="grid-template-columns:1.2fr 1fr 1fr 70px"><div>Client</div><div>Saved Projects</div><div>Message</div><div>Status</div></div>
    @foreach(\App\Models\Inquiry::latest()->take(3)->get() as $inq)
    <a href="{{ route('admin.inquiries.show', $inq) }}" class="table-row" style="grid-template-columns:1.2fr 1fr 1fr 70px">
        <div><div style="font-size:12px;font-weight:600;color:var(--dark)">{{ $inq->name }}</div><div style="font-size:10px;color:var(--muted)">{{ $inq->email }}</div></div>
        <div style="display:flex;gap:3px;flex-wrap:wrap">@foreach(($inq->saved_projects??[]) as $s)<span style="background:var(--base-deep);color:var(--accent2);border-radius:7px;padding:2px 6px;font-size:9px;font-weight:600">{{ $s }}</span>@endforeach</div>
        <div style="font-size:11px;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ Str::limit($inq->message,60) }}</div>
        <div><span class="badge {{ $inq->status === 'new' ? 'new' : 'read' }}">{{ ucfirst($inq->status) }}</span></div>
    </a>
    @endforeach
</div>

<div class="sec-head"><div class="sec-title">Recent Projects</div><a href="{{ route('admin.portfolio') }}" class="sec-link">View all →</a></div>
<div class="p-grid">
    @foreach(\App\Models\Project::latest()->take(3)->get() as $i => $p)
    @php
        $pImgs = $p->getImages();
        $pThumb = !empty($pImgs) ? $pImgs[0] : null;
        $bgStyle = $pThumb
            ? "background-image:url('{$pThumb}');background-size:cover;background-position:center;"
            : "background:linear-gradient(135deg," . (['#EDD9CE,#E2C8BA','#F2E2D8,#EDD9CE','#E8D5C8,#F0E4DC'][$i%3]) . ");";
    @endphp
    <div class="p-item">
        <div class="p-thumb" style="{{ $bgStyle }}">
            <span class="p-thumb-lbl" style="{{ $pThumb ? 'text-shadow:0 2px 8px rgba(0,0,0,.5);' : '' }}">{{ $p->title }}</span>
            <div class="p-acts">
                <a href="{{ route('admin.portfolio.edit', $p) }}" class="p-act edit">✎</a>
                <form action="{{ route('admin.portfolio.destroy', $p) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this project?')">@csrf @method('DELETE')<button class="p-act del">✕</button></form>
            </div>
            <div class="p-stat {{ $p->status === 'published' ? 'pub' : 'dft' }}">{{ ucfirst($p->status) }}</div>
        </div>
        <div class="p-info"><div class="p-name">{{ $p->title }}</div><div class="p-meta">{{ $p->location }} · {{ $p->category }} · {{ $p->year }}</div></div>
    </div>
    @endforeach
</div>
@endsection