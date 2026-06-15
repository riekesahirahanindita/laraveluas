<template>
  <div class="min-h-screen bg-slate-50 text-slate-950 flex flex-col">
    <!-- Navigation -->
    <nav class="bg-white border-b sticky top-0 z-50">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
        <button @click="handleNavigate('landing')" class="text-lg font-semibold text-amber-600 hover:text-amber-700">
          ExpoConnect
        </button>
        <div class="space-x-4 text-sm">
          <button
            v-if="currentPage !== 'admin-dashboard'"
            @click="handleNavigate('admin-dashboard')"
            class="px-3 py-1 rounded-full bg-slate-900 text-white font-semibold hover:bg-slate-800"
          >
            Dashboard Admin
          </button>
          <button
            v-if="currentPage !== 'exhibitor-dashboard'"
            @click="handleNavigate('exhibitor-dashboard')"
            class="px-3 py-1 rounded-full bg-slate-900 text-white font-semibold hover:bg-slate-800"
          >
            Dashboard Exhibitor
          </button>
          <button
            v-if="currentPage !== 'booth-list'"
            @click="handleNavigate('booth-list')"
            class="px-3 py-1 rounded-full bg-amber-400 text-slate-900 font-semibold hover:bg-amber-300"
          >
            Daftar Booth
          </button>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 w-full">
      <!-- Landing Page -->
      <section v-if="currentPage === 'landing'" class="space-y-10">
        <div class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-white rounded-2xl p-10">
          <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-widest text-slate-400">ExpoConnect Platform</p>
            <h1 class="mt-4 text-5xl font-bold leading-tight">Sistem Booking Booth Pameran</h1>
            <p class="mt-4 text-slate-300 leading-relaxed">Manajemen lengkap untuk pemesanan booth, invoice otomatis, notifikasi WhatsApp, dan monitoring fasilitas pameran dalam satu dashboard terpusat.</p>
            <button
              @click="handleNavigate('booth-list')"
              class="mt-8 px-6 py-3 rounded-lg bg-amber-400 text-slate-900 font-semibold hover:bg-amber-300"
            >
              Mulai Pesan Booth Sekarang
            </button>
          </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
          <div class="rounded-lg border bg-white p-6">
            <div class="text-3xl font-bold text-amber-600 mb-2">62</div>
            <p class="text-sm text-slate-600">Booth Sudah Dipesan</p>
          </div>
          <div class="rounded-lg border bg-white p-6">
            <div class="text-3xl font-bold text-emerald-600 mb-2">138</div>
            <p class="text-sm text-slate-600">Exhibitor Terdaftar</p>
          </div>
          <div class="rounded-lg border bg-white p-6">
            <div class="text-3xl font-bold text-blue-600 mb-2">Rp 98.4M</div>
            <p class="text-sm text-slate-600">Total Pembayaran</p>
          </div>
        </div>

        <div class="rounded-lg border bg-white p-10">
          <h2 class="text-2xl font-semibold mb-6">Alur Pemesanan Booth</h2>
          <div class="grid md:grid-cols-4 gap-6">
            <div class="text-center">
              <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold mx-auto mb-3">1</div>
              <p class="font-semibold text-sm">Pilih Booth</p>
              <p class="text-xs text-slate-600 mt-2">Lihat daftar booth yang tersedia dengan filter lokasi dan tipe</p>
            </div>
            <div class="text-center">
              <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold mx-auto mb-3">2</div>
              <p class="font-semibold text-sm">Isi Formulir</p>
              <p class="text-xs text-slate-600 mt-2">Masukkan data perusahaan dan PIC untuk booking</p>
            </div>
            <div class="text-center">
              <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold mx-auto mb-3">3</div>
              <p class="font-semibold text-sm">Konfirmasi</p>
              <p class="text-xs text-slate-600 mt-2">Review booking code dan tunggu approval organizer</p>
            </div>
            <div class="text-center">
              <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold mx-auto mb-3">4</div>
              <p class="font-semibold text-sm">Pembayaran</p>
              <p class="text-xs text-slate-600 mt-2">Terima invoice dan bayar melalui Midtrans</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Booth Listing Page -->
      <BoothList
        v-if="currentPage === 'booth-list'"
        :booths="booths"
        @navigate="handleNavigate"
        @select-booth="selectBoothHandler"
      />

      <!-- Booking Form Page -->
      <BookingForm
        v-if="currentPage === 'booking-form'"
        :booth="selectedBooth"
        @back="handleNavigate('booth-list')"
        @submit="submitBookingHandler"
      />

      <!-- Booking Confirmation Page -->
      <BookingConfirmation
        v-if="currentPage === 'booking-confirmation'"
        :booking="lastBooking"
        @continue-booking="handleNavigate('booth-list')"
        @go-dashboard="handleNavigate('exhibitor-dashboard')"
      />

      <!-- Admin Dashboard -->
      <div v-if="currentPage === 'admin-dashboard'" class="space-y-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
          <div>
            <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Organizer</p>
            <h2 class="mt-2 text-3xl font-semibold">Dashboard Admin</h2>
            <p class="mt-1 text-slate-600">Kelola booking booth, approval, invoice, dan permintaan layanan dalam satu tampilan.</p>
          </div>
          <button
            @click="openAdminBookingForm()"
            class="inline-flex items-center justify-center rounded-full bg-amber-400 px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-amber-300"
          >
            Tambah Booking
          </button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Booking Pending</p>
            <p class="mt-3 text-3xl font-semibold">8</p>
            <p class="mt-2 text-sm text-slate-600">Menunggu konfirmasi organizer</p>
          </div>
          <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Booth Tersedia</p>
            <p class="mt-3 text-3xl font-semibold">24</p>
            <p class="mt-2 text-sm text-slate-600">Ready dipilih exhibitors</p>
          </div>
          <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Transaksi</p>
            <p class="mt-3 text-3xl font-semibold">Rp 112M</p>
            <p class="mt-2 text-sm text-slate-600">Total pembayaran berhasil</p>
          </div>
          <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Service Request</p>
            <p class="mt-3 text-3xl font-semibold">12</p>
            <p class="mt-2 text-sm text-slate-600">Permintaan tambahan dari exhibitor</p>
          </div>
        </div>

        <!-- Manage Booths -->
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
          <div class="flex items-center justify-between mb-4">
            <div>
              <h3 class="text-xl font-semibold">Manage Booths</h3>
              <p class="mt-1 text-sm text-slate-600">Tambah, edit, atau hapus booth yang tersedia.</p>
            </div>
            <button @click="openAdminBoothForm()" class="rounded-full bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-900">Tambah Booth</button>
          </div>
          <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-slate-600">
              <thead class="bg-slate-50 text-slate-900">
                <tr>
                  <th class="px-4 py-3 font-semibold">Booth</th>
                  <th class="px-4 py-3 font-semibold">Tipe</th>
                  <th class="px-4 py-3 font-semibold">Size</th>
                  <th class="px-4 py-3 font-semibold">Lokasi</th>
                  <th class="px-4 py-3 font-semibold">Harga</th>
                  <th class="px-4 py-3 font-semibold">Status</th>
                  <th class="px-4 py-3 font-semibold">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200">
                <tr v-for="b in booths" :key="b.id">
                  <td class="px-4 py-3">{{ b.boothNumber }}</td>
                  <td class="px-4 py-3">{{ b.type }}</td>
                  <td class="px-4 py-3">{{ b.size }}</td>
                  <td class="px-4 py-3">{{ b.location }}</td>
                  <td class="px-4 py-3">Rp {{ b.price.toLocaleString('id-ID') }}</td>
                  <td class="px-4 py-3">{{ b.status }}</td>
                  <td class="px-4 py-3 space-x-2">
                    <button @click="openAdminBoothForm(b)" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200">Edit</button>
                    <button @click="deleteBooth(b.id)" class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div v-if="isAdminBoothFormOpen" class="mt-6 border-t pt-4">
            <div class="grid gap-4 md:grid-cols-3">
              <label class="block">
                <span class="text-sm font-medium text-slate-700">Booth Number</span>
                <input v-model="adminBoothForm.boothNumber" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
              </label>
              <label class="block">
                <span class="text-sm font-medium text-slate-700">Tipe</span>
                <select v-model="adminBoothForm.type" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                  <option>Standard</option>
                  <option>Premium</option>
                  <option>Deluxe</option>
                </select>
              </label>
              <label class="block">
                <span class="text-sm font-medium text-slate-700">Size</span>
                <input v-model="adminBoothForm.size" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
              </label>
              <label class="block">
                <span class="text-sm font-medium text-slate-700">Lokasi</span>
                <input v-model="adminBoothForm.location" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
              </label>
              <label class="block">
                <span class="text-sm font-medium text-slate-700">Harga</span>
                <input type="number" v-model.number="adminBoothForm.price" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
              </label>
              <label class="block">
                <span class="text-sm font-medium text-slate-700">Status</span>
                <select v-model="adminBoothForm.status" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                  <option>Available</option>
                  <option>Reserved</option>
                </select>
              </label>
            </div>
            <div class="mt-4 flex gap-3">
              <button @click="saveAdminBooth" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Simpan Booth</button>
              <button @click="closeAdminBoothForm" class="rounded-full bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">Batal</button>
            </div>
          </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
          <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
              <h3 class="text-xl font-semibold">Daftar Booking Booth</h3>
              <p class="mt-1 text-sm text-slate-600">Edit atau hapus booking yang sudah masuk.</p>
            </div>
            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">{{ adminBookings.length }} booking</span>
          </div>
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
                  <th class="px-4 py-3 font-semibold">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200">
                <tr v-for="booking in adminBookings" :key="booking.id">
                  <td class="px-4 py-4">{{ booking.code }}</td>
                  <td class="px-4 py-4">{{ booking.exhibitor }}</td>
                  <td class="px-4 py-4">{{ booking.booth }}</td>
                  <td class="px-4 py-4">{{ booking.hall }}</td>
                  <td class="px-4 py-4">
                    <span :class="booking.status === 'Paid' ? 'text-emerald-700' : booking.status === 'Pending' ? 'text-orange-700' : 'text-slate-700'">{{ booking.status }}</span>
                  </td>
                  <td class="px-4 py-4">Rp {{ booking.amount.toLocaleString('id-ID') }}</td>
                  <td class="px-4 py-4 space-x-2">
                    <button @click="editAdminBooking(booking)" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200">Edit</button>
                    <button @click="deleteAdminBooking(booking.id)" class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
          <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
              <h3 class="text-xl font-semibold">Permintaan Layanan</h3>
              <p class="mt-1 text-sm text-slate-600">Tandai status request atau hapus jika sudah terselesaikan.</p>
            </div>
            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">{{ adminRequests.length }} request</span>
          </div>
          <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-slate-600">
              <thead class="bg-slate-50 text-slate-900">
                <tr>
                  <th class="px-4 py-3 font-semibold">Layanan</th>
                  <th class="px-4 py-3 font-semibold">Booth</th>
                  <th class="px-4 py-3 font-semibold">Detail</th>
                  <th class="px-4 py-3 font-semibold">Status</th>
                  <th class="px-4 py-3 font-semibold">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200">
                <tr v-for="request in adminRequests" :key="request.id">
                  <td class="px-4 py-4">{{ request.service }}</td>
                  <td class="px-4 py-4">{{ request.booth }}</td>
                  <td class="px-4 py-4">{{ request.details }}</td>
                  <td class="px-4 py-4">{{ request.status }}</td>
                  <td class="px-4 py-4 space-x-2">
                    <button @click="toggleRequestStatus(request.id)" class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-200">Toggle Status</button>
                    <button @click="deleteAdminRequest(request.id)" class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div v-if="isAdminBookingFormOpen" class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
          <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
              <h3 class="text-xl font-semibold">{{ selectedAdminBooking ? 'Edit Booking' : 'Tambah Booking' }}</h3>
              <p class="mt-1 text-sm text-slate-600">Isi detail booking dan simpan ke daftar.</p>
            </div>
            <button @click="closeAdminBookingForm" class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Batal</button>
          </div>
          <div class="grid gap-4 md:grid-cols-2">
            <label class="block">
              <span class="text-sm font-medium text-slate-700">Kode Booking</span>
              <input v-model="adminForm.code" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
            </label>
            <label class="block">
              <span class="text-sm font-medium text-slate-700">Exhibitor</span>
              <input v-model="adminForm.exhibitor" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
            </label>
            <label class="block">
              <span class="text-sm font-medium text-slate-700">Booth</span>
              <input v-model="adminForm.booth" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
            </label>
            <label class="block">
              <span class="text-sm font-medium text-slate-700">Hall</span>
              <input v-model="adminForm.hall" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
            </label>
            <label class="block">
              <span class="text-sm font-medium text-slate-700">Status</span>
              <select v-model="adminForm.status" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                <option>Pending</option>
                <option>Paid</option>
                <option>Waiting Payment</option>
                <option>Approved</option>
              </select>
            </label>
            <label class="block">
              <span class="text-sm font-medium text-slate-700">Total</span>
              <input type="number" v-model.number="adminForm.amount" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
            </label>
          </div>
          <div class="mt-6 flex flex-wrap gap-3">
            <button @click="saveAdminBooking" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Simpan Booking</button>
            <button @click="closeAdminBookingForm" class="rounded-full bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">Tutup</button>
          </div>
        </div>
      </div>

      <!-- Exhibitor Dashboard -->
      <div v-if="currentPage === 'exhibitor-dashboard'" class="space-y-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
          <div>
            <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Exhibitor</p>
            <h2 class="mt-2 text-3xl font-semibold">Dashboard Exhibitor</h2>
            <p class="mt-1 text-slate-600">Pantau booking, invoice, dan layanan booth Anda.</p>
          </div>
          <button
            @click="handleNavigate('booth-list')"
            class="inline-flex items-center justify-center rounded-full bg-amber-400 px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-amber-300"
          >
            + Pesan Booth Baru
          </button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
          <StatCard label="Booking Aktif" :value="3" detail="Booth terpilih" />
          <StatCard label="Invoice" :value="4" detail="Tagihan diterbitkan" />
          <StatCard label="Layanan" :value="2" detail="Permintaan tambahan" />
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
          <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
              <h3 class="text-xl font-semibold">Invoice Terbaru</h3>
              <p class="mt-1 text-sm text-slate-600">Status pembayaran untuk booking booth Anda.</p>
            </div>
            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">4 invoice</span>
          </div>
          <div class="mt-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-600">
              <thead class="bg-slate-50 text-slate-900">
                <tr>
                  <th class="px-4 py-3 font-semibold">Invoice</th>
                  <th class="px-4 py-3 font-semibold">Booth</th>
                  <th class="px-4 py-3 font-semibold">Hall</th>
                  <th class="px-4 py-3 font-semibold">Status</th>
                  <th class="px-4 py-3 font-semibold">Amount</th>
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

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
          <h3 class="text-xl font-semibold mb-4">Permintaan Layanan Tambahan</h3>
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-600">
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
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t py-6 mt-10">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center text-sm text-slate-600">
        <p>ExpoConnect © 2026 — Platform Manajemen Pameran Terpadu</p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import StatCard from './components/StatCard.vue'
