<x-nav-link :href="route('pga.dashboard')" icon="bi-grid" :active="request()->routeIs('pga.dashboard')">Dashboard</x-nav-link>
<x-nav-link :href="route('pga.persetujuan')" icon="bi-check2-square" :active="request()->routeIs('pga.persetujuan')">Persetujuan</x-nav-link>
<x-nav-link :href="route('pga.monitoring')" icon="bi-broadcast" :active="request()->routeIs('pga.monitoring')">Pantauan Real-time</x-nav-link>
<x-nav-link :href="route('pga.kendaraan')" icon="bi-car-front" :active="request()->routeIs('pga.kendaraan')">Kendaraan</x-nav-link>
<x-nav-link :href="route('pga.driver')" icon="bi-person-badge" :active="request()->routeIs('pga.driver')">Driver</x-nav-link>
<x-nav-link :href="route('pga.laporan')" icon="bi-file-earmark-bar-graph" :active="request()->routeIs('pga.laporan')">Laporan</x-nav-link>