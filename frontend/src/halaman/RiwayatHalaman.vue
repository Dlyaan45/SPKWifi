<script setup>
import { onMounted, ref } from 'vue'
import KeadaanHalaman from '../komponen/KeadaanHalaman.vue'
import { daftarRiwayat, hapusRiwayat } from '../penyimpanan/riwayatLokal'

const memuat = ref(true)
const daftar = ref([])

function formatTanggal(iso) {
  if (!iso) return '-'
  return new Date(iso).toLocaleString('id-ID', {
    dateStyle: 'medium',
    timeStyle: 'short',
  })
}

function formatDesimal(angka) {
  return Number(angka ?? 0).toFixed(4).replace('.', ',')
}

function muatData() {
  memuat.value = true
  daftar.value = daftarRiwayat()
  memuat.value = false
}

function hapusItem(id) {
  if (!window.confirm('Hapus riwayat perhitungan ini dari peramban?')) return
  daftar.value = hapusRiwayat(id)
}

onMounted(muatData)
</script>

<template>
  <section class="max-w-[1200px] mx-auto px-5 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
      <div>
        <span class="text-[14px] text-ash-gray">Tersimpan di Peramban (localStorage)</span>
        <h1 class="judul-serif text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black mt-1">
          Riwayat Rekomendasi
        </h1>
      </div>
      <RouterLink to="/rekomendasi" class="tombol-pil-isi">
        Hitung Rekomendasi Baru
      </RouterLink>
    </div>

    <KeadaanHalaman
      :memuat="memuat"
      galat=""
      :kosong="daftar.length === 0"
      pesan-kosong="Belum ada riwayat perhitungan di peramban ini. Mulai cari rekomendasi paket WiFi pertama Anda."
      @muat-ulang="muatData"
    >
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div v-for="item in daftar" :key="item.id_riwayat" class="kartu-netral p-6 sm:p-7 flex flex-col justify-between gap-5">
          <div>
            <div class="flex items-center justify-between text-[13px] text-ash-gray">
              <span>{{ formatTanggal(item.dibuat_pada) }}</span>
              <span>{{ item.hasil?.length || 0 }} paket dihitung</span>
            </div>
            <h3 class="text-[20px] font-medium text-ink-black mt-2">
              {{ item.judul }}
            </h3>
            <p v-if="item.hasil?.[0]" class="text-[15px] text-slate-gray mt-2">
              Terbaik: <strong class="font-medium text-ink-black">{{ item.hasil[0].nama_provider }}</strong>
              ({{ item.hasil[0].nama_paket }}) · V = {{ formatDesimal(item.hasil[0].nilai_preferensi) }}
            </p>
          </div>

          <div class="flex items-center gap-3 pt-2">
            <RouterLink :to="`/hasil/${item.id_riwayat}`" class="tombol-pil-isi text-[14px] py-2 px-4">
              Lihat Rincian
            </RouterLink>
            <button
              type="button"
              class="tombol-pil-garis text-[14px] py-2 px-4 cursor-pointer"
              @click="hapusItem(item.id_riwayat)"
            >
              Hapus
            </button>
          </div>
        </div>
      </div>
    </KeadaanHalaman>
  </section>
</template>
