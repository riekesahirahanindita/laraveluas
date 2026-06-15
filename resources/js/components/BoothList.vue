<template>
  <div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
      <div>
        <h2 class="text-2xl font-semibold">Cari & Pesan Booth</h2>
        <p class="mt-1 text-slate-600">Pilih booth yang tersedia untuk pameran Anda</p>
      </div>
      <button 
        @click="$emit('navigate', 'exhibitor-dashboard')"
        class="px-4 py-2 rounded-full bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800"
      >
        ← Kembali ke Dashboard
      </button>
    </div>

    <!-- Filter -->
    <div class="rounded-lg border bg-white p-6">
      <h3 class="font-semibold mb-4">Filter Booth</h3>
      <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div>
          <label class="block text-sm font-medium text-slate-700">Lokasi</label>
          <select v-model="filters.location" class="mt-2 w-full rounded border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Lokasi</option>
            <option value="Hall A">Hall A</option>
            <option value="Hall B">Hall B</option>
            <option value="Hall C">Hall C</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700">Tipe Booth</label>
          <select v-model="filters.type" class="mt-2 w-full rounded border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Tipe</option>
            <option value="Standard">Standard</option>
            <option value="Premium">Premium</option>
            <option value="Deluxe">Deluxe</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700">Status</label>
          <select v-model="filters.status" class="mt-2 w-full rounded border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="Available">Tersedia</option>
            <option value="Reserved">Dipesan</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Grid Booth -->
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
      <div
        v-for="booth in filteredBooths"
        :key="booth.id"
        class="rounded-lg border bg-white p-6 hover:shadow-lg transition"
      >
        <div class="flex items-start justify-between mb-4">
          <div>
            <h3 class="text-lg font-semibold">{{ booth.boothNumber }}</h3>
            <p class="text-sm text-slate-600">{{ booth.type }} • {{ booth.size }}</p>
          </div>
          <span :class="statusBadgeClass(booth.status)">
            {{ statusLabel(booth.status) }}
          </span>
        </div>

        <div class="space-y-2 mb-4 text-sm text-slate-600">
          <p><strong>Lokasi:</strong> {{ booth.location }}</p>
          <p><strong>Harga:</strong> Rp {{ formatPrice(booth.price) }}</p>
        </div>

        <button
          v-if="booth.status === 'Available'"
          @click="selectBooth(booth)"
          class="w-full rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-amber-300"
        >
          Pesan Booth Ini
        </button>
        <button
          v-else
          disabled
          class="w-full rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-500 cursor-not-allowed"
        >
          Tidak Tersedia
        </button>
      </div>
    </div>

    <!-- Booth Info -->
    <div class="rounded-lg border bg-slate-50 p-6">
      <h3 class="font-semibold mb-3">Info Pemesanan</h3>
      <ul class="space-y-2 text-sm text-slate-600">
        <li>✓ Pemesanan akan berstatus <strong>Pending</strong> dan menunggu approval dari organizer</li>
        <li>✓ Invoice akan otomatis diterbitkan dengan format <strong>INV-[TAHUN]-[NOMOR]</strong></li>
        <li>✓ Anda akan menerima notifikasi WhatsApp setiap ada update status booking</li>
        <li>✓ Pembayaran dapat dilakukan melalui Midtrans setelah booking disetujui</li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const emit = defineEmits(['navigate', 'select-booth'])
const props = defineProps({
  booths: { type: Array, default: () => [] },
})

const filters = ref({
  location: '',
  type: '',
  status: '',
})

const filteredBooths = computed(() => {
  return (props.booths || []).filter(booth => {
    if (filters.value.location && booth.location !== filters.value.location) return false
    if (filters.value.type && booth.type !== filters.value.type) return false
    if (filters.value.status && booth.status !== filters.value.status) return false
    return true
  })
})

function selectBooth(booth) {
  emit('select-booth', booth)
}

function statusLabel(status) {
  return status === 'Available' ? 'Tersedia' : 'Dipesan'
}

function statusBadgeClass(status) {
  return status === 'Available'
    ? 'rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold uppercase text-emerald-700'
    : 'rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold uppercase text-orange-700'
}

function formatPrice(price) {
  return price.toLocaleString('id-ID')
}
</script>