import BoothList from './components/BoothList.vue'
import BookingForm from './components/BookingForm.vue'
import BookingConfirmation from './components/BookingConfirmation.vue'

const currentPage = ref('admin-dashboard')
const selectedBooth = ref(null)
const lastBooking = ref(null)

// Shared booths state used by BoothList and admin CRUD
const booths = ref([
  { id: 1, boothNumber: 'A01', type: 'Standard', size: '2 x 2 m', price: 3200000, location: 'Hall A', status: 'Available' },
  { id: 2, boothNumber: 'A02', type: 'Premium', size: '3 x 3 m', price: 5400000, location: 'Hall A', status: 'Reserved' },
  { id: 3, boothNumber: 'A03', type: 'Standard', size: '2 x 2 m', price: 3200000, location: 'Hall A', status: 'Available' },
  { id: 4, boothNumber: 'A08', type: 'Standard', size: '2 x 2 m', price: 3200000, location: 'Hall A', status: 'Available' },
  { id: 5, boothNumber: 'B01', type: 'Deluxe', size: '4 x 4 m', price: 7600000, location: 'Hall B', status: 'Reserved' },
  { id: 6, boothNumber: 'B02', type: 'Standard', size: '2 x 2 m', price: 3200000, location: 'Hall B', status: 'Available' },
  { id: 7, boothNumber: 'B12', type: 'Standard', size: '2 x 2 m', price: 3200000, location: 'Hall B', status: 'Available' },
  { id: 8, boothNumber: 'C03', type: 'Premium', size: '3 x 3 m', price: 5400000, location: 'Hall C', status: 'Reserved' },
  { id: 9, boothNumber: 'C10', type: 'Standard', size: '2 x 2 m', price: 3200000, location: 'Hall C', status: 'Available' },
])

