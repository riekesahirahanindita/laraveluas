@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl bg-white p-8 shadow-sm border border-slate-200">
        <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-start">
            <div>
                <h2 class="text-2xl font-semibold">Booth {{ $booth->booth_number }}</h2>
                <p class="text-slate-600">{{ $booth->exhibition?->title ?? 'Exhibition tidak tersedia' }}</p>
            </div>
            <div class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-sm text-slate-700">{{ ucfirst($booth->status) }}</div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2">
            <div>
                <p class="text-sm text-slate-500">Type</p>
                <p class="mt-1">{{ $booth->booth_type ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Size</p>
                <p class="mt-1">{{ $booth->size ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Location</p>
                <p class="mt-1">{{ $booth->location ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Price</p>
                <p class="mt-1">Rp {{ number_format($booth->price, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('booths.edit', $booth) }}" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Ubah</a>
            <a href="{{ route('booths.index') }}" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </div>
</div>
@endsection
