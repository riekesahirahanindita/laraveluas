@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <header class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-3xl font-semibold text-slate-900">Daftar Booths</h2>
                <p class="mt-2 text-slate-600">Pantau status booth dan lihat hubungan dengan exhibition yang sedang berjalan.</p>
            </div>
            <div>
                <a href="{{ route('booths.create') }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Tambah Booth</a>
            </div>
        </div>
    </header>

    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-soft">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-900">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Booth</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Exhibition</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Type</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Status</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Price</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($booths as $booth)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $booth->booth_number }}</td>
                            <td class="px-6 py-4">{{ $booth->exhibition?->title ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $booth->booth_type ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $booth->status === 'available' ? 'bg-emerald-100 text-emerald-800' : ($booth->status === 'occupied' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">{{ ucfirst($booth->status) }}</span>
                            </td>
                            <td class="px-6 py-4">Rp {{ number_format($booth->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('booths.show', $booth) }}" class="rounded-full px-3 py-1 text-sm font-medium text-sky-700 ring-1 ring-sky-200 transition hover:bg-sky-50">Lihat</a>
                                    <a href="{{ route('booths.edit', $booth) }}" class="rounded-full px-3 py-1 text-sm font-medium text-amber-700 ring-1 ring-amber-200 transition hover:bg-amber-50">Ubah</a>
                                    <form action="{{ route('booths.destroy', $booth) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus booth ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full px-3 py-1 text-sm font-medium text-rose-700 ring-1 ring-rose-200 transition hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center text-slate-500">Belum ada booth yang terdaftar. Tambahkan data baru sekarang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-soft">
        {{ $booths->links() }}
    </div>
</div>
@endsection
