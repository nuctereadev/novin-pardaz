@extends('layouts.admin')

@section('title', 'پیام '.$message->name)

@section('content')
  <div class="head">
    <h2 class="page">درخواست {{ $message->name }} @if ($message->is_read)<span class="pill done">خوانده‌شده</span>@else<span class="pill new">جدید</span>@endif</h2>
    <a class="btn" href="{{ route('admin.messages.index') }}">← بازگشت به فهرست پیام‌ها</a>
  </div>

  <div class="grid cols-2" style="margin-bottom:18px">
    <div class="card">
      <h2>اطلاعات تماس</h2>
      <p><b>نام:</b> {{ $message->name }}</p>
      <p><b>شماره تماس:</b> <a dir="ltr" href="tel:{{ $message->phone }}" style="color:var(--brand)">{{ $message->phone }}</a></p>
      <p><b>خدمت موردنظر:</b> {{ $message->service ?: '—' }}</p>
      <p><b>بودجه:</b> {{ $message->budget ?: '—' }}</p>
      <p class="muted">تاریخ: {{ fa_number((int) $message->created_at->format('Y')) }}/{{ fa_number((int) $message->created_at->format('m')) }}/{{ fa_number((int) $message->created_at->format('d')) }} — {{ fa_number((int) $message->created_at->format('H:i')) }} — IP: {{ $message->ip }}</p>
      <div class="actions" style="margin-top:10px">
        <a class="btn btn-primary" href="tel:{{ $message->phone }}">📞 تماس با مشتری</a>
      </div>
    </div>

    <div class="card">
      <h2>متن پیام</h2>
      <div class="msg-card">
        <div class="body">{{ $message->message }}</div>
      </div>
    </div>
  </div>

  <div class="actions">
    <form method="POST" action="{{ route('admin.messages.toggle', $message) }}">@csrf
      <button class="btn" type="submit">{{ $message->is_read ? 'علامت‌گذاری به‌عنوان خوانده‌نشده' : 'علامت‌گذاری به‌عنوان خوانده‌شده' }}</button>
    </form>
    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('این پیام حذف شود؟')">
      @csrf @method('DELETE')
      <button class="btn btn-danger" type="submit">حذف پیام</button>
    </form>
  </div>
@endsection
