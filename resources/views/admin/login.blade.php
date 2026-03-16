{{-- ===== ADMIN LOGIN ===== --}}
{{-- resources/views/admin/login.blade.php --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
    <title>Admin Login — Nové Interiors</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        :root{--dark:#2E1A14;--base:#F7EBE3;--base-light:#FBF4EF;--accent1:#C9A99A;--accent2:#A67C6E;--border:#E2C8BA;--muted:#9C7B72;}
        body{font-family:Inter,sans-serif;background:var(--base-light);min-height:100vh;display:flex;align-items:center;justify-content:center;}
        .card{background:white;border:1px solid var(--border);border-radius:16px;width:380px;overflow:hidden;}
        .card-top{background:var(--dark);padding:28px;text-align:center;}
        .logo{display:inline-flex;align-items:center;gap:8px;margin-bottom:6px;}
        .logo-name{font-size:15px;font-weight:600;color:var(--base);letter-spacing:.04em;}
        .logo-role{font-size:10px;color:rgba(247,235,227,.35);letter-spacing:.12em;text-transform:uppercase;}
        .card-body{padding:28px;}
        .greeting{font-family:"EB Garamond",serif;font-size:22px;font-weight:600;color:var(--dark);margin-bottom:20px;}
        .fl{margin-bottom:14px;}
        .fl label{display:block;font-size:9px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);font-weight:600;margin-bottom:4px;}
        .fl input{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:13px;color:var(--dark);outline:none;}
        .fl input:focus{border-color:var(--accent1);}
        .error{background:rgba(192,57,43,.1);border:1px solid rgba(192,57,43,.2);border-radius:6px;padding:8px 12px;font-size:12px;color:#c0392b;margin-bottom:14px;}
        .submit{width:100%;background:var(--dark);color:var(--base);border:none;border-radius:999px;padding:12px;font-family:inherit;font-size:12px;font-weight:700;cursor:pointer;letter-spacing:.04em;margin-top:6px;}
        .submit:hover{background:var(--accent2);}
        .back{display:block;text-align:center;margin-top:14px;font-size:11px;color:var(--muted);text-decoration:none;}
        .back:hover{color:var(--accent2);}
    </style>
</head>
<body>
<div class="card">
    <div class="card-top">
        <div class="logo">
            <svg width="18" height="18" viewBox="0 0 22 22" fill="none" stroke="rgba(247,235,227,.7)" stroke-width="1.5"><rect x="1" y="1" width="20" height="20"/><line x1="1" y1="1" x2="21" y2="21"/></svg>
            <span class="logo-name">Nové Interiors</span>
        </div>
        <div class="logo-role">Admin Access</div>
    </div>
    <div class="card-body">
        <div class="greeting">Welcome back, Annette</div>
        @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('admin.login') }}" method="POST">
            @csrf
            <div class="fl"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="hello@noveinteriors.com" required autofocus></div>
            <div class="fl"><label>Password</label><input type="password" name="password" placeholder="••••••••" required></div>
            <button type="submit" class="submit">Sign In</button>
        </form>
        <a href="/" class="back">← Back to website</a>
    </div>
</div>
</body>
</html>
