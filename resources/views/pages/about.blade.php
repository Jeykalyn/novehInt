@extends('layouts.app')
@section('title','About — Nové Interiors')
@push('styles')
<style>
.about-hero{padding:64px 0 48px;border-bottom:1px solid var(--line2);}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:start;padding:56px 0;}
@media(max-width:768px){.about-grid{grid-template-columns:1fr;}}
.about-img{border-radius:var(--radius);overflow:hidden;aspect-ratio:4/5;background:linear-gradient(150deg,#f0c9c7,#e7b7b6);display:flex;align-items:center;justify-content:center;font-family:"EB Garamond",serif;font-style:italic;font-size:20px;color:rgba(28,20,20,.5);}
.eyebrow{font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:var(--nude);margin-bottom:10px;font-weight:700;}
.about-title{font-family:"EB Garamond",serif;font-size:clamp(32px,3.5vw,48px);font-weight:600;line-height:1.15;letter-spacing:-.02em;margin-bottom:20px;}
.about-title em{font-style:italic;color:var(--nude);}
.about-body{font-size:14px;color:var(--muted);line-height:1.85;margin-bottom:16px;}
.phil-list{margin-top:28px;}
.phil-item{padding:14px 0;border-bottom:1px solid var(--line2);display:flex;gap:16px;align-items:flex-start;}
.phil-dot{width:8px;height:8px;background:var(--nude);border-radius:50%;margin-top:6px;flex-shrink:0;}
.phil-name{font-weight:700;color:var(--text);font-size:14px;margin-bottom:2px;}
.phil-desc{font-size:13px;color:var(--muted);}
.quote-block{font-family:"EB Garamond",serif;font-size:clamp(20px,2.5vw,28px);font-style:italic;font-weight:400;color:rgba(28,20,20,.7);text-align:center;padding:48px;border-top:1px solid var(--line2);border-bottom:1px solid var(--line2);margin:32px 0;line-height:1.6;}
</style>
@endpush
@section('content')
<div class="container">
    <div class="about-grid">
        <div>
            <div class="eyebrow">About the Studio</div>
            <h1 class="about-title">Design as a process<br>of <em>renewal</em></h1>
            <p class="about-body">At Nové Interiors, we believe that thoughtfully designed spaces have the power to transform the way we live. Through intentional interiors and architectural awareness, the studio creates environments that feel refined, balanced, and deeply personal.</p>
            <p class="about-body">Founded by <strong>Annette Deutsch</strong>, Nové Interiors was built from a belief that design should not only be seen — but felt. Each project is approached as an opportunity to bring clarity, purpose, and quiet luxury into the spaces people inhabit every day.</p>
            <p class="about-body">The name <em>Nové</em>, meaning "new," reflects the philosophy at the heart of the studio: design as a process of renewal.</p>
            <div class="phil-list">
                @foreach([
                    ['Intentional simplicity','Clean lines and purposeful layouts that allow a space to breathe'],
                    ['Architectural awareness','Working with the structure of a home to enhance how it functions'],
                    ['Material harmony','Combining finishes and textures that feel timeless and balanced'],
                    ['Human-centered design','Creating spaces around how people truly live'],
                ] as $p)
                <div class="phil-item">
                    <div class="phil-dot"></div>
                    <div>
                        <div class="phil-name">{{ $p[0] }}</div>
                        <div class="phil-desc">{{ $p[1] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div>
            <div class="about-img">Annette Deutsch</div>
            <div style="margin-top:32px;padding:24px;background:rgba(255,255,255,.82);border:1px solid var(--line2);border-radius:var(--radius);">
                <h3 style="font-family:'EB Garamond',serif;font-size:22px;font-weight:600;margin-bottom:12px;">What We Do</h3>
                <p style="font-size:13px;color:var(--muted);line-height:1.8;margin-bottom:10px;">At Nové Interiors, our work focuses on helping clients see the full potential of their spaces before transformation begins.</p>
                <p style="font-size:13px;color:var(--muted);line-height:1.8;">Rather than simply decorating a space, our goal is to create interiors that feel considered from the inside out — where form, function, and atmosphere exist in quiet balance.</p>
            </div>
        </div>
    </div>
    <div class="quote-block">"This is more than design. It's the art of reclaiming space — within and around us."</div>
</div>
@endsection
