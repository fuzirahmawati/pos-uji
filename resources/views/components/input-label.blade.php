@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-[#352820]']) }}>
    {{ $value ?? $slot }}
</label>
