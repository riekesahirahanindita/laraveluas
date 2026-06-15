@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <section class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Ubah Booth</p>
            <h2 class="mt-3 text-3xl font-semibold text-slate-900">Perbarui detail booth</h2>
            <p class="mt-3 text-slate-600">Sunting informasi booth termasuk status, harga, dan lokasi.</p>
        </div>
    </section>

    <section class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <form action="{{ route('booths.update', $booth) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <div>
                <label class="text-sm font-medium text-slate-700">Exhibition</label>
                <select name="exhibition_id" required class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                    @foreach($exhibitions as $exhibition)
                        <option value="{{ $exhibition->id }}"{{ old('exhibition_id', $booth->exhibition_id) == $exhibition->id ? ' selected' : '' }}>{{ $exhibition->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700">Booth Number</label>
                    <input name="booth_number" value="{{ old('booth_number', $booth->booth_number) }}" required class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700">Booth Type</label>
                    <input name="booth_type" value="{{ old('booth_type', $booth->booth_type) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700">Size</label>
                    <input name="size" value="{{ old('size', $booth->size) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700">Price</label>
                    <input type="number" name="price" min="0" value="{{ old('price', $booth->price) }}" required class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Location</label>
                <input name="location" value="{{ old('location', $booth->location) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Status</label>
                <select name="status" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                    <option value="available"{{ old('status', $booth->status) === 'available' ? ' selected' : '' }}>Available</option>
                    <option value="reserved"{{ old('status', $booth->status) === 'reserved' ? ' selected' : '' }}>Reserved</option>
                    <option value="occupied"{{ old('status', $booth->status) === 'occupied' ? ' selected' : '' }}>Occupied</option>
                </select>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">Perbarui Booth</button>
                <a href="{{ route('booths.index') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">Batal dan kembali</a>
            </div>
        </form>
    </section>
</div>
@endsection
