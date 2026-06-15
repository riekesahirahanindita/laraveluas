<template>
  <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
    <p class="text-sm uppercase tracking-[0.24em] text-slate-500">{{ label }}</p>
    <p class="mt-4 text-3xl font-semibold text-slate-950">{{ value }}</p>
    <p v-if="detail" class="mt-2 text-sm text-slate-500">{{ detail }}</p>
  </div>
</template>

<script setup>
const props = defineProps({
  label: { type: String, required: true },
  value: { type: [String, Number], required: true },
  detail: { type: String, default: '' },
})
</script>
