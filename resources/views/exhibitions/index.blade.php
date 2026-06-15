@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <header class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-3xl font-semibold text-slate-900">Daftar Exhibitions</h2>
                <p class="mt-2 text-slate-600">Kelola semua event pameran dan lihat status publikasinya dalam satu tampilan.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('exhibitions.create') }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Tambah Exhibition</a>
            </div>
        </div>
    </header>

    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-soft">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-900">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Title</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">City</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Schedule</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Status</th>
                        <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.08em]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($exhibitions as $exhibition)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $exhibition->title }}</td>
                            <td class="px-6 py-4">{{ $exhibition->city ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $exhibition->start_date?->format('d M Y') ?? '-' }}<span class="mx-1 text-slate-300">•</span>{{ $exhibition->end_date?->format('d M Y') ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $exhibition->status === 'published' ? 'bg-emerald-100 text-emerald-800' : ($exhibition->status === 'closed' ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-800') }}">{{ ucfirst($exhibition->status) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('exhibitions.show', $exhibition) }}" class="rounded-full px-3 py-1 text-sm font-medium text-sky-700 ring-1 ring-sky-200 transition hover:bg-sky-50">Lihat</a>
                                    <a href="{{ route('exhibitions.edit', $exhibition) }}" class="rounded-full px-3 py-1 text-sm font-medium text-amber-700 ring-1 ring-amber-200 transition hover:bg-amber-50">Ubah</a>
                                    <form action="{{ route('exhibitions.destroy', $exhibition) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus exhibition ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full px-3 py-1 text-sm font-medium text-rose-700 ring-1 ring-rose-200 transition hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center text-slate-500">Belum ada exhibition. Tambahkan data baru untuk memulai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-soft">
        {{ $exhibitions->links() }}
    </div>
</div>
@endsection
