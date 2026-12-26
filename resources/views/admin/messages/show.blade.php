@extends('layouts.admin')

@section('title', 'پیام')

@section('content')
  <div class="actions" style="justify-content:space-between;align-items:center">
    <h1 style="margin:0">درخواست {{ $message->name }}</h1>
    <a class="btn btn-sm" href="{{ route('admin.messages.index') }}">بازگشت به فهرست</a>
  </div>

  <div class="card" style="margin-top:16px">
    <p><b>نام:</b> {{ $message->name }}</p>
    <p><b>شماره تماس:</b> <a dir="ltr" href="tel:{{ $message->phone }}">{{ $message->phone }}</a></p>
    <p><b>خدمت موردنظر:</b> {{ $message->service ?: '—' }}</p>
    <p><b>بودجه:</b> {{ $message->budget ?: '—' }}</p>
    <p class="muted">تاریخ: {{ $message->created_at->format('Y-m-d H:i') }} — IP: {{ $message->ip }}</p>
    <hr style="border:0;border-top:1px solid var(--line);margin:16px 0">
    <p style="white-space:pre-line">{{ $message->message }}</p>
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
