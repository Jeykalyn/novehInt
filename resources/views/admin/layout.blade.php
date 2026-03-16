<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — {{ $title ?? 'Nové Interiors' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=EB+Garamond:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --base:#F7EBE3;--base-deep:#EDD9CE;--base-deeper:#E2C8BA;
            --base-light:#FBF4EF;--base-white:#FDFAF8;
            --accent1:#C9A99A;--accent2:#A67C6E;--accent3:#7A4F42;
            --dark:#2E1A14;--warm-mid:#5C3328;--muted:#9C7B72;
            --border:#E2C8BA;
            --nude:#e7b7b6;--nude2:#f0c9c7;
            --line2:rgba(28,20,20,.06);
        }
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:Inter,system-ui,sans-serif;background:var(--base-light);color:var(--dark);font-size:13px;display:flex;min-height:100vh;}
        a{color:inherit;text-decoration:none;}
        button{font-family:inherit;cursor:pointer;}

        /* SIDEBAR */
        .sb{width:220px;background:var(--dark);flex-shrink:0;display:flex;flex-direction:column;min-height:100vh;}
        .sb-brand{padding:20px;border-bottom:1px solid rgba(247,235,227,.08);display:flex;align-items:center;gap:8px;}
        .sb-logo svg{opacity:.7;}
        .sb-name{font-size:14px;font-weight:600;color:var(--base);letter-spacing:.04em;}
        .sb-role{font-size:10px;color:rgba(247,235,227,.35);letter-spacing:.1em;text-transform:uppercase;margin-top:1px;}
        .sb-nav{flex:1;padding:12px 0;overflow-y:auto;}
        .sb-sec{font-size:9px;letter-spacing:.14em;text-transform:uppercase;color:rgba(247,235,227,.25);padding:10px 20px 4px;font-weight:600;}
        .sb-link{display:flex;align-items:center;gap:10px;padding:8px 20px;color:rgba(247,235,227,.55);font-size:12px;font-weight:500;border-left:2px solid transparent;transition:all .2s;}
        .sb-link:hover{color:var(--base);background:rgba(247,235,227,.05);}
        .sb-link.active{color:var(--base);background:rgba(247,235,227,.08);border-left-color:var(--accent1);}
        .sb-icon{font-size:13px;width:16px;text-align:center;}
        .addon-badge{margin-left:auto;background:rgba(201,169,154,.25);color:var(--accent1);font-size:9px;padding:1px 6px;border-radius:8px;}
        .sb-bottom{padding:14px 20px;border-top:1px solid rgba(247,235,227,.08);display:flex;align-items:center;gap:8px;}
        .sb-av{width:30px;height:30px;border-radius:50%;background:var(--accent2);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:white;flex-shrink:0;}
        .sb-uname{font-size:12px;color:rgba(247,235,227,.7);font-weight:500;}
        .sb-uemail{font-size:10px;color:rgba(247,235,227,.3);}

        /* MAIN */
        .main{flex:1;display:flex;flex-direction:column;}
        .topbar{background:var(--base);border-bottom:1px solid var(--border);padding:0 24px;height:52px;display:flex;align-items:center;justify-content:space-between;}
        .topbar-title{font-family:"EB Garamond",serif;font-size:20px;font-weight:600;color:var(--dark);}
        .topbar-right{display:flex;align-items:center;gap:8px;}
        .btn-sm{border:1px solid var(--border);background:none;color:var(--accent2);padding:5px 12px;border-radius:999px;font-size:11px;font-weight:600;cursor:pointer;transition:background .15s;}
        .btn-sm:hover{background:var(--base-deep);}
        .btn-primary{background:var(--accent2);color:white;border:none;padding:6px 14px;border-radius:999px;font-size:11px;font-weight:600;cursor:pointer;}
        .btn-primary:hover{background:var(--accent3);}
        .page-content{flex:1;padding:20px 24px;overflow-y:auto;}

        /* CARDS */
        .stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px;}
        .stat{background:var(--base-white);border:1px solid var(--border);border-radius:10px;padding:14px 16px;}
        .stat-lbl{font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:4px;font-weight:500;}
        .stat-val{font-family:"EB Garamond",serif;font-size:26px;font-weight:600;color:var(--dark);}
        .stat-sub{font-size:10px;color:var(--accent1);margin-top:2px;}
        .sec-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
        .sec-title{font-family:"EB Garamond",serif;font-size:18px;font-weight:600;color:var(--dark);}
        .sec-link{font-size:11px;color:var(--accent2);background:none;border:none;cursor:pointer;}

        /* TABLE */
        .table-box{background:var(--base-white);border:1px solid var(--border);border-radius:10px;overflow:hidden;margin-bottom:20px;}
        .table-head{display:grid;padding:9px 14px;background:var(--base-deep);font-size:9px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);font-weight:600;}
        .table-row{display:grid;padding:10px 14px;border-bottom:1px solid var(--border);align-items:center;cursor:pointer;transition:background .15s;}
        .table-row:hover{background:var(--base-light);}
        .table-row:last-child{border-bottom:none;}

        /* GRID */
        .p-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px;}
        .p-item{background:var(--base-white);border:1px solid var(--border);border-radius:10px;overflow:hidden;}
        .p-thumb{height:130px;display:flex;align-items:center;justify-content:center;position:relative;}
        .p-thumb-lbl{font-family:"EB Garamond",serif;font-size:12px;font-style:italic;color:var(--accent2);opacity:.6;}
        .p-acts{position:absolute;top:7px;right:7px;display:flex;gap:3px;}
        .p-act{width:24px;height:24px;border-radius:50%;border:none;cursor:pointer;font-size:10px;display:flex;align-items:center;justify-content:center;background:rgba(253,250,248,.92);}
        .p-act.edit{color:var(--accent2);}
        .p-act.del{color:#c0392b;}
        .p-stat{position:absolute;top:7px;left:7px;background:rgba(253,250,248,.92);border-radius:8px;padding:2px 7px;font-size:9px;font-weight:600;}
        .p-stat.pub{color:var(--accent2);}
        .p-stat.dft{color:var(--muted);}
        .p-info{padding:9px 12px;}
        .p-name{font-size:12px;font-weight:600;color:var(--dark);margin-bottom:1px;}
        .p-meta{font-size:10px;color:var(--muted);}

        /* BADGES */
        .badge{padding:2px 8px;border-radius:8px;font-size:9px;font-weight:600;}
        .badge.new{background:rgba(201,169,154,.2);color:var(--accent2);}
        .badge.read{background:rgba(226,200,186,.3);color:var(--muted);}
        .badge.conf{background:rgba(184,196,176,.3);color:#3B6D11;}
        .badge.pend{background:rgba(201,169,154,.2);color:var(--accent2);}

        /* FORMS */
        .form-group{margin-bottom:14px;}
        .form-label{display:block;font-size:9px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);font-weight:600;margin-bottom:4px;}
        .form-input,.form-select,.form-textarea{width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:6px;background:var(--base-light);font-family:inherit;font-size:12px;color:var(--dark);outline:none;}
        .form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--accent1);}
        .form-textarea{resize:vertical;}

        /* MODAL */
        .modal-bg{display:none;position:fixed;inset:0;background:rgba(46,26,20,.4);z-index:200;align-items:center;justify-content:center;}
        .modal-bg.open{display:flex;}
        .modal{background:var(--base-white);border:1px solid var(--border);border-radius:12px;width:460px;overflow:hidden;}
        .modal-head{padding:16px 18px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
        .modal-title{font-family:"EB Garamond",serif;font-size:19px;font-weight:600;color:var(--dark);}
        .modal-x{background:none;border:none;font-size:17px;cursor:pointer;color:var(--muted);}
        .modal-body{padding:18px;}
        .modal-foot{padding:12px 18px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:8px;}
        .upload-area{border:1.5px dashed var(--accent1);border-radius:8px;padding:20px;text-align:center;cursor:pointer;background:var(--base-light);}
        .upload-area:hover{background:var(--base-deep);}

        /* TOAST */
        .toast{position:fixed;right:16px;bottom:16px;z-index:300;background:var(--base-white);border:1px solid var(--border);border-radius:12px;padding:12px 16px;box-shadow:0 10px 30px rgba(46,26,20,.15);display:none;font-size:13px;color:var(--dark);}
    </style>
    @stack('admin-styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sb">
    <div class="sb-brand">
        <svg width="20" height="20" viewBox="0 0 22 22" fill="none" stroke="rgba(247,235,227,.7)" stroke-width="1.5">
            <rect x="1" y="1" width="20" height="20"/><line x1="1" y1="1" x2="21" y2="21"/>
        </svg>
        <div>
            <div class="sb-name">Nové Interiors</div>
            <div class="sb-role">Admin Panel</div>
        </div>
    </div>
    <nav class="sb-nav">
        <div class="sb-sec">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="sb-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="sb-icon">⊞</span> Dashboard</a>
        <a href="{{ route('admin.portfolio') }}" class="sb-link {{ request()->routeIs('admin.portfolio*') ? 'active' : '' }}"><span class="sb-icon">◫</span> Portfolio</a>
        <a href="{{ route('admin.inquiries') }}" class="sb-link {{ request()->routeIs('admin.inquiries*') ? 'active' : '' }}"><span class="sb-icon">✉</span> Inquiries
            @php $unread = \App\Models\Inquiry::where('status','new')->count(); @endphp
            @if($unread > 0)<span class="addon-badge">{{ $unread }}</span>@endif
        </a>
        <div class="sb-sec">Content</div>
        <a href="{{ route('admin.services') }}" class="sb-link {{ request()->routeIs('admin.services*') ? 'active' : '' }}"><span class="sb-icon">◈</span> Services</a>
        <a href="{{ route('admin.homepage') }}" class="sb-link {{ request()->routeIs('admin.homepage*') ? 'active' : '' }}"><span class="sb-icon">⌂</span> Homepage</a>
        <div class="sb-sec">Add-ons</div>
        <a href="{{ route('admin.bookings') }}" class="sb-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}"><span class="sb-icon">◷</span> Bookings <span class="addon-badge">$1,200</span></a>
        <a href="{{ route('admin.scheduler') }}" class="sb-link {{ request()->routeIs('admin.scheduler*') ? 'active' : '' }}"><span class="sb-icon">⊕</span> Scheduler <span class="addon-badge">$120</span></a>
        <div class="sb-sec">Account</div>
        <a href="{{ route('home') }}" target="_blank" class="sb-link"><span class="sb-icon">→</span> View Site</a>
        <a href="{{ route('admin.logout') }}" class="sb-link" onclick="event.preventDefault();document.getElementById('logout-form').submit()"><span class="sb-icon">⏻</span> Logout</a>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none;">@csrf</form>
    </nav>
    <div class="sb-bottom">
        <div class="sb-av">A</div>
        <div>
            <div class="sb-uname">Annette Deutsch</div>
            <div class="sb-uemail">hello@noveinteriors.com</div>
        </div>
    </div>
</aside>

{{-- MAIN --}}
<div class="main">
    <div class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-right">
            <a href="{{ route('home') }}" target="_blank" class="btn-sm">↗ View Site</a>
            @yield('topbar-actions')
        </div>
    </div>
    <div class="page-content">
        @if(session('success'))
        <div style="background:rgba(184,196,176,.2);border:1px solid rgba(99,153,34,.3);border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:12px;color:#3B6D11;">
            ✓ {{ session('success') }}
        </div>
        @endif
        @yield('content')
    </div>
</div>

<div class="toast" id="adminToast"></div>

<script>
function showToast(msg){ const t=document.getElementById('adminToast');t.textContent=msg;t.style.display='block';clearTimeout(showToast._t);showToast._t=setTimeout(()=>t.style.display='none',2500); }
function openModal(id){ document.getElementById(id)?.classList.add('open'); }
function closeModal(id){ document.getElementById(id)?.classList.remove('open'); }
document.querySelectorAll('.modal-bg').forEach(m=>{ m.addEventListener('click',e=>{ if(e.target===m) m.classList.remove('open'); }); });
</script>
@stack('admin-scripts')
</body>
</html>
