<script setup>
defineProps({
  memuat: { type: Boolean, default: false },
  galat: { type: String, default: '' },
  kosong: { type: Boolean, default: false },
  pesanKosong: { type: String, default: 'Belum ada data tersedia.' },
})

defineEmits(['muatUlang'])
</script>

<template>
  <div v-if="memuat" class="kartu-netral p-8 text-center text-slate-gray text-[16px]">
    Memuat data...
  </div>

  <div v-else-if="galat" class="kartu-peach p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <p class="text-[16px] text-sienna-brown">{{ galat }}</p>
    <button type="button" class="tombol-pil-garis border-sienna-brown text-sienna-brown shrink-0" @click="$emit('muatUlang')">
      Coba lagi
    </button>
  </div>

  <div v-else-if="kosong" class="kartu-netral p-8 text-center text-slate-gray text-[16px]">
    {{ pesanKosong }}
  </div>

  <slot v-else />
</template>
