@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl bg-white p-8 shadow-sm border border-slate-200">
        <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-start">
            <div>
                <h2 class="text-2xl font-semibold">{{ $exhibitor->company_name }}</h2>
                <p class="text-slate-600">{{ $exhibitor->industry ?? 'Industry belum diisi' }}</p>
            </div>
            <div class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-sm text-slate-700">PIC: {{ $exhibitor->pic_name ?? '-' }}</div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2">
            <div>
                <p class="text-sm text-slate-500">Alamat</p>
                <p class="mt-1">{{ $exhibitor->company_address ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Telepon</p>
                <p class="mt-1">{{ $exhibitor->company_phone ?? '-' }}</p>
            </div>
        </div>

        <div class="mt-6">
            <p class="text-sm text-slate-500">Profil Perusahaan</p>
            <p class="mt-2 text-slate-700 whitespace-pre-line">{{ $exhibitor->company_profile ?? 'Belum ada profil.' }}</p>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('exhibitors.edit', $exhibitor) }}" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Ubah</a>
            <a href="{{ route('exhibitors.index') }}" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </div>
</div>
@endsection
