@extends('admin.layout')
@section('page-title','Inquiries')
@section('content')
<div style="display:flex;gap:6px;margin-bottom:14px">
    @foreach(['all'=>'All','new'=>'Unread','read'=>'Read'] as $f => $label)
    <a href="{{ route('admin.inquiries',['filter'=>$f]) }}"
       style="background:{{ request('filter','all')===$f?'var(--base-deep)':'none' }};border:1px solid var(--border);border-radius:14px;padding:4px 10px;font-size:10px;font-weight:600;color:{{ request('filter','all')===$f?'var(--accent2)':'var(--muted)' }};text-decoration:none;">
        {{ $label }}
    </a>
    @endforeach
</div>
<div class="table-box">
    <div class="table-head" style="grid-template-columns:1.2fr 1fr 1fr 70px">
        <div>Client</div><div>Saved Projects</div><div>Message</div><div>Status</div>
    </div>
    @forelse($inquiries as $inq)
    <a href="{{ route('admin.inquiries.show',$inq) }}" class="table-row" style="grid-template-columns:1.2fr 1fr 1fr 70px;text-decoration:none;color:inherit">
        <div>
            <div style="font-size:12px;font-weight:600;color:var(--dark)">{{ $inq->name }}</div>
            <div style="font-size:10px;color:var(--muted)">{{ $inq->email }} · {{ $inq->created_at->format('M d') }}</div>
        </div>
        <div style="display:flex;gap:3px;flex-wrap:wrap">
            @foreach(($inq->saved_projects??[]) as $s)
            <span style="background:var(--base-deep);color:var(--accent2);border-radius:7px;padding:2px 6px;font-size:9px;font-weight:600">{{ $s }}</span>
            @endforeach
        </div>
        <div style="font-size:11px;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ Str::limit($inq->message,60) }}</div>
        <div><span class="badge {{ $inq->status==='new'?'new':'read' }}">{{ ucfirst($inq->status) }}</span></div>
    </a>
    @empty
    <div style="padding:40px;text-align:center;color:var(--muted)">No inquiries yet.</div>
    @endforelse
</div>
{{ $inquiries->links() }}
@endsection