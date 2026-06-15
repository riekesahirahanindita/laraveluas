<template>
  <div class="space-y-6">
    <div class="flex items-center gap-4">
      <button
        @click="$emit('back')"
        class="text-2xl"
      >
        ← 
      </button>
      <div>
        <h2 class="text-2xl font-semibold">Pesan Booth {{ selectedBooth.boothNumber }}</h2>
        <p class="mt-1 text-slate-600">{{ selectedBooth.type }} • {{ selectedBooth.size }} • {{ selectedBooth.location }}</p>
      </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
      <!-- Form -->
      <div class="lg:col-span-2">
        <form @submit.prevent="submitBooking" class="rounded-lg border bg-white p-6 space-y-4">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Nama Perusahaan</label>
            <input
              v-model="formData.companyName"
              type="text"
              required
              class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
              placeholder="PT Solusi Pameran"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Email Perusahaan</label>
            <input
              v-model="formData.email"
              type="email"
              required
              class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
              placeholder="info@perusahaan.com"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Nama PIC (Person In Charge)</label>
            <input
              v-model="formData.picName"
              type="text"
              required
              class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
              placeholder="Budi Santoso"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Telepon</label>
            <input
              v-model="formData.phone"
              type="tel"
              required
              class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
              placeholder="+62 812 3456 7890"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Industri</label>
            <select
              v-model="formData.industry"
              required
              class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
            >
              <option value="">Pilih Industri</option>
              <option value="Technology">Teknologi</option>
              <option value="Manufacturing">Manufaktur</option>
              <option value="Trading">Perdagangan</option>
              <option value="Services">Layanan</option>
              <option value="Other">Lainnya</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Profil Perusahaan</label>
            <textarea
              v-model="formData.profile"
              rows="4"
              class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
              placeholder="Jelaskan tentang perusahaan Anda..."
            ></textarea>
          </div>

          <div class="pt-4 flex gap-3">
            <button
              type="button"
              @click="$emit('back')"
              class="flex-1 rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            >
              Batal
            </button>
            <button
              type="submit"
              class="flex-1 rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-amber-300"
            >
              Lanjut ke Konfirmasi
            </button>
          </div>
        </form>
      </div>

      <!-- Ringkasan -->
      <div>
        <div class="rounded-lg border bg-white p-6 sticky top-6">
          <h3 class="font-semibold mb-4">Ringkasan Pesanan</h3>
          <div class="space-y-3 text-sm">
            <div class="flex justify-between">
              <span class="text-slate-600">Booth</span>
              <span class="font-medium">{{ selectedBooth.boothNumber }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-slate-600">Tipe</span>
              <span class="font-medium">{{ selectedBooth.type }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-slate-600">Ukuran</span>
              <span class="font-medium">{{ selectedBooth.size }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-slate-600">Lokasi</span>
              <span class="font-medium">{{ selectedBooth.location }}</span>
            </div>
            <div class="border-t pt-3 flex justify-between font-semibold">
              <span>Total Harga</span>
              <span class="text-amber-600">Rp {{ formatPrice(selectedBooth.price) }}</span>
            </div>
          </div>

          <div class="mt-6 rounded-lg bg-slate-50 p-4">
            <p class="text-xs text-slate-600 mb-2"><strong>Status Booking:</strong></p>
            <p class="text-xs text-slate-600">Akan berstatus <strong>Pending</strong> setelah disubmit</p>
            <p class="text-xs text-slate-600 mt-2">Organizer akan mereview dalam 1-2 hari kerja</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps({
  booth: Object,
})

const emit = defineEmits(['back', 'submit'])

const selectedBooth = ref(props.booth)

const formData = ref({
  companyName: '',
  email: '',
  picName: '',
  phone: '',
  industry: '',
  profile: '',
})

function submitBooking() {
  emit('submit', {
    booth: selectedBooth.value,
    exhibitor: formData.value,
  })
}

function formatPrice(price) {
  return price.toLocaleString('id-ID')
}
</script>
