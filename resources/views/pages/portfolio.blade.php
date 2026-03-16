@extends('layouts.app')
@section('title', 'Portfolio — Nové Interiors')

@push('styles')
<style>
    .page-hero{padding:52px 0 32px;text-align:center;border-bottom:1px solid var(--line2);}
    .page-hero h1{font-family:"EB Garamond",serif;font-size:clamp(32px,4vw,56px);font-weight:600;letter-spacing:-.02em;margin-bottom:10px;}
    .page-hero p{font-size:14px;color:var(--muted);max-width:60ch;margin:0 auto;}
    .filters{display:flex;gap:8px;flex-wrap:wrap;padding:20px 0;justify-content:center;}
    .filter-btn{padding:8px 16px;border-radius:999px;border:1px solid var(--line2);background:none;font-size:12px;font-weight:700;color:var(--muted);cursor:pointer;transition:all .15s;}
    .filter-btn:hover,.filter-btn.active{background:var(--text);color:white;border-color:var(--text);}
    .portfolio-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px;padding:12px 0 48px;}
    .p-card{border-radius:var(--radius);overflow:hidden;background:rgba(255,255,255,.82);border:1px solid var(--line2);box-shadow:var(--shadow2);cursor:pointer;transition:transform .14s,box-shadow .14s;position:relative;}
    .p-card:hover{transform:translateY(-3px);box-shadow:0 16px 40px rgba(35,18,18,.10);}
    .p-thumb{height:240px;background-size:cover;background-position:center;position:relative;}
    .p-thumb::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0) 40%,rgba(0,0,0,.22) 100%);}
    .p-label{position:absolute;top:12px;left:12px;padding:8px 10px;border-radius:999px;background:rgba(255,255,255,.78);border:1px solid var(--line2);font-size:11px;letter-spacing:.14em;text-transform:uppercase;font-weight:800;color:rgba(28,20,20,.72);z-index:2;}
    .p-save{position:absolute;top:12px;right:12px;z-index:2;border:1px solid var(--line2);background:rgba(255,255,255,.78);border-radius:999px;padding:8px 10px;font-size:12px;font-weight:800;cursor:pointer;display:flex;align-items:center;gap:6px;transition:all .12s;}
    .p-save:hover{background:rgba(255,255,255,.92);}
    .p-save.saved{background:linear-gradient(135deg,rgba(240,201,199,.80),rgba(231,183,182,.80));border-color:rgba(231,183,182,.35);}
    .p-info{padding:16px;}
    .p-title{font-family:"EB Garamond",serif;font-size:22px;font-weight:600;letter-spacing:-.01em;margin-bottom:6px;}
    .p-desc{font-size:13px;color:var(--muted);line-height:1.7;margin-bottom:10px;}
    .p-meta{display:flex;gap:7px;flex-wrap:wrap;}
    .p-pill{padding:6px 10px;border-radius:999px;border:1px solid var(--line2);background:rgba(255,255,255,.65);color:var(--muted);font-size:11px;font-weight:700;}
</style>
@endpush

@section('content')

<div class="page-hero">
    <div class="container">
        <h1>Portfolio</h1>
        <p>Save the projects that resonate with you — your selections help us understand your style before your consultation.</p>
    </div>
</div>

<div class="container">
    <div class="filters">
        @foreach($cats as $cat)
        <button class="filter-btn {{ $cat === 'All' ? 'active' : '' }}" data-filter="{{ $cat }}">
            {{ $cat }}
        </button>
        @endforeach
    </div>

    <div class="portfolio-grid" id="portfolioGrid">
        @forelse($all as $idx => $it)
        @php
    $id     = 'portfolio::'.$it->id;
    $images = $it->getImages();
    $thumb  = !empty($images) ? $images[0] : asset('images/placeholder.jpg');
    $search = strtolower(implode(' ', array_filter([
        $it->title,
        $it->description,
        $it->category,
        $it->location,
        (string) $it->year,
    ])));
@endphp
        <div class="p-card"
            data-id="{{ $id }}"
            data-cat="{{ $it->category }}"
            data-title="{{ $it->title }}"
            data-desc="{{ $it->description }}"
            data-role="{{ $it->category }}"
            data-location="{{ $it->location }}"
            data-year="{{ $it->year }}"
            data-search="{{ e($search) }}"
            data-gallery='@json($images)'>
            <div class="p-thumb" style="background-image:url('{{ $thumb }}');background-color:#EDD9CE;">
                <div class="p-label">{{ strtoupper($it->category) }}</div>
                <button class="p-save" data-save>
                    <span class="heart">♡</span>
                    <span class="txt">Save</span>
                </button>
            </div>
            <div class="p-info">
                <div class="p-title">{{ $it->title }}</div>
                <p class="p-desc">{{ $it->description }}</p>
                <div class="p-meta">
                    <span class="p-pill"><strong>{{ $it->location }}</strong></span>
                    <span class="p-pill">{{ $it->year }}</span>
                    <span class="p-pill">{{ $it->category }}</span>
                </div>
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1;text-align:center;padding:64px;color:var(--muted)">
            <div style="font-size:32px;margin-bottom:8px;opacity:.3">◫</div>
            <div>No projects found.</div>
        </div>
        @endforelse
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
    const showToast=(html)=>{const t=document.getElementById('toast');t.innerHTML=html;t.style.display='block';clearTimeout(showToast._t);showToast._t=setTimeout(()=>t.style.display='none',2200);};
    const updateCount=()=>{const el=document.getElementById('savedCount');if(el)el.textContent=`(${getSaved().length})`;};

    const refreshUI=()=>{
        document.querySelectorAll('.p-card').forEach(card=>{
            const id=card.dataset.id;
            const btn=card.querySelector('[data-save]');if(!btn)return;
            btn.classList.toggle('saved',isSaved(id));
            btn.querySelector('.heart').textContent=isSaved(id)?'♥':'♡';
            btn.querySelector('.txt').textContent=isSaved(id)?'Saved':'Save';
        });
    };

    document.addEventListener('click',e=>{
        const sb=e.target.closest('[data-save]');if(!sb)return;
        e.stopPropagation();
        const card=sb.closest('.p-card');if(!card)return;
        const id=card.dataset.id;const saved=getSaved();
        if(saved.includes(id)){setSaved(saved.filter(x=>x!==id));showToast('Removed from saved.');}
        else{saved.push(id);setSaved(saved);showToast('Project saved!');}
        updateCount();refreshUI();
    },true);

    document.querySelectorAll('[data-filter]').forEach(btn=>{
        btn.addEventListener('click',()=>{
            document.querySelectorAll('[data-filter]').forEach(b=>b.classList.remove('active'));
            btn.classList.add('active');
            const f=btn.dataset.filter;
            document.querySelectorAll('.p-card').forEach(card=>{
                card.style.display=(f==='All'||card.dataset.cat===f)?'':'none';
            });
        });
    });

    refreshUI();updateCount();
})();
</script>
@endpush