<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useOtentikasiStore } from '../penyimpanan/otentikasi'

const route = useRoute()
const router = useRouter()
const otentikasi = useOtentikasiStore()
const menuTerbuka = ref(false)

function kelasTautan(jalur) {
  const aktif = route.path === jalur || (jalur !== '/' && route.path.startsWith(jalur))
  return aktif
    ? 'text-ink-black bg-mist-gray font-medium'
    : 'text-slate-gray hover:text-ink-black hover:bg-fog-white transition-colors'
}

async function prosesKeluar() {
  await otentikasi.keluar()
  menuTerbuka.value = false
  router.push('/masuk')
}
</script>

<template>
  <header class="tanpa-cetak sticky top-0 z-30 w-full bg-paper-white/90 backdrop-blur-md border-b border-[#f0f0f2]">
    <div class="max-w-[1200px] mx-auto px-5 py-4 flex items-center justify-between gap-4">
      <RouterLink to="/" class="flex items-center gap-2.5 text-ink-black no-underline group">
        <span class="w-8 h-8 rounded-full bg-ink-black text-paper-white flex items-center justify-center text-[13px] font-medium transition-transform group-hover:scale-105">
          W
        </span>
        <span class="text-[17px] font-medium tracking-[-0.01em]">WiFi UMKM</span>
      </RouterLink>

      <nav class="hidden md:flex items-center gap-1 text-[14px]" aria-label="Navigasi utama">
        <RouterLink to="/" :class="kelasTautan('/')" class="rounded-full px-4 py-2">Beranda</RouterLink>
        <RouterLink to="/rekomendasi" :class="kelasTautan('/rekomendasi')" class="rounded-full px-4 py-2">Cari Rekomendasi</RouterLink>
        <RouterLink to="/riwayat" :class="kelasTautan('/riwayat')" class="rounded-full px-4 py-2">Riwayat</RouterLink>
        <template v-if="otentikasi.adalahAdmin">
          <RouterLink to="/admin/provider" :class="kelasTautan('/admin/provider')" class="rounded-full px-4 py-2">Provider</RouterLink>
          <RouterLink to="/admin/paket" :class="kelasTautan('/admin/paket')" class="rounded-full px-4 py-2">Paket WiFi</RouterLink>
          <RouterLink to="/admin/kriteria" :class="kelasTautan('/admin/kriteria')" class="rounded-full px-4 py-2">Kriteria</RouterLink>
          <RouterLink to="/admin/penilaian" :class="kelasTautan('/admin/penilaian')" class="rounded-full px-4 py-2">Penilaian</RouterLink>
        </template>
      </nav>

      <div class="hidden md:flex items-center gap-3">
        <template v-if="otentikasi.sudahMasuk">
          <span class="text-[14px] text-slate-gray">
            {{ otentikasi.pengguna?.nama }}
            <span class="text-ash-gray">(Admin)</span>
          </span>
          <button type="button" @click="prosesKeluar" class="tombol-pil-garis text-[14px] py-2 px-4 cursor-pointer">
            Keluar
          </button>
        </template>
      </div>

      <button
        type="button"
        class="md:hidden tombol-pil-garis text-[14px] px-4 py-1.5"
        @click="menuTerbuka = !menuTerbuka"
        :aria-expanded="menuTerbuka"
        aria-controls="menu-seluler"
      >
        {{ menuTerbuka ? 'Tutup' : 'Menu' }}
      </button>
    </div>

    <div v-if="menuTerbuka" id="menu-seluler" class="md:hidden max-w-[1200px] mx-auto px-5 pb-5">
      <div class="kartu-netral p-5 flex flex-col gap-3 text-[16px]">
        <RouterLink to="/" @click="menuTerbuka = false" class="py-1">Beranda</RouterLink>
        <RouterLink to="/rekomendasi" @click="menuTerbuka = false" class="py-1">Cari Rekomendasi</RouterLink>
        <RouterLink to="/riwayat" @click="menuTerbuka = false" class="py-1">Riwayat</RouterLink>
        <template v-if="otentikasi.adalahAdmin">
          <RouterLink to="/admin/provider" @click="menuTerbuka = false" class="py-1">Kelola Provider</RouterLink>
          <RouterLink to="/admin/paket" @click="menuTerbuka = false" class="py-1">Kelola Paket</RouterLink>
          <RouterLink to="/admin/kriteria" @click="menuTerbuka = false" class="py-1">Kelola Kriteria</RouterLink>
          <RouterLink to="/admin/penilaian" @click="menuTerbuka = false" class="py-1">Penilaian</RouterLink>
        </template>
        <div v-if="otentikasi.sudahMasuk" class="pt-3 border-t border-[#e5e5e7] flex flex-wrap gap-3">
          <button type="button" @click="prosesKeluar" class="tombol-pil-garis">Keluar</button>
        </div>
      </div>
    </div>
  </header>
</template>
