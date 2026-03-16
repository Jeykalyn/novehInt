@extends('admin.layout')
@section('page-title','Bookings')
@section('content')
<div style="background:var(--base-white);border:1px solid var(--border);border-radius:10px;padding:32px;text-align:center">
    <div style="font-size:32px;margin-bottom:12px;opacity:.3">◷</div>
    <div style="font-family:'EB Garamond',serif;font-size:22px;font-weight:600;color:var(--dark);margin-bottom:8px">Custom Booking System</div>
    <div style="font-size:13px;color:var(--muted);margin-bottom:20px;max-width:400px;margin-left:auto;margin-right:auto;line-height:1.7">
        Upgrade to a fully custom booking dashboard — manage consultations, send reminders, and track client history.
    </div>
    <div style="font-family:'EB Garamond',serif;font-size:28px;color:var(--accent2);margin-bottom:16px">$1,200</div>
    <a href="mailto:hello@noveinteriors.com?subject=Booking System Add-on" class="btn-primary" style="padding:10px 24px;font-size:12px;text-decoration:none;border-radius:999px">Get This Feature</a>
</div>
@endsection