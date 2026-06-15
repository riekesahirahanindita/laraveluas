@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <section class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="grid gap-6 lg:grid-cols-[1.5fr_0.9fr]">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Ringkasan</p>
                <h2 class="mt-3 text-3xl font-semibold text-slate-900">Dashboard Manajemen Pameran</h2>
                <p class="mt-4 max-w-2xl text-slate-600">Kelola exhibition, booth, dan exhibitor dengan tampilan profesional. Gunakan dashboard ini sebagai pusat operasional pameran Anda.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm text-slate-500">Pameran Aktif</p>
                        <p id="active-exhibitions-count" class="mt-3 text-3xl font-semibold text-slate-900">{{ $activeExhibitions }}</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm text-slate-500">Booth Tersedia</p>
                        <p id="total-booths-count" class="mt-3 text-3xl font-semibold text-slate-900">{{ $totalBooths }}</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm text-slate-500">Exhibitor Terdaftar</p>
                        <p id="total-exhibitors-count" class="mt-3 text-3xl font-semibold text-slate-900">{{ $totalExhibitors }}</p>
                    </div>
                </div>
            </div>
            <div class="rounded-[1.75rem] bg-slate-950 p-8 text-white shadow-soft">
                <p class="text-sm uppercase tracking-[0.25em] text-sky-300">Status Sistem</p>
                <h3 class="mt-4 text-2xl font-semibold">Operasional siap digunakan</h3>
                <p class="mt-3 text-slate-300">Semua modul CRUD telah tersedia: exhibition, booth, exhibitor. Tambahkan data dengan mudah dan pantau status setiap record.</p>
                <div class="mt-8 space-y-3">
                    <div class="rounded-3xl bg-slate-900/80 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Keunggulan</p>
                        <p class="mt-2 text-sm text-slate-100">Interface bersih, action cepat, dan tampilan profesional.</p>
                    </div>
                    <div class="rounded-3xl bg-slate-900/80 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Pengingat</p>
                        <p class="mt-2 text-sm text-slate-100">Gunakan menu di atas untuk beralih antar modul CRUD dengan cepat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-3">
        <a href="{{ route('exhibitions.index') }}" class="group rounded-[1.75rem] border border-slate-200 bg-white p-6 text-slate-900 shadow-soft transition hover:-translate-y-1 hover:bg-slate-50">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Exhibitions</p>
            <h3 class="mt-3 text-xl font-semibold">Kelola pameran</h3>
            <p class="mt-3 text-sm text-slate-600">Tambahkan, ubah, atau hapus data exhibition dengan cepat.</p>
        </a>
        <a href="{{ route('booths.index') }}" class="group rounded-[1.75rem] border border-slate-200 bg-white p-6 text-slate-900 shadow-soft transition hover:-translate-y-1 hover:bg-slate-50">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Booths</p>
            <h3 class="mt-3 text-xl font-semibold">Kelola booth</h3>
            <p class="mt-3 text-sm text-slate-600">Pantau dan atur status, harga, serta lokasi booth.</p>
        </a>
        <a href="{{ route('exhibitors.index') }}" class="group rounded-[1.75rem] border border-slate-200 bg-white p-6 text-slate-900 shadow-soft transition hover:-translate-y-1 hover:bg-slate-50">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Exhibitors</p>
            <h3 class="mt-3 text-xl font-semibold">Kelola exhibitor</h3>
            <p class="mt-3 text-sm text-slate-600">Simpan profil perusahaan dan kontak exhibitor secara terpusat.</p>
        </a>
    </section>
</div>

@push('scripts')
    <script>
        const countsEndpoint = '{{ route('dashboard.stats') }}';
        const activeCountEl = document.getElementById('active-exhibitions-count');
        const boothsCountEl = document.getElementById('total-booths-count');
        const exhibitorsCountEl = document.getElementById('total-exhibitors-count');

        async function refreshDashboardCounts() {
            try {
                const response = await fetch(countsEndpoint);
                if (!response.ok) return;
                const data = await response.json();
                if (activeCountEl) activeCountEl.textContent = data.activeExhibitions;
                if (boothsCountEl) boothsCountEl.textContent = data.totalBooths;
                if (exhibitorsCountEl) exhibitorsCountEl.textContent = data.totalExhibitors;
            } catch (error) {
                console.error('Unable to refresh dashboard counts', error);
            }
        }

        refreshDashboardCounts();
        window.setInterval(refreshDashboardCounts, 5000);
    </script>
@endpush
@endsection
