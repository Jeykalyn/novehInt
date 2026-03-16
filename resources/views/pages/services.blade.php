{{-- ========== SERVICES PAGE ========== --}}
{{-- resources/views/pages/services.blade.php --}}
@extends('layouts.app')
@section('title','Services — Nové Interiors')
@push('styles')
<style>
.page-hero{padding:52px 0 32px;text-align:center;border-bottom:1px solid var(--line2);}
.page-hero h1{font-family:"EB Garamond",serif;font-size:clamp(32px,4vw,56px);font-weight:600;letter-spacing:-.02em;margin-bottom:10px;}
.page-hero p{font-size:14px;color:var(--muted);max-width:60ch;margin:0 auto;}
.sv-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;padding:48px 0;}
.sv-card{background:rgba(255,255,255,.82);border:1px solid var(--line2);border-radius:var(--radius);padding:32px 28px;position:relative;transition:box-shadow .2s;}
.sv-card:hover{box-shadow:var(--shadow);}
.sv-card.feat{border:2px solid var(--nude);background:white;}
.sv-badge{position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,var(--nude2),var(--nude));color:rgba(28,20,20,.85);font-size:10px;letter-spacing:.1em;text-transform:uppercase;padding:4px 16px;border-radius:999px;font-weight:800;white-space:nowrap;}
.sv-tier{font-size:10px;letter-spacing:.14em;text-transform:uppercase;color:var(--nude);margin-bottom:6px;font-weight:700;}
.sv-name{font-family:"EB Garamond",serif;font-size:26px;font-weight:600;letter-spacing:-.01em;margin-bottom:8px;}
.sv-tag{font-size:13px;color:var(--muted);margin-bottom:20px;line-height:1.6;}
.sv-div{height:1px;background:var(--line2);margin-bottom:16px;}
.sv-inc{font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:10px;font-weight:700;}
.sv-ul{list-style:none;}
.sv-ul li{font-size:13px;color:var(--muted);padding:5px 0;display:flex;align-items:flex-start;gap:8px;line-height:1.5;}
.sv-ul li::before{content:'';width:4px;height:4px;background:var(--nude);border-radius:50%;margin-top:7px;flex-shrink:0;}
.sv-btn{width:100%;margin-top:22px;padding:12px;border-radius:999px;border:1px solid var(--nude);background:none;color:rgba(28,20,20,.75);font-family:inherit;font-size:13px;font-weight:700;cursor:pointer;transition:all .2s;}
.sv-btn:hover{background:linear-gradient(135deg,var(--nude2),var(--nude));border-color:transparent;color:rgba(28,20,20,.85);}
.sv-card.feat .sv-btn{background:linear-gradient(135deg,var(--nude2),var(--nude));border:0;color:rgba(28,20,20,.85);}
</style>
@endpush
@section('content')
<div class="page-hero">
    <div class="container">
        <h1>Design Services</h1>
        <p>Each tier is crafted to meet you where you are — from early ideas to full home transformation.</p>
    </div>
</div>
<div class="container">
    <div class="sv-grid">
        <div class="sv-card">
            <div class="sv-tier">Tier 1</div>
            <div class="sv-name">Concept Design</div>
            <div class="sv-tag">Best for single room planning or early renovation ideas</div>
            <div class="sv-div"></div>
            <div class="sv-inc">Includes</div>
            <ul class="sv-ul">
                <li>Design consultation (virtual or in-person)</li>
                <li>Space planning + layout strategy</li>
                <li>Material and finish direction</li>
                <li>Mood board + concept visuals</li>
                <li>Design summary document</li>
            </ul>
            <a href="{{ route('contact') }}" class="sv-btn" style="display:block;text-align:center;text-decoration:none;">Inquire →</a>
        </div>
        <div class="sv-card feat">
            <div class="sv-badge">Most Popular</div>
            <div class="sv-tier">Tier 2</div>
            <div class="sv-name">Design Development</div>
            <div class="sv-tag">Holistic planning for multiple rooms or partial renovations</div>
            <div class="sv-div"></div>
            <div class="sv-inc">Includes</div>
            <ul class="sv-ul">
                <li>Everything in Concept Design</li>
                <li>Detailed space planning</li>
                <li>Lighting plan suggestions</li>
                <li>Virtual staging for visualization</li>
                <li>Basic architectural drawings</li>
            </ul>
            <a href="{{ route('contact') }}" class="sv-btn" style="display:block;text-align:center;text-decoration:none;">Inquire →</a>
        </div>
        <div class="sv-card">
            <div class="sv-tier">Tier 3</div>
            <div class="sv-name">Design + Build Vision</div>
            <div class="sv-tag">Full planning for renovations or whole-home transformations</div>
            <div class="sv-div"></div>
            <div class="sv-inc">Includes</div>
            <ul class="sv-ul">
                <li>Full design concept development</li>
                <li>Architectural space planning</li>
                <li>Custom built-ins / millwork guidance</li>
                <li>Contractor-ready drawings</li>
                <li>Virtual renderings</li>
            </ul>
            <a href="{{ route('contact') }}" class="sv-btn" style="display:block;text-align:center;text-decoration:none;">Inquire →</a>
        </div>
    </div>
</div>
@endsection
