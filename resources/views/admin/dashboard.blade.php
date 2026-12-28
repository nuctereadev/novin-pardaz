@extends('layouts.admin')

@section('title', 'داشبورد')

@section('content')
  <div class="grid cols-4" style="margin-bottom:18px">
    <div class="card stat orange"><span class="ic">✉</span><div><b>{{ fa_number($unread) }}</b><span>پیام خوانده‌نشده</span></div></div>
    <div class="card stat"><span class="ic">📥</span><div><b>{{ fa_number($total) }}</b><span>کل درخواست‌های مشاوره</span></div></div>
    <div class="card stat green"><span class="ic">🧰</span><div><b>{{ fa_number(\App\Models\Service::where('is_active', true)->count()) }}</b><span>خدمت فعال</span></div></div>
    <div class="card stat purple"><span class="ic">✦</span><div><b>{{ fa_number(\App\Models\Work::where('is_active', true)->count()) }}</b><span>نمونه‌کار منتشرشده</span></div></div>
  </div>

  <div class="grid cols-4" style="margin-bottom:18px">
    <a class="jump" href="{{ route('admin.messages.index', ['unread' => 1]) }}"><span class="ic">✉</span><span>پیام‌های خوانده‌نشده<small>{{ fa_number($unread) }} درخواست نیاز به پاسخ دارد</small></span></a>
    <a class="jump" href="{{ route('admin.resources.create', 'services') }}"><span class="ic">＋</span><span>افزودن خدمت جدید<small>ثبت خدمت با توضیح، قیمت و امکانات</small></span></a>
    <a class="jump" href="{{ route('admin.resources.create', 'works') }}"><span class="ic">＋</span><span>افزودن نمونه‌کار<small>ثبت پروژه با دسته و سال تحویل</small></span></a>
    <a class="jump" href="{{ route('admin.settings.edit') }}"><span class="ic">⚙</span><span>تنظیمات سایت<small>نام، تماس، هیرو و متن بخش‌ها</small></span></a>
  </div>

  <div class="card" style="margin-bottom:18px">
    <div class="head" style="margin-bottom:10px">
      <h2 style="margin:0">آخرین درخواست‌های مشاوره</h2>
      <a class="btn btn-sm" href="{{ route('admin.messages.index') }}">همه‌ی پیام‌ها</a>
    </div>
    <div class="tbl-wrap">
      <table>
        <thead><tr><th>نام</th><th>شماره تماس</th><th>خدمت</th><th>بودجه</th><th>تاریخ</th><th></th></tr></thead>
        <tbody>
          @forelse ($messages as $message)
            <tr>
              <td><b>{{ $message->name }}</b> @unless ($message->is_read)<span class="pill new">جدید</span>@endunless</td>
              <td dir="ltr"><a href="tel:{{ $message->phone }}" style="color:var(--brand)">{{ $message->phone }}</a></td>
              <td>{{ $message->service ?: '—' }}</td>
              <td class="muted">{{ $message->budget ?: '—' }}</td>
              <td class="muted">{{ fa_number((int) $message->created_at->format('Y')) }}/{{ fa_number((int) $message->created_at->format('m')) }}/{{ fa_number((int) $message->created_at->format('d')) }}</td>
              <td><a class="btn btn-sm" href="{{ route('admin.messages.show', $message) }}">دیدن</a></td>
            </tr>
          @empty
            <tr><td colspan="6" class="muted">هنوز پیامی ثبت نشده است.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <h2>مدیریت محتوا</h2>
    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(190px,1fr))">
      @foreach (config('admin.resources') as $key => $res)
        <a class="jump" href="{{ route('admin.resources.index', $key) }}">
          <span class="ic">▦</span>
          <span>{{ $res['label'] }}<small>{{ fa_number($res['model']::count()) }} مورد</small></span>
        </a>
      @endforeach
    </div>
  </div>
@endsection
