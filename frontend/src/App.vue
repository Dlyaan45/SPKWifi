<script setup>
import BilahNavigasi from './komponen/BilahNavigasi.vue'
</script>

<template>
  <div class="min-h-screen flex flex-col bg-paper-white text-ink-black">
    <BilahNavigasi />
    <main class="flex-1">
      <RouterView />
    </main>
    <footer class="tanpa-cetak border-t border-mist-gray py-10 mt-20">
      <div class="max-w-[1200px] mx-auto px-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-[14px] text-slate-gray">
        <span>SPK Pemilihan Provider WiFi untuk UMKM · Metode TOPSIS</span>
        <span>Hasil merupakan rekomendasi; periksa jangkauan lokasi sebelum berlangganan.</span>
      </div>
      <div class="max-w-[1200px] mx-auto px-5 mt-5 flex justify-end">
        <RouterLink
          to="/masuk"
          class="text-[12px] text-slate-gray/70 transition-colors hover:text-ink-black focus-visible:text-ink-black"
        >
          Masuk Admin
        </RouterLink>
      </div>
    </footer>
  </div>
</template>
