@extends('layouts.app')

@section('title', $title ?? 'Halaman')

@section('content')
    <div class="rounded-xl border-2 border-dashed border-gray-300 bg-white p-12 text-center">
        <i class="bi bi-tools text-4xl text-gray-400"></i>
        <p class="mt-3 text-lg font-semibold">{{ $title ?? 'Dalam Pengembangan' }}</p>
        <p class="text-sm text-gray-500">Halaman ini belum dibuat.</p>
    </div>
@endsection