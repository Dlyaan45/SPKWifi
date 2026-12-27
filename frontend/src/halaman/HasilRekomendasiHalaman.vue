<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import KeadaanHalaman from '../komponen/KeadaanHalaman.vue'
import RincianTopsis from '../komponen/RincianTopsis.vue'
import TabelPeringkat from '../komponen/TabelPeringkat.vue'
import { ambilRiwayat } from '../penyimpanan/riwayatLokal'

const route = useRoute()

const memuat = ref(true)
const detail = ref(null)

const rekomendasiUtama = computed(() => detail.value?.hasil?.[0] || null)

function formatDesimal(angka) {
  return Number(angka ?? 0).toFixed(4).replace('.', ',')
}

function cetakHasil() {
  window.print()
}

function muatDetail() {
  memuat.value = true
  detail.value = ambilRiwayat(route.params.id)
  memuat.value = false
}

onMounted(muatDetail)
</script>

<template>
  <section class="max-w-[1200px] mx-auto px-5 py-12">
    <KeadaanHalaman
      :memuat="memuat"
      galat=""
      :kosong="!detail"
      pesan-kosong="Hasil perhitungan tidak ditemukan di peramban ini."
      @muat-ulang="muatDetail"
    >
      <div v-if="detail" class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
          <div>
            <span class="text-[14px] text-ash-gray">Hasil Perhitungan TOPSIS</span>
            <h1 class="judul-serif text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black mt-1">
              {{ detail.judul }}
            </h1>
          </div>

          <div class="tanpa-cetak flex flex-wrap gap-3">
            <button type="button" class="tombol-pil-garis cursor-pointer" @click="cetakHasil">
              Cetak / Simpan PDF
            </button>
            <RouterLink to="/rekomendasi" class="tombol-pil-isi">
              Hitung Ulang
            </RouterLink>
          </div>
        </div>

        <!-- Satu Kartu Aksen Blush Peach -->
        <div v-if="detail.tidak_dapat_dibedakan" class="kartu-peach p-8">
          <span class="text-[14px] opacity-80">Hasil Perhitungan</span>
          <h2 class="text-[26px] font-medium font-sans mt-1 text-sienna-brown">
            Paket tidak dapat dibedakan
          </h2>
          <p class="text-[16px] mt-2 text-sienna-brown">
            Semua paket yang lolos syarat memiliki nilai kriteria yang identik sehingga nilai preferensi (V) bernilai 0.
          </p>
        </div>

        <div v-else-if="rekomendasiUtama" class="kartu-peach p-8">
          <span class="text-[14px] opacity-80">Rekomendasi Utama</span>
          <h2 class="text-[28px] font-medium font-sans mt-1 text-sienna-brown">
            {{ rekomendasiUtama.nama_provider }} — {{ rekomendasiUtama.nama_paket }}
          </h2>
          <p class="text-[17px] mt-2 text-sienna-brown">
            Kode {{ rekomendasiUtama.kode }} · Nilai Preferensi (V):
            <strong class="font-medium">{{ formatDesimal(rekomendasiUtama.nilai_preferensi) }}</strong>
          </p>
        </div>

        <!-- Tabel Peringkat -->
        <div class="kartu-melayang p-6 sm:p-8">
          <h3 class="text-[20px] font-medium text-ink-black mb-4">Peringkat Paket WiFi</h3>
          <TabelPeringkat :hasil="detail.hasil" />
        </div>

        <!-- Paket Dilewati -->
        <div v-if="detail.paket_dilewati?.length" class="kartu-netral p-6 sm:p-8">
          <h3 class="text-[18px] font-medium text-ink-black mb-3">
            Paket yang Tidak Ikut Dihitung ({{ detail.paket_dilewati.length }})
          </h3>
          <ul class="space-y-2 text-[15px] text-slate-gray">
            <li v-for="p in detail.paket_dilewati" :key="p.kode">
              <strong class="font-medium text-ink-black">{{ p.kode }} ({{ p.nama_provider }} — {{ p.nama_paket }})</strong>:
              {{ p.alasan }}
            </li>
          </ul>
        </div>

        <!-- Rincian TOPSIS -->
        <RincianTopsis :rincian="detail.rincian" :hasil="detail.hasil" />

        <p class="text-[14px] text-slate-gray">
          Catatan: cek jangkauan provider di lokasi usaha Anda sebelum berlangganan.
        </p>
      </div>
    </KeadaanHalaman>
  </section>
</template>
