@extends('layouts.admin')

@section('title', $config['label'])

@section('content')
  <div class="actions" style="justify-content:space-between;align-items:center">
    <h1 style="margin:0">{{ $config['label'] }}</h1>
    <a class="btn btn-primary" href="{{ route('admin.resources.create', $resource) }}">افزودن {{ $config['singular'] }}</a>
  </div>

  <table style="margin-top:16px">
    <thead>
      <tr>
        <th>#</th>
        <th>{{ $config['title_field'] === 'name' ? 'نام' : ($config['title_field'] === 'question' ? 'پرسش' : 'عنوان') }}</th>
        <th>وضعیت</th>
        <th>ترتیب</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse ($items as $item)
        <tr>
          <td class="muted">{{ $item->id }}</td>
          <td>{{ $item->{$config['title_field']} }}</td>
          <td>
            @if ($item->is_active)
              <span class="pill">نمایش</span>
            @else
              <span class="pill new">پنهان</span>
            @endif
          </td>
          <td class="muted">{{ $item->sort_order }}</td>
          <td>
            <div class="actions" style="margin:0">
              <a class="btn btn-sm" href="{{ route('admin.resources.edit', [$resource, $item->id]) }}">ویرایش</a>
              <form method="POST" action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('حذف شود؟')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" type="submit">حذف</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="muted">موردی ثبت نشده است.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="pager">{{ $items->links() }}</div>
@endsection
