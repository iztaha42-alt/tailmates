@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
@php $id = $attributes->get('id', 'f-'.$name); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @error($name) aria-invalid="true" aria-describedby="{{ $id }}-err" @enderror {{ $attributes->except(['class', 'id'])->class(['form-control', 'is-invalid' => $errors->has($name)])->merge(['rows' => 5]) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @error($name) aria-invalid="true" aria-describedby="{{ $id }}-err" @enderror {{ $attributes->except(['class', 'id'])->class(['form-control', 'is-invalid' => $errors->has($name)]) }}>
    @endif
    @if ($hint)<div class="form-text">{{ $hint }}</div>@endif
    @error($name)<div id="{{ $id }}-err" class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
