@props(['user' => null])
@php $user = $user ?? auth()->user(); @endphp

<span {{ $attributes->merge(['class' => 'grid shrink-0 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-[#FFC98B] to-[#E8833A] font-extrabold text-white']) }}>
    @if ($user->foto_url)
        <img src="{{ $user->foto_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
    @else
        {{ $user->inisial }}
    @endif
</span>