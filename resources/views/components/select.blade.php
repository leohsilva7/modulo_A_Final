@props(['name', 'label', 'value' => '', 'class' => ''])
<div class="{{ $class }}">
    <select class="form-select mb-0" name="{{ $name }}" id="{{ $label }}-id">
        <option value="{{ $value }}" {{ $value !== '' ? '' : 'selected' }}>{{ $label }}</option>
        @foreach($collection as $option)
            <option
                value="{{ $option->id }}" {{ $value === $option->id ? 'selected' : '' }}>{{ $option->name }}</option>
        @endforeach
    </select>
</div>
