@extends('layouts.admin')

@section('title', 'داشبورد')

@section('content')
  <h1>داشبورد</h1>
  <div class="grid cols-2" style="margin-bottom:20px">
    <div class="stat"><b>{{ \App\Support\Persian::digits($unread) }}</b><span class="muted">پیام خوانده‌نشده</span></div>
    <div class="stat"><b>{{ \App\Support\Persian::digits($total) }}</b><span class="muted">کل درخواست‌ها</span></div>
  </div>

  <h2>آخرین درخواست‌ها</h2>
  <table>
    <thead><tr><th>نام</th><th>شماره</th><th>خدمت</th><th>تاریخ</th><th></th></tr></thead>
    <tbody>
      @forelse ($messages as $message)
        <tr>
          <td><span class="tag">{{ $message->name }} @unless ($message->is_read)<span class="pill new">جدید</span>@endunless</span></td>
          <td dir="ltr">{{ $message->phone }}</td>
          <td>{{ $message->service }}</td>
          <td class="muted">{{ $message->created_at->format('Y-m-d H:i') }}</td>
          <td><a class="btn btn-sm" href="{{ route('admin.messages.show', $message) }}">دیدن</a></td>
        </tr>
      @empty
        <tr><td colspan="5" class="muted">هنوز پیامی ثبت نشده است.</td></tr>
      @endforelse
    </tbody>
  </table>

  <h2 style="margin-top:24px">مدیریت محتوا</h2>
  <div class="grid cols-2">
    @foreach (config('admin.resources') as $key => $res)
      <a class="card" href="{{ route('admin.resources.index', $key) }}">
        <b>{{ $res['label'] }}</b>
        <div class="muted">{{ $res['model']::count() }} مورد</div>
      </a>
    @endforeach
  </div>
@endsection
