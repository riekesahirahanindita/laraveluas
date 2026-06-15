<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'ExpoConnect') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    boxShadow: {
                        'soft': '0 20px 45px rgba(15, 23, 42, 0.08)',
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.12),_transparent_35%)]">
        <div class="border-b border-slate-200 bg-white/80 backdrop-blur-sm">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-6 sm:px-6 lg:px-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-sky-600">ExpoConnect</p>
                    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Sistem Manajemen Pameran</h1>
                    <p class="mt-2 text-sm text-slate-600">Dashboard CRUD untuk Exhibition, Booth, dan Exhibitor management.</p>
                </div>
                <nav class="flex flex-wrap items-center gap-2 text-sm">
                    <a href="/" class="rounded-full px-4 py-2 font-medium {{ request()->is('/') ? 'bg-slate-900 text-white shadow-soft' : 'bg-white text-slate-700 shadow-sm hover:bg-slate-50' }}">Dashboard</a>
                    <a href="{{ route('exhibitions.index') }}" class="rounded-full px-4 py-2 font-medium {{ request()->routeIs('exhibitions.*') ? 'bg-slate-900 text-white shadow-soft' : 'bg-white text-slate-700 shadow-sm hover:bg-slate-50' }}">Exhibitions</a>
                    <a href="{{ route('booths.index') }}" class="rounded-full px-4 py-2 font-medium {{ request()->routeIs('booths.*') ? 'bg-slate-900 text-white shadow-soft' : 'bg-white text-slate-700 shadow-sm hover:bg-slate-50' }}">Booths</a>
                    <a href="{{ route('exhibitors.index') }}" class="rounded-full px-4 py-2 font-medium {{ request()->routeIs('exhibitors.*') ? 'bg-slate-900 text-white shadow-soft' : 'bg-white text-slate-700 shadow-sm hover:bg-slate-50' }}">Exhibitors</a>
                </nav>
            </div>
        </div>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-900 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
