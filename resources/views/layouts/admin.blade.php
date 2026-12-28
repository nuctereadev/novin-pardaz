<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'پنل مدیریت') | {{ setting('site_name', 'نوین‌پرداز') }}</title>
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
@auth
@php($unreadMessages = \App\Models\ContactMessage::where('is_read', false)->count())
<div class="shell">
  <aside class="side">
    <a class="brand" href="{{ route('admin.dashboard') }}">
      <span class="ic">{{ setting('site_logo_letter', 'ن') }}</span>
      <span><b>{{ setting('site_name', 'نوین‌پرداز') }}</b><small>NOVIN PARDAZ ADMIN</small></span>
    </a>
    <div class="lbl">ارتباط با مشتری</div>
    <nav>
      <a class="nav {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}"><span class="ic">▦</span> داشبورد</a>
      <a class="nav {{ request()->routeIs('admin.messages.*') ? 'on' : '' }}" href="{{ route('admin.messages.index') }}"><span class="ic">✉</span> درخواست‌ها @if ($unreadMessages > 0)<span class="cnt hot">{{ fa_number($unreadMessages) }}</span>@else<span class="cnt">۰</span>@endif</a>
    </nav>
    <div class="lbl">محتوای سایت</div>
    <nav>
      @foreach (config('admin.resources') as $key => $res)
        <a class="nav {{ request()->is('admin/content/'.$key.'*') ? 'on' : '' }}" href="{{ route('admin.resources.index', $key) }}"><span class="ic">•</span> {{ $res['label'] }} <span class="cnt">{{ fa_number($res['model']::count()) }}</span></a>
      @endforeach
      <a class="nav {{ request()->routeIs('admin.settings.*') ? 'on' : '' }}" href="{{ route('admin.settings.edit') }}"><span class="ic">⚙</span> تنظیمات سایت</a>
    </nav>
    <div class="spacer"></div>
    <div class="foot">
      <a href="{{ route('home') }}" target="_blank"><span>↗</span> دیدن سایت</a>
      <form method="POST" action="{{ route('admin.logout') }}" style="width:100%">@csrf
        <button type="submit">خروج از حساب</button>
      </form>
    </div>
  </aside>

  <div class="main">
    <div class="topbarA">
      <div>
        <div class="crumb">پنل مدیریت / @yield('title', 'داشبورد')</div>
        <h1>@yield('title', 'داشبورد')</h1>
      </div>
      <div class="spacer"></div>
      <span class="time">{{ fa_number((int) now()->format('Y')) }}/{{ fa_number((int) now()->format('m')) }}/{{ fa_number((int) now()->format('d')) }}</span>
    </div>
    <div class="content">
      @if (session('status'))
        <div class="status">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
      @endif
      @yield('content')
    </div>
  </div>
</div>
@else
<div class="login-wrap">
  <div style="width:min(400px,100%)">
    @if ($errors->any())
      <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
  </div>
</div>
@endauth
</body>
</html>
