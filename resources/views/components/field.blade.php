@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
@php $id = $attributes->get('id', 'f-'.$name); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="label">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @error($name) aria-invalid="true" aria-describedby="{{ $id }}-err" @enderror {{ $attributes->except(['class', 'id'])->merge(['class' => 'input', 'rows' => 5]) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @error($name) aria-invalid="true" aria-describedby="{{ $id }}-err" @enderror {{ $attributes->except(['class', 'id'])->merge(['class' => 'input']) }}>
    @endif
    @if ($hint)<p class="hint">{{ $hint }}</p>@endif
    @error($name)<p id="{{ $id }}-err" class="error">{{ $message }}</p>@enderror
</div>
