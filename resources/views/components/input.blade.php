@props(['name', 'label', 'value' => '', 'required' => true, 'type' => 'text'])
<div class="mb-4">
    <label for="{{ $label }}-id" class="form-label">{{ $label }}</label>
    <input type="{{ $type }}" class="form-control" name="{{ $name }}" id="{{ $label }}-id"
           {{ $required ? 'required' : '' }} multiple step="0.01"
           value="{{ old($name, $value) }}">
    @error($name)
    <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
