@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <section class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Ubah Exhibitor</p>
            <h2 class="mt-3 text-3xl font-semibold text-slate-900">Perbarui profil perusahaan</h2>
            <p class="mt-3 text-slate-600">Jaga data exhibitor tetap lengkap dan akurat untuk kebutuhan event dan komunikasi.</p>
        </div>
    </section>

    <section class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <form action="{{ route('exhibitors.update', $exhibitor) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <div>
                <label class="text-sm font-medium text-slate-700">Company Name</label>
                <input name="company_name" value="{{ old('company_name', $exhibitor->company_name) }}" required class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" placeholder="Nama perusahaan">
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700">PIC Name</label>
                    <input name="pic_name" value="{{ old('pic_name', $exhibitor->pic_name) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" placeholder="Nama kontak utama">
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700">Industry</label>
                    <input name="industry" value="{{ old('industry', $exhibitor->industry) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" placeholder="Sektor usaha">
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700">Company Phone</label>
                    <input name="company_phone" value="{{ old('company_phone', $exhibitor->company_phone) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" placeholder="Nomor telepon">
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700">Company Address</label>
                    <input name="company_address" value="{{ old('company_address', $exhibitor->company_address) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" placeholder="Alamat perusahaan">
                </div>
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Company Profile</label>
                <textarea name="company_profile" rows="5" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100" placeholder="Deskripsi singkat perusahaan">{{ old('company_profile', $exhibitor->company_profile) }}</textarea>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">Perbarui Exhibitor</button>
                <a href="{{ route('exhibitors.index') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">Batal dan kembali</a>
            </div>
        </form>
    </section>
</div>
@endsection
