<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'ExpoConnect') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
      @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
      <!-- CDN fallback when Vite build/dev is not available -->
      <script src="https://cdn.tailwindcss.com"></script>
      <style>
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
      </style>
    @endif
  </head>
  <body class="bg-slate-50 text-slate-950">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
      <div id="app"></div>
    @else
      <!-- Simple static fallback UI (non-Vue) so the site is usable without npm build -->
      <div class="min-h-screen flex flex-col">
        <header class="bg-white shadow-sm">
          <div class="mx-auto max-w-7xl px-4 py-4 flex justify-between items-center">
            <div class="text-lg font-semibold">ExpoConnect</div>
            <nav class="space-x-3 text-sm">
              <button data-page-link="landing" class="text-slate-700 hover:text-slate-900">Home</button>
              <button data-page-link="admin" class="text-slate-700 hover:text-slate-900">Admin</button>
              <button data-page-link="exhibitor" class="text-slate-700 hover:text-slate-900">Exhibitor</button>
            </nav>
          </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-10 w-full">
          <section id="landing" data-page="landing" class="mb-8">
            <div class="grid lg:grid-cols-2 gap-8 items-center">
              <div>
                <p class="text-sm uppercase tracking-wider text-slate-500">ExpoConnect</p>
                <h1 class="mt-2 text-4xl font-bold">Manajemen exhibitor, booth, pembayaran, dan layanan pameran</h1>
                <p class="mt-4 text-slate-600">Sistem terpusat untuk Event Organizer dan exhibitor — booking booth, invoice otomatis, dan manajemen layanan.</p>
                <div class="mt-6 flex gap-3">
                  <button data-page-link="admin" class="px-4 py-2 rounded-full bg-amber-400 text-slate-900 font-semibold">Dashboard Organizer</button>
                  <button data-page-link="exhibitor" class="px-4 py-2 rounded-full border border-slate-200">Dashboard Exhibitor</button>
                </div>
              </div>
              <div class="space-y-4">
                <div class="rounded-2xl p-6 bg-white border shadow">
                  <p class="text-sm text-slate-500">Booth Terjual</p>
                  <p class="mt-2 text-3xl font-semibold">62</p>
                </div>
                <div class="rounded-2xl p-6 bg-white border shadow">
                  <p class="text-sm text-slate-500">Pembayaran Masuk</p>
                  <p class="mt-2 text-3xl font-semibold">Rp 98.4M</p>
                </div>
              </div>
            </div>
          </section>

          <section id="features" class="mb-8">
            <h2 class="text-2xl font-semibold mb-4">Fitur Utama</h2>
            <div class="grid md:grid-cols-2 gap-4">
              <div class="p-4 border rounded-lg bg-white">Manajemen Exhibition (CRUD, banner, publish/close)</div>
              <div class="p-4 border rounded-lg bg-white">Booking Booth (pending → approval → invoice)</div>
              <div class="p-4 border rounded-lg bg-white">Invoice & Pembayaran (Midtrans integration)</div>
              <div class="p-4 border rounded-lg bg-white">Service Requests (listrik, furniture, internet)</div>
            </div>
          </section>

          <section id="admin" data-page="admin" class="mb-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
              <div>
                <h2 class="text-2xl font-semibold mb-2">Dashboard Organizer</h2>
                <p class="text-slate-600">Kelola booking booth, approval, invoice, dan service request dalam satu tampilan.</p>
              </div>
              <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">5 booking baru</span>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4 mb-6">
              <div class="rounded-3xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Booking Pending</p>
                <p class="mt-3 text-3xl font-semibold">8</p>
              </div>
              <div class="rounded-3xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Booth Available</p>
                <p class="mt-3 text-3xl font-semibold">24</p>
              </div>
              <div class="rounded-3xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Transaksi</p>
                <p class="mt-3 text-3xl font-semibold">Rp 112M</p>
              </div>
              <div class="rounded-3xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Service Request</p>
                <p class="mt-3 text-3xl font-semibold">12</p>
              </div>
            </div>

            <div class="rounded-3xl border bg-white p-6 shadow-sm mb-6">
              <h3 class="text-xl font-semibold mb-4">Booking Terbaru</h3>
              <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                  <thead class="bg-slate-50 text-slate-900">
                    <tr>
                      <th class="px-4 py-3 font-semibold">Kode</th>
                      <th class="px-4 py-3 font-semibold">Exhibitor</th>
                      <th class="px-4 py-3 font-semibold">Booth</th>
                      <th class="px-4 py-3 font-semibold">Hall</th>
                      <th class="px-4 py-3 font-semibold">Status</th>
                      <th class="px-4 py-3 font-semibold">Total</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-200">
                    <tr>
                      <td class="px-4 py-4">BC-2026-009</td>
                      <td class="px-4 py-4">PT Maju Expo</td>
                      <td class="px-4 py-4">A01</td>
                      <td class="px-4 py-4">Hall A</td>
                      <td class="px-4 py-4 text-orange-700">Pending</td>
                      <td class="px-4 py-4">Rp 3.200.000</td>
                    </tr>
                    <tr>
                      <td class="px-4 py-4">BC-2026-008</td>
                      <td class="px-4 py-4">CV Bintang</td>
                      <td class="px-4 py-4">B02</td>
                      <td class="px-4 py-4">Hall B</td>
                      <td class="px-4 py-4 text-emerald-700">Paid</td>
                      <td class="px-4 py-4">Rp 7.600.000</td>
                    </tr>
                    <tr>
                      <td class="px-4 py-4">BC-2026-007</td>
                      <td class="px-4 py-4">PT Solusi Pameran</td>
                      <td class="px-4 py-4">C03</td>
                      <td class="px-4 py-4">Hall C</td>
                      <td class="px-4 py-4 text-slate-700">Waiting Payment</td>
                      <td class="px-4 py-4">Rp 5.400.000</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="rounded-3xl border bg-white p-6 shadow-sm">
              <h3 class="text-xl font-semibold mb-4">Permintaan Layanan</h3>
              <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                  <thead class="bg-slate-50 text-slate-900">
                    <tr>
                      <th class="px-4 py-3 font-semibold">Layanan</th>
                      <th class="px-4 py-3 font-semibold">Booth</th>
                      <th class="px-4 py-3 font-semibold">Detail</th>
                      <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-200">
                    <tr>
                      <td class="px-4 py-4">Listrik Tambahan</td>
                      <td class="px-4 py-4">A03</td>
                      <td class="px-4 py-4">2 kVA</td>
                      <td class="px-4 py-4 text-orange-700">Pending</td>
                    </tr>
                    <tr>
                      <td class="px-4 py-4">Internet</td>
                      <td class="px-4 py-4">B02</td>
                      <td class="px-4 py-4">10 Mbps</td>
                      <td class="px-4 py-4 text-emerald-700">Approved</td>
                    </tr>
                    <tr>
                      <td class="px-4 py-4">Booth Furniture</td>
                      <td class="px-4 py-4">C03</td>
                      <td class="px-4 py-4">Meja 2 + Kursi 4</td>
                      <td class="px-4 py-4 text-slate-700">In Review</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>

          <section id="exhibitor" data-page="exhibitor" class="mb-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
              <div>
                <h2 class="text-2xl font-semibold mb-2">Dashboard Exhibitor</h2>
                <p class="text-slate-600">Ringkasan booking dan invoice untuk PT Solusi Pameran.</p>
              </div>
              <button data-page-link="landing" class="inline-flex rounded-full bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300">Pesan Booth Baru</button>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 mb-6">
              <div class="rounded-3xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Booking Aktif</p>
                <p class="mt-3 text-3xl font-semibold">3</p>
              </div>
              <div class="rounded-3xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Invoice Terbit</p>
                <p class="mt-3 text-3xl font-semibold">4</p>
              </div>
              <div class="rounded-3xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Layanan Tambahan</p>
                <p class="mt-3 text-3xl font-semibold">2</p>
              </div>
            </div>

            <div class="rounded-3xl border bg-white p-6 shadow-sm mb-6">
              <h3 class="text-xl font-semibold mb-4">Invoice Terbaru</h3>
              <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                  <thead class="bg-slate-50 text-slate-900">
                    <tr>
                      <th class="px-4 py-3 font-semibold">Invoice</th>
                      <th class="px-4 py-3 font-semibold">Booth</th>
                      <th class="px-4 py-3 font-semibold">Hall</th>
                      <th class="px-4 py-3 font-semibold">Status</th>
                      <th class="px-4 py-3 font-semibold">Total</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-200">
                    <tr>
                      <td class="px-4 py-4">INV-2026-024</td>
                      <td class="px-4 py-4">B02</td>
                      <td class="px-4 py-4">Hall B</td>
                      <td class="px-4 py-4 text-emerald-700">Paid</td>
                      <td class="px-4 py-4">Rp 7.600.000</td>
                    </tr>
                    <tr>
                      <td class="px-4 py-4">INV-2026-025</td>
                      <td class="px-4 py-4">A07</td>
                      <td class="px-4 py-4">Hall A</td>
                      <td class="px-4 py-4 text-orange-700">Pending</td>
                      <td class="px-4 py-4">Rp 5.400.000</td>
                    </tr>
                    <tr>
                      <td class="px-4 py-4">INV-2026-026</td>
                      <td class="px-4 py-4">C10</td>
                      <td class="px-4 py-4">Hall C</td>
                      <td class="px-4 py-4 text-slate-700">Awaiting Approval</td>
                      <td class="px-4 py-4">Rp 3.200.000</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="rounded-3xl border bg-white p-6 shadow-sm">
              <h3 class="text-xl font-semibold mb-4">Permintaan Layanan Tambahan</h3>
              <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-600">
                  <thead class="bg-slate-50 text-slate-900">
                    <tr>
                      <th class="px-4 py-3 font-semibold">Layanan</th>
                      <th class="px-4 py-3 font-semibold">Booth</th>
                      <th class="px-4 py-3 font-semibold">Detail</th>
                      <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-200">
                    <tr>
                      <td class="px-4 py-4">Listrik Tambahan</td>
                      <td class="px-4 py-4">A07</td>
                      <td class="px-4 py-4">2 kVA</td>
                      <td class="px-4 py-4 text-emerald-700">Approved</td>
                    </tr>
                    <tr>
                      <td class="px-4 py-4">Meja & Kursi</td>
                      <td class="px-4 py-4">B02</td>
                      <td class="px-4 py-4">1 set</td>
                      <td class="px-4 py-4 text-orange-700">Pending</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        </main>

        <footer class="mt-auto bg-slate-100 py-6">
          <div class="mx-auto max-w-7xl px-4 text-sm text-slate-600">ExpoConnect — demo statis berdasarkan PRD</div>
        </footer>
      </div>
      <script>
        document.addEventListener('DOMContentLoaded', function () {
          const sections = document.querySelectorAll('[data-page]');
          const navButtons = document.querySelectorAll('[data-page-link]');

          function showPage(page) {
            sections.forEach((section) => {
              section.style.display = section.dataset.page === page ? 'block' : 'none';
            });
          }

          navButtons.forEach((button) => {
            button.addEventListener('click', function (event) {
              event.preventDefault();
              showPage(button.dataset.pageLink);
            });
          });

          const initialPage = window.location.hash.replace('#', '') || 'landing';
          showPage(['landing', 'admin', 'exhibitor'].includes(initialPage) ? initialPage : 'landing');
        });
      </script>
    @endif
  </body>
</html>
