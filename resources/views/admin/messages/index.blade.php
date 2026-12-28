@extends('layouts.admin')

@section('title', 'پیام‌ها')

@section('content')
  <div class="head">
    <h2 class="page">درخواست‌های مشاوره <span class="muted" style="font-weight:500">({{ fa_number($messages->total()) }} پیام)</span></h2>
    <div class="actions">
      <a class="btn btn-sm {{ request()->boolean('unread') ? '' : 'btn-primary' }}" href="{{ route('admin.messages.index') }}">همه</a>
      <a class="btn btn-sm {{ request()->boolean('unread') ? 'btn-primary' : '' }}" href="{{ route('admin.messages.index', ['unread' => 1]) }}">فقط خوانده‌نشده‌ها</a>
    </div>
  </div>

  <div class="tbl-wrap">
    <table>
      <thead><tr><th>نام</th><th>شماره</th><th>خدمت</th><th>بودجه</th><th>وضعیت</th><th>تاریخ</th><th></th></tr></thead>
      <tbody>
        @forelse ($messages as $message)
          <tr>
            <td><b>{{ $message->name }}</b></td>
            <td dir="ltr"><a href="tel:{{ $message->phone }}" style="color:var(--brand)">{{ $message->phone }}</a></td>
            <td>{{ $message->service ?: '—' }}</td>
            <td class="muted">{{ $message->budget ?: '—' }}</td>
            <td>
              @if ($message->is_read)
                <span class="pill done">خوانده‌شده</span>
              @else
                <span class="pill new">جدید</span>
              @endif
            </td>
            <td class="muted">{{ fa_number((int) $message->created_at->format('Y')) }}/{{ fa_number((int) $message->created_at->format('m')) }}/{{ fa_number((int) $message->created_at->format('d')) }}</td>
            <td><a class="btn btn-sm" href="{{ route('admin.messages.show', $message) }}">دیدن</a></td>
          </tr>
        @empty
          <tr><td colspan="7" class="muted">پیامی پیدا نشد.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $messages->links() }}</div>
@endsection
