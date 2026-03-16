@extends('admin.layout')
@section('page-title','Inquiry Detail')
@section('content')
<div style="max-width:600px">
    <div style="background:var(--base-white);border:1px solid var(--border);border-radius:10px;padding:24px">
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:20px">
            <div>
                <div style="font-family:'EB Garamond',serif;font-size:22px;font-weight:600;color:var(--dark)">{{ $inquiry->name }}</div>
                <div style="font-size:12px;color:var(--muted)">{{ $inquiry->email }} · {{ $inquiry->created_at->format('M d, Y') }}</div>
            </div>
            <span class="badge {{ $inquiry->status==='new'?'new':'read' }}">{{ ucfirst($inquiry->status) }}</span>
        </div>
        @if($inquiry->saved_projects)
        <div style="margin-bottom:16px">
            <div style="font-size:9px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);font-weight:600;margin-bottom:6px">Saved Projects</div>
            <div style="display:flex;gap:5px;flex-wrap:wrap">
                @foreach($inquiry->saved_projects as $s)
                <span style="background:var(--base-deep);color:var(--accent2);border-radius:10px;padding:4px 10px;font-size:11px;font-weight:600">{{ $s }}</span>
                @endforeach
            </div>
        </div>
        @endif
        <div style="margin-bottom:20px">
            <div style="font-size:9px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);font-weight:600;margin-bottom:6px">Message</div>
            <div style="font-size:14px;color:var(--dark);line-height:1.7">{{ $inquiry->message }}</div>
        </div>
        <div style="display:flex;gap:8px">
            <a href="mailto:{{ $inquiry->email }}" class="btn-primary" style="padding:9px 20px;font-size:11px;text-decoration:none;border-radius:999px">Reply via Email</a>
            <a href="{{ route('admin.inquiries') }}" style="padding:9px 16px;border:1px solid var(--border);border-radius:999px;font-size:11px;color:var(--muted);text-decoration:none">← Back</a>
        </div>
    </div>
</div>
@endsection