const adminBookings = ref([
  { id: 1, code: 'BC-2026-009', exhibitor: 'PT Maju Expo', booth: 'A01', hall: 'Hall A', status: 'Pending', amount: 3200000 },
  { id: 2, code: 'BC-2026-008', exhibitor: 'CV Bintang', booth: 'B02', hall: 'Hall B', status: 'Paid', amount: 7600000 },
  { id: 3, code: 'BC-2026-007', exhibitor: 'PT Solusi Pameran', booth: 'C03', hall: 'Hall C', status: 'Waiting Payment', amount: 5400000 },
])

const adminRequests = ref([
  { id: 1, service: 'Listrik Tambahan', booth: 'A03', details: '2 kVA', status: 'Pending' },
  { id: 2, service: 'Internet', booth: 'B02', details: '10 Mbps', status: 'Approved' },
  { id: 3, service: 'Booth Furniture', booth: 'C03', details: 'Meja 2 + Kursi 4', status: 'In Review' },
])

// Admin booth management form state
const isAdminBoothFormOpen = ref(false)
const editingBoothId = ref(null)
const adminBoothForm = reactive({ boothNumber: '', type: 'Standard', size: '2 x 2 m', price: 3200000, location: 'Hall A', status: 'Available' })

function openAdminBoothForm(booth = null) {
  if (booth) {
    editingBoothId.value = booth.id
    Object.assign(adminBoothForm, booth)
  } else {
    editingBoothId.value = null
    Object.assign(adminBoothForm, { boothNumber: '', type: 'Standard', size: '2 x 2 m', price: 3200000, location: 'Hall A', status: 'Available' })
  }
  isAdminBoothFormOpen.value = true
}

