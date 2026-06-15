@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <header class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-3xl font-semibold text-slate-900">Daftar Exhibitors</h2>
                <p class="mt-2 text-slate-600">Simpan semua profil perusahaan exhibitor dengan informasi kontak lengkap.</p>
            </div>
            <div>
                <a href="{{ route('exhibitors.create') }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Tambah Exhibitor</a>
            </div>
        </div>
    </header>

    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-soft">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-900">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Company</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">PIC</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Industry</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Phone</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($exhibitors as $exhibitor)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $exhibitor->company_name }}</td>
                            <td class="px-6 py-4">{{ $exhibitor->pic_name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $exhibitor->industry ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $exhibitor->company_phone ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('exhibitors.show', $exhibitor) }}" class="rounded-full px-3 py-1 text-sm font-medium text-sky-700 ring-1 ring-sky-200 transition hover:bg-sky-50">Lihat</a>
                                    <a href="{{ route('exhibitors.edit', $exhibitor) }}" class="rounded-full px-3 py-1 text-sm font-medium text-amber-700 ring-1 ring-amber-200 transition hover:bg-amber-50">Ubah</a>
                                    <form action="{{ route('exhibitors.destroy', $exhibitor) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus exhibitor ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full px-3 py-1 text-sm font-medium text-rose-700 ring-1 ring-rose-200 transition hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center text-slate-500">Belum ada exhibitor terdaftar. Tambahkan data baru untuk memulai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-soft">
        {{ $exhibitors->links() }}
    </div>
</div>
@endsection
