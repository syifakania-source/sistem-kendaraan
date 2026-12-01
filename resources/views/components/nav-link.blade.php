@props(['href', 'icon' => 'bi-circle', 'active' => false])

<a href="{{ $href }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
          {{ $active ? 'bg-white text-brand-dark shadow-sm' : 'text-white/90 hover:bg-white/20' }}">
    <i class="bi {{ $icon }} text-lg"></i>
    <span>{{ $slot }}</span>
</a>