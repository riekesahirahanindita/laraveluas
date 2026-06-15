@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <section class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Ubah Exhibition</p>
            <h2 class="mt-3 text-3xl font-semibold text-slate-900">Perbarui data event pameran</h2>
            <p class="mt-3 text-slate-600">Perbarui informasi exhibition agar semua detail tetap akurat.</p>
        </div>
    </section>

    <section class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <form action="{{ route('exhibitions.update', $exhibition) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700">Title</label>
                    <input name="title" value="{{ old('title', $exhibition->title) }}" required class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700">City</label>
                    <input name="city" value="{{ old('city', $exhibition->city) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700">Venue</label>
                    <input name="venue" value="{{ old('venue', $exhibition->venue) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700">Banner URL</label>
                    <input name="banner" value="{{ old('banner', $exhibition->banner) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-700">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $exhibition->start_date?->format('Y-m-d')) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-700">End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $exhibition->end_date?->format('Y-m-d')) }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Description</label>
                <textarea name="description" rows="5" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">{{ old('description', $exhibition->description) }}</textarea>
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Status</label>
                <select name="status" class="mt-2 w-full rounded-[1.5rem] border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                    <option value="draft"{{ old('status', $exhibition->status) === 'draft' ? ' selected' : '' }}>Draft</option>
                    <option value="published"{{ old('status', $exhibition->status) === 'published' ? ' selected' : '' }}>Published</option>
                    <option value="closed"{{ old('status', $exhibition->status) === 'closed' ? ' selected' : '' }}>Closed</option>
                </select>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">Perbarui Exhibition</button>
                <a href="{{ route('exhibitions.index') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">Batal dan kembali</a>
            </div>
        </form>
    </section>
</div>
@endsection
