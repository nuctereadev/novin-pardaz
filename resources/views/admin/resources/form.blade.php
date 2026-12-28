@extends('layouts.admin')

@section('title', ($item ? 'ویرایش' : 'افزودن').' '.$config['singular'])

@section('content')
  <div class="head">
    <h2 class="page">{{ $item ? 'ویرایش' : 'افزودن' }} {{ $config['singular'] }}</h2>
    <a class="btn" href="{{ route('admin.resources.index', $resource) }}">← بازگشت به فهرست</a>
  </div>

  <form class="card" method="POST" enctype="multipart/form-data" style="max-width:980px"
        action="{{ $item ? route('admin.resources.update', [$resource, $item->id]) : route('admin.resources.store', $resource) }}">
    @csrf
    @if ($item)
      @method('PUT')
    @endif

    <div class="form-grid">
      @foreach ($config['fields'] as $key => $field)
        @php($value = old($key, $item?->{$key}))
        @php($full = in_array($field['type'], ['textarea', 'lines', 'image'], true))
        <div class="field {{ $full ? 'full' : '' }}">
          @if ($field['type'] === 'bool')
            <label class="check">
              <input type="hidden" name="{{ $key }}" value="0">
              <input type="checkbox" name="{{ $key }}" value="1" @checked($value)>
              {{ $field['label'] }}
            </label>
          @elseif ($field['type'] === 'textarea' || $field['type'] === 'lines')
            @php($textValue = $field['type'] === 'lines' ? old($key, implode("\n", $item?->{$key} ?? [])) : $value)
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <textarea id="f-{{ $key }}" name="{{ $key }}" rows="{{ $field['type'] === 'lines' ? 6 : 4 }}">{{ $textValue }}</textarea>
          @elseif ($field['type'] === 'select')
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <select id="f-{{ $key }}" name="{{ $key }}">
              <option value="">—</option>
              @foreach ($field['options'] as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
              @endforeach
            </select>
          @else
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <input id="f-{{ $key }}" type="{{ $field['type'] === 'number' ? 'number' : 'text' }}" name="{{ $key }}" value="{{ $value }}">
          @endif
        </div>
      @endforeach
    </div>

    <div class="actions" style="margin-top:8px">
      <button class="btn btn-primary" type="submit">ذخیره‌ی تغییرات</button>
      <a class="btn" href="{{ route('admin.resources.index', $resource) }}">انصراف</a>
    </div>
  </form>
@endsection
