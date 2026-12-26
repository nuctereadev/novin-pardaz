@extends('layouts.admin')

@section('title', ($item ? 'ویرایش' : 'افزودن').' '.$config['singular'])

@section('content')
  <div class="actions" style="justify-content:space-between;align-items:center">
    <h1 style="margin:0">{{ $item ? 'ویرایش' : 'افزودن' }} {{ $config['singular'] }}</h1>
    <a class="btn btn-sm" href="{{ route('admin.resources.index', $resource) }}">بازگشت</a>
  </div>

  <form class="card" method="POST" style="margin-top:16px;max-width:820px"
        action="{{ $item ? route('admin.resources.update', [$resource, $item->id]) : route('admin.resources.store', $resource) }}">
    @csrf
    @if ($item)
      @method('PUT')
    @endif

    @foreach ($config['fields'] as $key => $field)
      @php
        $value = old($key, $item?->{$key});
        if ($field['type'] === 'lines') {
            $value = old($key, implode("\n", $item?->{$key} ?? []));
        }
      @endphp
      <div class="field">
        @if ($field['type'] === 'bool')
          <label class="check">
            <input type="hidden" name="{{ $key }}" value="0">
            <input type="checkbox" name="{{ $key }}" value="1" @checked($value)>
            {{ $field['label'] }}
          </label>
        @else
          <label for="f-{{ $key }}">{{ $field['label'] }}</label>
          @if ($field['type'] === 'textarea' || $field['type'] === 'lines')
            <textarea id="f-{{ $key }}" name="{{ $key }}" rows="{{ $field['type'] === 'lines' ? 6 : 4 }}">{{ $value }}</textarea>
          @elseif ($field['type'] === 'select')
            <select id="f-{{ $key }}" name="{{ $key }}">
              @foreach ($field['options'] as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected($value === $optionValue)>{{ $optionLabel }}</option>
              @endforeach
            </select>
          @else
            <input id="f-{{ $key }}" type="{{ $field['type'] === 'number' ? 'number' : 'text' }}" name="{{ $key }}" value="{{ $value }}">
          @endif
        @endif
      </div>
    @endforeach

    <div class="actions">
      <button class="btn btn-primary" type="submit">ذخیره</button>
      <a class="btn" href="{{ route('admin.resources.index', $resource) }}">انصراف</a>
    </div>
  </form>
@endsection