function closeAdminBoothForm() {
  isAdminBoothFormOpen.value = false
  editingBoothId.value = null
  Object.assign(adminBoothForm, { boothNumber: '', type: 'Standard', size: '2 x 2 m', price: 3200000, location: 'Hall A', status: 'Available' })
}

function saveAdminBooth() {
  if (!adminBoothForm.boothNumber) return
  if (editingBoothId.value) {
    const existing = booths.value.find(b => b.id === editingBoothId.value)
    if (existing) Object.assign(existing, { ...adminBoothForm })
  } else {
    booths.value.push({ id: Date.now(), ...JSON.parse(JSON.stringify(adminBoothForm)) })
  }
  closeAdminBoothForm()
}

function deleteBooth(id) {
  booths.value = booths.value.filter(b => b.id !== id)
  if (editingBoothId.value === id) closeAdminBoothForm()
}

const selectedAdminBooking = ref(null)
const isAdminBookingFormOpen = ref(false)
const adminForm = reactive({
  id: null,
  code: '',
  exhibitor: '',
  booth: '',
  hall: '',
  status: 'Pending',
  amount: 0,
})

function handleNavigate(page) {
  currentPage.value = page
}

function resetAdminForm() {
  selectedAdminBooking.value = null
  Object.assign(adminForm, {
    id: null,
    code: '',
    exhibitor: '',
    booth: '',
    hall: '',
    status: 'Pending',
    amount: 0,
  })
}

