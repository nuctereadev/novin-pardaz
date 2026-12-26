@extends('layouts.admin')

@section('title', 'پیام‌ها')

@section('content')
  <div class="actions" style="justify-content:space-between;align-items:center">
    <h1 style="margin:0">درخواست‌های مشاوره</h1>
    <div class="actions" style="margin:0">
      <a class="btn btn-sm {{ request()->boolean('unread') ? 'btn-primary' : '' }}" href="{{ route('admin.messages.index', ['unread' => 1]) }}">فقط خوانده‌نشده‌ها</a>
      <a class="btn btn-sm" href="{{ route('admin.messages.index') }}">همه</a>
    </div>
  </div>

  <table style="margin-top:16px">
    <thead><tr><th>نام</th><th>شماره</th><th>خدمت</th><th>بودجه</th><th>تاریخ</th><th></th></tr></thead>
    <tbody>
      @forelse ($messages as $message)
        <tr>
          <td><span class="tag">{{ $message->name }} @unless ($message->is_read)<span class="pill new">جدید</span>@endunless</span></td>
          <td dir="ltr">{{ $message->phone }}</td>
          <td>{{ $message->service }}</td>
          <td class="muted">{{ $message->budget }}</td>
          <td class="muted">{{ $message->created_at->format('Y-m-d H:i') }}</td>
          <td><a class="btn btn-sm" href="{{ route('admin.messages.show', $message) }}">دیدن</a></td>
        </tr>
      @empty
        <tr><td colspan="6" class="muted">پیامی پیدا نشد.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="pager">{{ $messages->links() }}</div>
@endsection
