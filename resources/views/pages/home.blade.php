@extends('layouts.app')

@section('title', 'Nové Interiors — Elegant Spaces That Tell Your Story')

@push('styles')
<style>
    /* HERO */
    .hero{position:relative;min-height:72vh;display:flex;align-items:center;overflow:hidden;}
    .hero-bg{position:absolute;inset:0;background-size:cover;background-position:center;transform:scale(1.02);}
    .hero-overlay{position:absolute;inset:0;background:linear-gradient(180deg,rgba(28,20,20,.45) 0%,rgba(28,20,20,.25) 55%,rgba(28,20,20,.35) 100%);}
    .hero-content{position:relative;width:100%;padding:52px 0;color:rgba(255,255,255,.92);text-align:center;}
    .hero-title{margin:0;font-family:"EB Garamond",serif;font-size:clamp(38px,4.4vw,72px);line-height:1.05;font-weight:600;letter-spacing:-.02em;text-shadow:0 18px 50px rgba(0,0,0,.35);}
    .hero-sub{margin:14px auto 0;max-width:70ch;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.80);font-size:13px;text-shadow:0 18px 50px rgba(0,0,0,.35);}
    .hero-cta{margin-top:22px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;}
    .btn-ghost{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.35);color:rgba(255,255,255,.92);box-shadow:none;}
    .btn-ghost:hover{background:rgba(255,255,255,.20);}

    /* SECTIONS */
    .section{padding:18px 0 36px;}
    .row{margin-top:26px;}
    .row-head{display:flex;align-items:baseline;justify-content:space-between;gap:12px;margin-bottom:10px;}
    .row-title{margin:0;display:flex;gap:10px;align-items:baseline;flex-wrap:wrap;}
    .row-title .cat{font-family:"EB Garamond",serif;font-size:28px;font-weight:600;}
    .row-title .desc{font-size:13px;font-weight:700;color:var(--muted);letter-spacing:.02em;}

    /* CAROUSEL */
    .carousel{position:relative;border-radius:22px;}
    .rail{display:flex;gap:14px;overflow-x:auto;padding:10px 6px 14px;scroll-behavior:smooth;scroll-snap-type:x mandatory;scrollbar-width:none;-ms-overflow-style:none;}
    .rail::-webkit-scrollbar{display:none;}
    .fade-left,.fade-right{position:absolute;top:0;bottom:0;width:76px;pointer-events:none;border-radius:22px;opacity:0;transition:opacity .18s;}
    .fade-left{left:0;background:linear-gradient(90deg,rgba(255,247,246,.95),rgba(255,247,246,0));}
    .fade-right{right:0;background:linear-gradient(270deg,rgba(255,247,246,.95),rgba(255,247,246,0));}
    .carousel.has-left .fade-left{opacity:1;}
    .carousel.has-right .fade-right{opacity:1;}
    .arrow{position:absolute;top:50%;transform:translateY(-50%);width:42px;height:42px;border-radius:999px;border:1px solid var(--line2);background:rgba(255,255,255,.55);box-shadow:0 12px 24px rgba(35,18,18,.08);display:grid;place-items:center;cursor:pointer;opacity:.70;transition:opacity .12s,background .12s,transform .12s;z-index:5;}
    .arrow:hover{opacity:.95;background:rgba(255,255,255,.72);}
    .arrow:active{transform:translateY(-50%) scale(.98);}
    .arrow.left{left:10px;}.arrow.right{right:10px;}

    /* CARDS */
    .card{flex:0 0 330px;scroll-snap-align:start;border-radius:var(--radius);overflow:hidden;background:rgba(255,255,255,.82);border:1px solid var(--line2);box-shadow:var(--shadow2);cursor:pointer;transition:transform .14s,box-shadow .14s;position:relative;}
    .card:hover{transform:translateY(-3px);box-shadow:0 16px 40px rgba(35,18,18,.10);}
    .thumb{height:200px;background-size:cover;background-position:center;position:relative;}
    .thumb::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0) 40%,rgba(0,0,0,.22) 100%);pointer-events:none;}
    .label-pill{position:absolute;top:12px;left:12px;padding:8px 10px;border-radius:999px;background:rgba(255,255,255,.78);border:1px solid var(--line2);font-size:11px;letter-spacing:.14em;text-transform:uppercase;font-weight:800;color:rgba(28,20,20,.72);z-index:2;}
    .save-btn{position:absolute;top:12px;right:12px;z-index:2;border:1px solid var(--line2);background:rgba(255,255,255,.78);border-radius:999px;padding:8px 10px;font-size:12px;font-weight:800;cursor:pointer;opacity:.90;transition:opacity .12s,transform .12s,background .12s;display:flex;align-items:center;gap:8px;}
    .save-btn:hover{opacity:1;background:rgba(255,255,255,.88);}
    .save-btn.saved{background:linear-gradient(135deg,rgba(240,201,199,.80),rgba(231,183,182,.80));border-color:rgba(231,183,182,.35);}
    .card-body{padding:14px 14px 16px;display:flex;flex-direction:column;gap:8px;}
    .card-title{margin:0;font-family:"EB Garamond",serif;font-size:22px;font-weight:600;letter-spacing:-.01em;}
    .card-desc{margin:0;font-size:13px;line-height:1.7;color:var(--muted);min-height:44px;}
    .meta{display:flex;gap:8px;flex-wrap:wrap;margin-top:2px;}
    .pill{padding:8px 10px;border-radius:999px;border:1px solid var(--line2);background:rgba(255,255,255,.65);color:var(--muted);font-size:12px;font-weight:700;}
    .pill strong{color:rgba(28,20,20,.84);font-weight:900;}

    /* MODAL */
    .overlay{position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(28,20,20,.42);backdrop-filter:blur(10px);z-index:100;padding:18px;}
    .outer-arrow{position:fixed;top:50%;transform:translateY(-50%);width:52px;height:52px;border-radius:999px;border:1px solid rgba(255,255,255,.35);background:rgba(255,255,255,.20);display:grid;place-items:center;cursor:pointer;opacity:.72;transition:opacity .12s,transform .12s;z-index:120;}
    .outer-arrow:hover{opacity:.95;}
    .outer-arrow.left{left:22px;}.outer-arrow.right{right:22px;}
    .modal{width:min(980px,100%);border-radius:24px;overflow:hidden;background:rgba(255,255,255,.94);border:1px solid var(--line2);box-shadow:var(--shadow);position:relative;}
    .modal-top{padding:14px 16px;border-bottom:1px solid var(--line2);background:rgba(255,255,255,.82);display:flex;align-items:flex-start;justify-content:space-between;gap:12px;}
    .modal-title{margin:0;font-family:"EB Garamond",serif;font-size:26px;font-weight:600;letter-spacing:-.01em;}
    .modal-sub{margin:0;color:var(--muted);font-weight:700;font-size:13px;}
    .modal-close{width:40px;height:40px;border-radius:999px;border:1px solid var(--line2);background:rgba(255,255,255,.82);cursor:pointer;opacity:.85;font-size:16px;}
    .modal-body{padding:14px 14px 16px;}
    .photo{position:relative;height:min(62vh,540px);border-radius:20px;overflow:hidden;border:1px solid var(--line2);background:#fff;}
    .photo img{width:100%;height:100%;object-fit:cover;display:block;}
    .inner-arrow{position:absolute;top:50%;transform:translateY(-50%);width:46px;height:46px;border-radius:999px;border:1px solid rgba(255,255,255,.40);background:rgba(255,255,255,.22);display:grid;place-items:center;cursor:pointer;opacity:.72;transition:opacity .12s;z-index:3;}
    .inner-arrow:hover{opacity:.98;}
    .inner-arrow.left{left:14px;}.inner-arrow.right{right:14px;}
    .photo-caption{position:absolute;left:14px;right:14px;bottom:12px;z-index:3;display:flex;justify-content:space-between;color:rgba(255,255,255,.92);font-weight:800;font-size:12.5px;text-shadow:0 10px 30px rgba(0,0,0,.35);}
    .modal-bottom{margin-top:12px;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center;}
    .modal-tags{display:flex;gap:8px;flex-wrap:wrap;}
    .idx{color:var(--muted);font-weight:900;letter-spacing:.02em;}

    /* CTA BAND */
    .cta-band{background:linear-gradient(135deg,rgba(231,183,182,.15),rgba(240,201,199,.10));border-top:1px solid var(--line2);border-bottom:1px solid var(--line2);padding:64px 18px;text-align:center;}
    .cta-band h2{font-family:"EB Garamond",serif;font-size:42px;font-weight:400;color:var(--text);margin-bottom:10px;}
    .cta-band p{font-size:14px;color:var(--muted);margin-bottom:24px;}
</style>
@endpush

@section('content')

@php
    $heroImage = asset('images/hero.jpg');
    $categories = [
        "Residential" => [
            ["title"=>"Blush Courtyard House","slug"=>"blush-courtyard","desc"=>"Soft nude palette, warm light, and minimal lines—designed for calm daily living.","role"=>"Architecture","location"=>"New Jersey","year"=>"2026","gallery"=>["01.jpg","02.jpg","03.jpg","04.jpg"]],
            ["title"=>"Stone + Oak Living","slug"=>"stone-oak","desc"=>"Organic stone textures with oak warmth—quietly elegant and timeless.","role"=>"Interior","location"=>"Pennsylvania","year"=>"2025","gallery"=>["01.jpg","02.jpg","03.jpg","04.jpg"]],
            ["title"=>"Warm Minimal Bedroom","slug"=>"warm-bedroom","desc"=>"Balanced contrast, soft materials, and a gentle nude accent line.","role"=>"Interior","location"=>"Maryland","year"=>"2025","gallery"=>["01.jpg","02.jpg","03.jpg"]],
            ["title"=>"Brooklyn Loft","slug"=>"brooklyn-loft","desc"=>"Open plan loft with warm wood tones and architectural simplicity.","role"=>"Interior","location"=>"New York","year"=>"2024","gallery"=>["01.jpg","02.jpg","03.jpg"]],
        ],
        "Commercial" => [
            ["title"=>"Boutique Café Mood","slug"=>"boutique-cafe","desc"=>"Nude & cream composition, soft lighting, and refined signage moments.","role"=>"Interior","location"=>"New Jersey","year"=>"2026","gallery"=>["01.jpg","02.jpg","03.jpg","04.jpg"]],
            ["title"=>"Studio Reception","slug"=>"studio-reception","desc"=>"Minimal reception wall with warm highlights and subtle texture rhythm.","role"=>"Interior","location"=>"Pennsylvania","year"=>"2025","gallery"=>["01.jpg","02.jpg","03.jpg"]],
        ],
        "Details & Materials" => [
            ["title"=>"Microcement Calm","slug"=>"microcement","desc"=>"Smooth surfaces and gentle shadows—architectural quietness in one finish.","role"=>"Material Study","location"=>"—","year"=>"2025","gallery"=>["01.jpg","02.jpg","03.jpg"]],
            ["title"=>"Walnut Joinery","slug"=>"walnut-joinery","desc"=>"Precision lines and warm grain—details that make minimal spaces feel rich.","role"=>"Detailing","location"=>"—","year"=>"2025","gallery"=>["01.jpg","02.jpg","03.jpg","04.jpg"]],
        ],
    ];
    $TARGET = 6;
    foreach($categories as $cat => $items){
        $orig = $items;
        while(count($items) < $TARGET){ foreach($orig as $it){ $items[]=$it; if(count($items)>=$TARGET) break; } }
        $categories[$cat] = array_slice($items,0,$TARGET);
    }
@endphp

{{-- HERO --}}
<section class="hero">
    <div class="hero-bg" style="background-image:url('{{ $heroImage }}');"></div>
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Elegant Spaces That Tell Your Story</h1>
            <p class="hero-sub">Thoughtful Design &nbsp;|&nbsp; Quiet Luxury &nbsp;|&nbsp; Spatial Alchemy</p>
            <div class="hero-cta">
                <a href="{{ route('contact') }}" class="btn btn-primary">Book a Consultation</a>
                <a href="{{ route('portfolio') }}" class="btn btn-ghost">View Portfolio</a>
            </div>
        </div>
    </div>
</section>

{{-- PROJECT ROWS --}}
<main class="section">
    <div class="container" id="rowsRoot">
        @foreach($categories as $catName => $items)
        <div class="row" data-row="{{ $catName }}">
            <div class="row-head">
                <h2 class="row-title">
                    <span class="cat">{{ $catName }}</span>
                    <span class="desc">selected works</span>
                </h2>
                <a href="{{ route('portfolio') }}" class="btn" style="font-size:12px;padding:7px 14px;">View all</a>
            </div>
            <div class="carousel" data-carousel>
                <div class="fade-left"></div>
                <div class="fade-right"></div>
                <button class="arrow left" data-left aria-label="Scroll left">
                    <svg viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <button class="arrow right" data-right aria-label="Scroll right">
                    <svg viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="rail" data-rail>
                    @foreach($items as $idx => $it)
                    @php
                        $id = $catName.'::'.$idx;
                        $galleryPaths = array_map(fn($f) => asset("images/projects/{$it['slug']}/{$f}"), $it['gallery']);
                        $thumb = !empty($images) && is_array($images) ? $images[0] : asset('images/placeholder.jpg');
                        $search = strtolower($it['title'].' '.$it['desc'].' '.$it['role'].' '.$it['location'].' '.$it['year'].' '.$catName);
                    @endphp
                    <article class="card"
                        data-id="{{ $id }}"
                        data-cat="{{ $catName }}"
                        data-title="{{ $it['title'] }}"
                        data-desc="{{ $it['desc'] }}"
                        data-role="{{ $it['role'] }}"
                        data-location="{{ $it['location'] }}"
                        data-year="{{ $it['year'] }}"
                        data-search="{{ $search }}"
                        data-gallery='@json($galleryPaths)'>
                        <div class="thumb" style="background-image:url('{{ $thumb }}')">
                            <div class="label-pill">{{ strtoupper($it['role']) }}</div>
                            <button class="save-btn" data-save>
                                <span class="heart">♡</span>
                                <span class="txt">Save</span>
                            </button>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">{{ $it['title'] }}</h3>
                            <p class="card-desc">{{ $it['desc'] }}</p>
                            <div class="meta">
                                <span class="pill"><strong>{{ $it['location'] }}</strong></span>
                                <span class="pill">{{ $it['year'] }}</span>
                                <span class="pill">{{ $catName }}</span>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
</main>

{{-- CTA BAND --}}
<section class="cta-band">
    <h2>Ready to elevate your everyday?</h2>
    <p>Let's discuss how we can bring your vision to life with elegance and intention.</p>
    <a href="{{ route('contact') }}" class="btn btn-primary" style="font-size:14px;padding:13px 32px;">Start Your Project →</a>
</section>

{{-- MODAL --}}
<div class="overlay" id="overlay" role="dialog" aria-modal="true">
    <button class="outer-arrow left" id="projPrev"><svg viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M15 18l-6-6 6-6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
    <button class="outer-arrow right" id="projNext"><svg viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M9 6l6 6-6 6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
    <div class="modal">
        <div class="modal-top">
            <div>
                <h3 class="modal-title" id="mTitle">Project</h3>
                <p class="modal-sub" id="mSub">Category • Location • Year</p>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <button class="btn" id="mSave">Save</button>
                <button class="modal-close" id="mClose">✕</button>
            </div>
        </div>
        <div class="modal-body">
            <div class="photo" id="photoStage">
                <img id="mImg" src="" alt="Project photo"/>
                <button class="inner-arrow left" id="gPrev"><svg viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M15 18l-6-6 6-6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                <button class="inner-arrow right" id="gNext"><svg viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M9 6l6 6-6 6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                <div class="photo-caption"><div id="mCapLeft">—</div><div id="mCapRight">—</div></div>
            </div>
            <div class="modal-bottom">
                <div class="modal-tags">
                    <span class="pill" id="mRole">Role</span>
                    <span class="pill" id="mLoc">Location</span>
                    <span class="pill" id="mYear">Year</span>
                </div>
                <div class="idx" id="mIdx">1 / 1</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const SAVED_KEY='nove_saved_v1';
    const getSaved=()=>{try{return JSON.parse(localStorage.getItem(SAVED_KEY)||'[]');}catch(e){return[];}};
    const setSaved=(arr)=>localStorage.setItem(SAVED_KEY,JSON.stringify(arr));
    const isSaved=(id)=>getSaved().includes(id);
    const toast=document.getElementById('toast');
    const showToast=(html)=>{toast.innerHTML=html;toast.style.display='block';clearTimeout(showToast._t);showToast._t=setTimeout(()=>toast.style.display='none',2200);};
    const updateCount=()=>{const el=document.getElementById('savedCount');if(el)el.textContent=`(${getSaved().length})`;};

    // Carousels
    document.querySelectorAll('[data-carousel]').forEach(c=>{
        const rail=c.querySelector('[data-rail]');
        const leftBtn=c.querySelector('[data-left]');
        const rightBtn=c.querySelector('[data-right]');
        const upd=()=>{const ms=rail.scrollWidth-rail.clientWidth;c.classList.toggle('has-left',rail.scrollLeft>4);c.classList.toggle('has-right',rail.scrollLeft<ms-4);};
        leftBtn.addEventListener('click',()=>rail.scrollBy({left:-Math.min(rail.clientWidth*.82,560),behavior:'smooth'}));
        rightBtn.addEventListener('click',()=>rail.scrollBy({left:Math.min(rail.clientWidth*.82,560),behavior:'smooth'}));
        rail.addEventListener('scroll',upd,{passive:true});
        window.addEventListener('resize',upd);
        requestAnimationFrame(upd);
    });

    // Save buttons
    const allCards=()=>Array.from(document.querySelectorAll('.card'));
    const refreshSaveUI=()=>{
        allCards().forEach(card=>{
            const id=card.dataset.id;
            const btn=card.querySelector('[data-save]');
            if(!btn)return;
            btn.classList.toggle('saved',isSaved(id));
            btn.querySelector('.heart').textContent=isSaved(id)?'♥':'♡';
            btn.querySelector('.txt').textContent=isSaved(id)?'Saved':'Save';
        });
    };

    document.addEventListener('click',e=>{
        const sb=e.target.closest('[data-save]');
        if(!sb)return;
        e.stopPropagation();
        const card=sb.closest('.card');if(!card)return;
        const id=card.dataset.id;
        const saved=getSaved();
        if(saved.includes(id)){setSaved(saved.filter(x=>x!==id));showToast('Removed from saved.');}
        else{saved.push(id);setSaved(saved);showToast('Project saved! View in <b>Saved</b>.');}
        updateCount();refreshSaveUI();refreshModalSave();
    },true);

    // Modal
    const overlay=document.getElementById('overlay');
    let visibleCards=[],curProj=0,curGallery=[],curSlide=0;
    const getVisible=()=>allCards().filter(c=>c.style.display!=='none');
    const refreshModalSave=()=>{
        if(overlay.style.display!=='flex')return;
        const card=visibleCards[curProj];if(!card)return;
        const id=card.dataset.id;
        const btn=document.getElementById('mSave');
        btn.textContent=isSaved(id)?'Saved ✓':'Save';
        btn.classList.toggle('btn-primary',isSaved(id));
    };
    const renderSlide=()=>{
        const total=curGallery.length||1;
        const src=curGallery[curSlide]||'';
        if(src)document.getElementById('mImg').src=src;
        document.getElementById('mIdx').textContent=`${curSlide+1} / ${total}`;
        const card=visibleCards[curProj];
        document.getElementById('mCapLeft').textContent=card?.dataset.title||'Project';
        document.getElementById('mCapRight').textContent=`Gallery • ${curSlide+1}`;
    };
    const renderProj=()=>{
        const card=visibleCards[curProj];if(!card)return;
        document.getElementById('mTitle').textContent=card.dataset.title;
        document.getElementById('mSub').textContent=`${card.dataset.cat} • ${card.dataset.location} • ${card.dataset.year}`;
        document.getElementById('mRole').textContent=card.dataset.role;
        document.getElementById('mLoc').textContent=card.dataset.location;
        document.getElementById('mYear').textContent=card.dataset.year;
        try{curGallery=JSON.parse(card.dataset.gallery||'[]');}catch(e){curGallery=[];}
        curSlide=0;renderSlide();refreshModalSave();
    };
    const openModal=card=>{visibleCards=getVisible();curProj=Math.max(0,visibleCards.indexOf(card));overlay.style.display='flex';document.body.style.overflow='hidden';renderProj();};
    const closeModal=()=>{overlay.style.display='none';document.body.style.overflow='';};

    document.getElementById('rowsRoot').addEventListener('click',e=>{
        const card=e.target.closest('.card');
        if(!card||e.target.closest('[data-save]'))return;
        openModal(card);
    });
    document.getElementById('mClose').addEventListener('click',closeModal);
    overlay.addEventListener('click',e=>{if(e.target===overlay)closeModal();});
    document.getElementById('projPrev').addEventListener('click',e=>{e.stopPropagation();curProj=(curProj-1+visibleCards.length)%visibleCards.length;renderProj();});
    document.getElementById('projNext').addEventListener('click',e=>{e.stopPropagation();curProj=(curProj+1)%visibleCards.length;renderProj();});
    document.getElementById('gPrev').addEventListener('click',e=>{e.stopPropagation();curSlide=(curSlide-1+curGallery.length)%curGallery.length;renderSlide();});
    document.getElementById('gNext').addEventListener('click',e=>{e.stopPropagation();curSlide=(curSlide+1)%curGallery.length;renderSlide();});
    document.getElementById('mSave').addEventListener('click',e=>{
        e.stopPropagation();
        const card=visibleCards[curProj];if(!card)return;
        const id=card.dataset.id;const saved=getSaved();
        if(saved.includes(id)){setSaved(saved.filter(x=>x!==id));showToast('Removed from saved.');}
        else{saved.push(id);setSaved(saved);showToast('Project saved!');}
        updateCount();refreshSaveUI();refreshModalSave();
    });
    window.addEventListener('keydown',e=>{
        if(overlay.style.display!=='flex')return;
        if(e.key==='Escape')closeModal();
        if(e.key==='ArrowLeft'){curProj=(curProj-1+visibleCards.length)%visibleCards.length;renderProj();}
        if(e.key==='ArrowRight'){curProj=(curProj+1)%visibleCards.length;renderProj();}
    });

    // Search
    document.getElementById('globalSearch')?.addEventListener('input',e=>{
        const q=e.target.value.trim().toLowerCase();
        allCards().forEach(c=>{c.style.display=(!q||c.dataset.search.includes(q))?'':'none';});
    });

    refreshSaveUI();updateCount();
})();
</script>
@endpush
