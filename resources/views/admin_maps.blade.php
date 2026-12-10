@extends('layouts.app')

@section('title', 'Rotasi Map - MetaScout Admin')
@section('hide_footer', true)

@section('content')
<div class="space-y-6">

    <!-- 1. FLASH NOTIFICATIONS -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs font-bold shadow-sm">
            <div class="flex items-center gap-2">
                <span class="text-emerald-600 text-base">✓</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs font-bold shadow-sm">
            <div class="flex items-center gap-2">
                <span class="text-rose-600 text-base">⚠</span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-bold">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs font-bold shadow-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- 2. BREADCRUMBS -->
    <div class="flex items-center gap-2 text-xs font-bold text-gray-500 uppercase tracking-wider pt-1">
        <span>ADMIN</span>
        <span>/</span>
        <span class="text-[#700B1A] font-extrabold">ROTASI MAP (ACTIVE MAP POOL)</span>
    </div>

    <!-- 3. PAGE HEADING & SUMMARY -->
    @php
        $activeCount = $maps->where('is_active', true)->count();
        $inactiveCount = $maps->where('is_active', false)->count();
    @endphp
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight uppercase">
                ROTASI MAP TURNAMEN
            </h1>
            <p class="text-xs font-medium text-gray-500 mt-1">
                Atur map aktif pada patch terkini tanpa menghapus arsip {{ $totalHistoricalGames }} game historis MPL ID S18.
            </p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <span class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-black px-3 py-1.5 rounded-full">
                Aktif: {{ $activeCount }} Map
            </span>
            <span class="bg-[#FAF8F8] border border-[#F3E8E8] text-gray-600 text-xs font-bold px-3 py-1.5 rounded-full">
                Arsip: {{ $inactiveCount }} Map
            </span>
        </div>
    </div>

    <!-- 4. FORM RINGAN TAMBAH MAP BARU -->
    <div class="card-custom p-5">
        <h2 class="text-xs font-black uppercase tracking-wider text-[#18181B] mb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-[#700B1A]"></span>
            <span>Tambah Map Baru ke Rotasi</span>
        </h2>

        <form action="{{ route('admin.maps.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            @csrf
            <div class="sm:col-span-4">
                <label for="newMapName" class="block text-[10.5px] font-extrabold uppercase tracking-wider text-gray-500 mb-1">
                    Nama Map
                </label>
                <input type="text"
                       id="newMapName"
                       name="name"
                       required
                       placeholder="Contoh: Crimson Canyon"
                       class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl px-3 py-2 text-xs font-bold text-[#18181B] placeholder-gray-400 focus:outline-none focus:border-[#700B1A]">
            </div>

            <div class="sm:col-span-5">
                <label for="newMapDesc" class="block text-[10.5px] font-extrabold uppercase tracking-wider text-gray-500 mb-1">
                    Deskripsi Mekanik (Opsional)
                </label>
                <input type="text"
                       id="newMapDesc"
                       name="description"
                       placeholder="Ringkasan efek objektif map pada patch terkait..."
                       class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl px-3 py-2 text-xs font-medium text-[#18181B] placeholder-gray-400 focus:outline-none focus:border-[#700B1A]">
            </div>

            <div class="sm:col-span-3 flex items-center justify-between sm:justify-end gap-3">
                <label class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-600 cursor-pointer select-none">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-[#700B1A] focus:ring-[#700B1A]">
                    <span>Langsung Aktif</span>
                </label>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#700B1A] hover:bg-[#550713] text-white text-xs font-black uppercase tracking-wider transition shadow-sm cursor-pointer">
                    + Tambah
                </button>
            </div>
        </form>
    </div>

    <!-- 5. DAFTAR MAP POOL -->
    <div class="card-custom p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#F3E8E8]">
            <span class="text-xs font-black uppercase tracking-wider text-gray-600">
                Daftar Kondisi Map ({{ $maps->count() }} Map Terdaftar)
            </span>
            <span class="text-[11px] font-semibold text-gray-400">
                Hanya map berstatus Aktif yang tampil di Draft Arena &amp; Analitik Map
            </span>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden space-y-2.5">
            @forelse($maps as $m)
                @php
                    $cleanKey = preg_replace('/[^a-z0-9]/', '', strtolower($m->name)) ?? '';
                    $gameCount = $mapGameCounts[$cleanKey] ?? 0;
                    $cleanLower = strtolower($m->name);
                    $mapImg = match (true) {
                        str_contains($cleanLower, 'golden') || str_contains($cleanLower, 'turret') => '/images/maps/golden_turret.webp',
                        str_contains($cleanLower, 'healing') || str_contains($cleanLower, 'turtle') => '/images/maps/healing_turtle.webp',
                        str_contains($cleanLower, 'revealing') || str_contains($cleanLower, 'wisp') => '/images/maps/revealing_wisps.webp',
                        str_contains($cleanLower, 'wall') => '/images/maps/broken_wall.webp',
                        str_contains($cleanLower, 'grass') => '/images/maps/dangerous_grass.webp',
                        str_contains($cleanLower, 'river') => '/images/maps/expanding_river.webp',
                        str_contains($cleanLower, 'cloud') => '/images/maps/flying_cloud.webp',
                        default => null,
                    };
                @endphp
                <div class="bg-[#FAF8F8] border {{ $m->is_active ? 'border-emerald-200' : 'border-[#F3E8E8]' }} rounded-2xl p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            @if($mapImg)
                                <img src="{{ $mapImg }}" alt="{{ $m->name }}" class="w-11 h-8 rounded-lg object-cover border border-[#E5E7EB] flex-shrink-0">
                            @else
                                <span class="w-11 h-8 rounded-lg bg-[#18181B] text-rose-400 flex items-center justify-center flex-shrink-0 text-xs font-black">LOC</span>
                            @endif
                            <div class="min-w-0">
                                <div class="font-black text-xs text-[#18181B] truncate">{{ $m->name }}</div>
                                <div class="text-[10px] font-bold text-gray-500">{{ $gameCount }} game historis</div>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $m->is_active ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-gray-200 text-gray-600' }}">
                            {{ $m->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    @if($m->description)
                        <p class="text-[11px] text-gray-600 leading-snug">{{ $m->description }}</p>
                    @endif
                    <form action="{{ route('admin.maps.toggle', $m->id) }}" method="POST" class="pt-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="w-full py-2 rounded-xl text-xs font-black uppercase tracking-wider transition cursor-pointer {{ $m->is_active ? 'bg-white border border-rose-200 text-rose-700 hover:bg-rose-50' : 'bg-[#700B1A] text-white hover:bg-[#550713]' }}">
                            {{ $m->is_active ? 'Nonaktifkan Map' : 'Aktifkan Map' }}
                        </button>
                    </form>
                </div>
            @empty
                <div class="py-8 text-center text-xs font-bold text-gray-400">Belum ada data rotasi map.</div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto rounded-xl border border-[#F3E8E8]">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-[#FAF8F8] border-b border-[#F3E8E8] text-[10px] font-black uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="py-3 px-4">MAP</th>
                        <th class="py-3 px-4">DESKRIPSI SINGKAT</th>
                        <th class="py-3 px-3 text-center">GAME HISTORIS</th>
                        <th class="py-3 px-3 text-center">STATUS</th>
                        <th class="py-3 px-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3E8E8]">
                    @forelse($maps as $m)
                        @php
                            $cleanKey = preg_replace('/[^a-z0-9]/', '', strtolower($m->name)) ?? '';
                            $gameCount = $mapGameCounts[$cleanKey] ?? 0;
                            $cleanLower = strtolower($m->name);
                            $mapImg = match (true) {
                                str_contains($cleanLower, 'golden') || str_contains($cleanLower, 'turret') => '/images/maps/golden_turret.webp',
                                str_contains($cleanLower, 'healing') || str_contains($cleanLower, 'turtle') => '/images/maps/healing_turtle.webp',
                                str_contains($cleanLower, 'revealing') || str_contains($cleanLower, 'wisp') => '/images/maps/revealing_wisps.webp',
                                str_contains($cleanLower, 'wall') => '/images/maps/broken_wall.webp',
                                str_contains($cleanLower, 'grass') => '/images/maps/dangerous_grass.webp',
                                str_contains($cleanLower, 'river') => '/images/maps/expanding_river.webp',
                                str_contains($cleanLower, 'cloud') => '/images/maps/flying_cloud.webp',
                                default => null,
                            };
                        @endphp
                        <tr class="hover:bg-[#FAF8F8]/70 transition">
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    @if($mapImg)
                                        <img src="{{ $mapImg }}" alt="{{ $m->name }}" class="w-12 h-8 rounded-lg object-cover border border-[#E5E7EB] flex-shrink-0">
                                    @else
                                        <span class="w-12 h-8 rounded-lg bg-[#18181B] text-rose-400 inline-flex items-center justify-center flex-shrink-0 text-[10px] font-black border border-gray-700">MAP</span>
                                    @endif
                                    <span class="font-black text-sm text-[#18181B]">{{ $m->name }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-gray-600 max-w-md">
                                {{ $m->description ?: '—' }}
                            </td>
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full bg-[#FAF8F8] border border-[#F3E8E8] font-mono font-black text-[#18181B] tabular-nums">
                                    {{ $gameCount }} game
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10.5px] font-black uppercase tracking-wider {{ $m->is_active ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                                    {{ $m->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <form action="{{ route('admin.maps.toggle', $m->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-3.5 py-1.5 rounded-full text-[11px] font-black uppercase tracking-wider transition cursor-pointer {{ $m->is_active ? 'bg-white hover:bg-rose-50 text-rose-700 border border-rose-200' : 'bg-[#700B1A] hover:bg-[#550713] text-white shadow-2xs' }}">
                                        {{ $m->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400 font-bold">Belum ada data rotasi map.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
