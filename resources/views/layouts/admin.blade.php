<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'پنل مدیریت') | {{ setting('site_name') }}</title>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800&display=swap" rel="stylesheet">
<style>
:root{--green:#0e5a52;--green-dark:#0a453f;--ink:#1d2a2c;--muted:#5c6b66;--line:#dfe6e1;--bg:#f6f8f7}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:Vazirmatn,Tahoma,sans-serif;font-size:15px;line-height:1.8}
a{color:inherit;text-decoration:none}
header.top{background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:10}
header.top .in{max-width:1180px;margin:0 auto;padding:12px 18px;display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.brand{font-weight:800;display:flex;align-items:center;gap:8px}
.brand span.mark{width:32px;height:32px;border-radius:7px;background:var(--green);color:#fff;display:grid;place-items:center}
nav.topnav{display:flex;gap:4px;flex-wrap:wrap;margin-inline-start:auto;align-items:center}
nav.topnav a{padding:7px 11px;border-radius:7px;font-weight:600;font-size:14px}
nav.topnav a:hover,nav.topnav a.on{background:#e7f0ec;color:var(--green)}
main{max-width:1180px;margin:0 auto;padding:22px 18px 60px}
h1{font-size:22px;margin:0 0 16px}
h2{font-size:17px;margin:0 0 10px}
.card{background:#fff;border:1px solid var(--line);border-radius:10px;padding:20px}
.grid{display:grid;gap:16px}
.cols-2{grid-template-columns:repeat(auto-fit,minmax(260px,1fr))}
table{width:100%;border-collapse:collapse;background:#fff;border:1px solid var(--line);border-radius:10px;overflow:hidden}
th,td{text-align:right;padding:11px 12px;border-bottom:1px solid var(--line);font-size:14px;vertical-align:top}
th{background:#f2f6f4;font-weight:700}
tr:last-child td{border-bottom:0}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:40px;padding:6px 16px;border-radius:8px;border:1px solid var(--line);background:#fff;font-weight:700;font-size:14px;cursor:pointer;font-family:inherit}
.btn:hover{border-color:var(--green)}
.btn-primary{background:var(--green);border-color:var(--green);color:#fff}
.btn-primary:hover{background:var(--green-dark)}
.btn-danger{color:#b3261e;border-color:#f0cdca}
.btn-sm{min-height:32px;padding:2px 10px;font-size:13px;border-radius:6px}
label{display:block;font-weight:700;font-size:13.5px;margin-bottom:6px}
input[type=text],input[type=email],input[type=password],input[type=number],textarea,select{width:100%;padding:9px 11px;border:1px solid #cfdad4;border-radius:8px;font:inherit;background:#fff}
textarea{min-height:96px;resize:vertical}
.field{margin-bottom:14px}
.actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}
.status{background:#e7f0ec;border:1px solid #bcd6cd;color:var(--green-dark);padding:9px 13px;border-radius:8px;margin-bottom:16px;font-weight:600}
.errors{background:#fdf0ef;border:1px solid #f0cdca;color:#a0231c;padding:10px 14px;border-radius:8px;margin-bottom:16px}
.errors ul{margin:0;padding-inline-start:18px}
.muted{color:var(--muted);font-size:13px}
.pill{display:inline-block;padding:2px 9px;border-radius:20px;font-size:12px;font-weight:700;background:#f2f6f4;color:var(--muted)}
.pill.new{background:#faf0ea;color:#bc4b26}
.tag{display:inline-flex;gap:6px;align-items:center}
.pager{display:flex;gap:8px;justify-content:center;margin-top:18px;font-size:14px}
.pager a,.pager span{padding:5px 10px;border:1px solid var(--line);border-radius:6px;background:#fff}
.login{max-width:380px;margin:8vh auto;background:#fff;border:1px solid var(--line);border-radius:12px;padding:26px}
.check{display:flex;align-items:center;gap:8px;font-weight:600}
.check input{width:auto}
.who{font-weight:800}
.stat{background:#fff;border:1px solid var(--line);border-radius:10px;padding:16px}
.stat b{font-size:26px;display:block}
</style>
</head>
<body>
@auth
<header class="top">
  <div class="in">
    <a class="brand" href="{{ route('admin.dashboard') }}"><span class="mark">{{ setting('site_logo_letter') }}</span> {{ setting('site_name') }} — پنل مدیریت</a>
    <nav class="topnav">
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">داشبورد</a>
      <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'on' : '' }}">پیام‌ها</a>
      @foreach (config('admin.resources') as $key => $res)
        <a href="{{ route('admin.resources.index', $key) }}" class="{{ request()->is('admin/content/'.$key.'*') ? 'on' : '' }}">{{ $res['label'] }}</a>
      @endforeach
      <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'on' : '' }}">تنظیمات</a>
      <a href="{{ route('home') }}" target="_blank">سایت</a>
      <form method="POST" action="{{ route('admin.logout') }}" style="display:inline">@csrf
        <button class="btn btn-sm" type="submit">خروج</button>
      </form>
    </nav>
  </div>
</header>
@endauth

<main>
  @if (session('status'))
    <div class="status">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
  @endif

  @yield('content')
</main>
</body>
</html>
