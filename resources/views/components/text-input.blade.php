@props(['disabled' => false, 'invalid' => false])

<input @disabled($disabled) {{ $attributes->class(['form-control', 'is-invalid' => $invalid]) }}>