function openAdminBookingForm(booking = null) {
  if (booking) {
    selectedAdminBooking.value = booking
    Object.assign(adminForm, booking)
  } else {
    resetAdminForm()
  }
  isAdminBookingFormOpen.value = true
}

function closeAdminBookingForm() {
  isAdminBookingFormOpen.value = false
  resetAdminForm()
}

function saveAdminBooking() {
  if (selectedAdminBooking.value) {
    Object.assign(selectedAdminBooking.value, { ...adminForm })
  } else {
    adminBookings.value.push({ id: Date.now(), ...adminForm })
  }
  closeAdminBookingForm()
}

function editAdminBooking(booking) {
  openAdminBookingForm(booking)
}

function deleteAdminBooking(id) {
  adminBookings.value = adminBookings.value.filter((booking) => booking.id !== id)
  if (selectedAdminBooking.value?.id === id) {
    closeAdminBookingForm()
  }
}

function toggleRequestStatus(id) {
  const request = adminRequests.value.find((item) => item.id === id)
  if (request) {
    request.status = request.status === 'Pending' ? 'Approved' : 'Pending'
  }
}

function deleteAdminRequest(id) {
  adminRequests.value = adminRequests.value.filter((item) => item.id !== id)
}

function selectBoothHandler(booth) {
  selectedBooth.value = booth
  currentPage.value = 'booking-form'
}

function submitBookingHandler(booking) {
  lastBooking.value = booking
  currentPage.value = 'booking-confirmation'
}
</script>
