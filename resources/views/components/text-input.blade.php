@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#C9B8A8] focus:border-[#B77B4B] focus:ring-[#B77B4B] rounded-lg shadow-sm']) }}>