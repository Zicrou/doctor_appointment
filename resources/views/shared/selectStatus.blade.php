@php
    $class ??= null;
    $name ??= '';
    $value ??= '';
    $label ??= ucfirst($name);
@endphp

<div @class(["col-12 col-lg-6 select", $class])>
    <label for="{{ $name }}">{{ $label }}</label>
    <select class="form-select" name="{{ $name }}" id="{{ $name }}">
        <option selected value="">Choisir Statut</option>
        @foreach ($statuses as $k => $v)
        <option value="{{ $k }}" {{ $appointment->status == $k ? 'selected' : '' }}>
            {{ $v }}
        </option>
        @endforeach
    </select>

    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>