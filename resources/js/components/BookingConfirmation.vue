<template>
  <div class="space-y-6">
    <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-6 text-center">
      <div class="text-4xl mb-3">✓</div>
      <h2 class="text-2xl font-semibold text-emerald-900">Booking Berhasil Dibuat</h2>
      <p class="mt-2 text-emerald-800">Booth Anda sedang menunggu persetujuan dari organizer pameran</p>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
      <!-- Booking Details -->
      <div class="rounded-lg border bg-white p-6">
        <h3 class="font-semibold mb-4">Detail Booking</h3>
        <div class="space-y-3 text-sm">
          <div class="flex justify-between py-2 border-b">
            <span class="text-slate-600">Booking Code</span>
            <span class="font-semibold text-amber-600">{{ bookingCode }}</span>
          </div>
          <div class="flex justify-between py-2 border-b">
            <span class="text-slate-600">Booth</span>
            <span class="font-medium">{{ booking.booth.boothNumber }} ({{ booking.booth.type }})</span>
          </div>
          <div class="flex justify-between py-2 border-b">
            <span class="text-slate-600">Ukuran</span>
            <span class="font-medium">{{ booking.booth.size }}</span>
          </div>
          <div class="flex justify-between py-2 border-b">
            <span class="text-slate-600">Lokasi</span>
            <span class="font-medium">{{ booking.booth.location }}</span>
          </div>
          <div class="flex justify-between py-2 border-b">
            <span class="text-slate-600">Status</span>
            <span class="inline-flex items-center rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
              PENDING
            </span>
          </div>
          <div class="flex justify-between py-2">
            <span class="text-slate-600">Tanggal Booking</span>
            <span class="font-medium">{{ formatDate(new Date()) }}</span>
          </div>
        </div>
      </div>

      <!-- Perusahaan -->
      <div class="rounded-lg border bg-white p-6">
        <h3 class="font-semibold mb-4">Data Perusahaan</h3>
        <div class="space-y-3 text-sm">
          <div class="py-2 border-b">
            <p class="text-slate-600 mb-1">Nama Perusahaan</p>
            <p class="font-medium">{{ booking.exhibitor.companyName }}</p>
          </div>
          <div class="py-2 border-b">
            <p class="text-slate-600 mb-1">PIC</p>
            <p class="font-medium">{{ booking.exhibitor.picName }}</p>
          </div>
          <div class="py-2 border-b">
            <p class="text-slate-600 mb-1">Email</p>
            <p class="font-medium">{{ booking.exhibitor.email }}</p>
          </div>
          <div class="py-2">
            <p class="text-slate-600 mb-1">Telepon</p>
            <p class="font-medium">{{ booking.exhibitor.phone }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Harga -->
    <div class="rounded-lg border bg-amber-50 p-6">
      <div class="flex justify-between items-center">
        <div>
          <p class="text-slate-600 mb-1">Harga Booth {{ booking.booth.boothNumber }}</p>
          <p class="text-3xl font-semibold text-amber-600">Rp {{ formatPrice(booking.booth.price) }}</p>
        </div>
        <div class="text-right">
          <p class="text-sm text-slate-600 mb-2">Invoice akan diterbitkan setelah approval</p>
          <p class="text-xs text-slate-500">Format: INV-2026-XXX</p>
        </div>
      </div>
    </div>

    <!-- Timeline -->
    <div class="rounded-lg border bg-white p-6">
      <h3 class="font-semibold mb-4">Alur Selanjutnya</h3>
      <div class="space-y-4">
        <div class="flex gap-4">
          <div class="flex flex-col items-center">
            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-semibold">
              1
            </div>
            <div class="w-0.5 h-12 bg-slate-200 my-2"></div>
          </div>
          <div>
            <p class="font-semibold text-sm">Booking Diproses</p>
            <p class="text-xs text-slate-600 mt-1">Organizer akan mereview permintaan booking Anda dalam 1-2 hari kerja</p>
          </div>
        </div>

        <div class="flex gap-4">
          <div class="flex flex-col items-center">
            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-semibold">
              2
            </div>
            <div class="w-0.5 h-12 bg-slate-200 my-2"></div>
          </div>
          <div>
            <p class="font-semibold text-sm">Invoice Diterbitkan</p>
            <p class="text-xs text-slate-600 mt-1">Setelah disetujui, invoice akan dikirim ke email Anda beserta link pembayaran</p>
          </div>
        </div>

        <div class="flex gap-4">
          <div class="flex flex-col items-center">
            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-semibold">
              3
            </div>
            <div class="w-0.5 h-12 bg-slate-200 my-2"></div>
          </div>
          <div>
            <p class="font-semibold text-sm">Pembayaran</p>
            <p class="text-xs text-slate-600 mt-1">Lakukan pembayaran melalui Midtrans untuk mengkonfirmasi booth</p>
          </div>
        </div>

        <div class="flex gap-4">
          <div class="flex flex-col items-center">
            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-semibold">
              4
            </div>
          </div>
          <div>
            <p class="font-semibold text-sm">Booking Confirmed</p>
            <p class="text-xs text-slate-600 mt-1">Booth Anda sudah terkunci dan siap digunakan untuk pameran</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Notifikasi -->
    <div class="rounded-lg bg-blue-50 border border-blue-200 p-6">
      <h3 class="font-semibold text-blue-900 mb-3">📱 Notifikasi WhatsApp</h3>
      <p class="text-sm text-blue-800">
        Anda akan menerima notifikasi WhatsApp untuk setiap update status booking dan invoice di nomor {{ booking.exhibitor.phone }}
      </p>
    </div>

    <!-- Actions -->
    <div class="flex gap-3 justify-center">
      <button
        @click="$emit('continue-booking')"
        class="px-6 py-3 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800"
      >
        Pesan Booth Lainnya
      </button>
      <button
        @click="$emit('go-dashboard')"
        class="px-6 py-3 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50"
      >
        Lihat Dashboard
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  booking: Object,
})

const emit = defineEmits(['continue-booking', 'go-dashboard'])

const bookingCode = computed(() => {
  const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'
  let code = 'BC-2026-'
  for (let i = 0; i < 3; i++) {
    code += chars.charAt(Math.floor(Math.random() * chars.length))
  }
  return code
})

function formatPrice(price) {
  return price.toLocaleString('id-ID')
}

function formatDate(date) {
  return new Intl.DateTimeFormat('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  }).format(date)
}
</script>
