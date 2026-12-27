<script setup>
import { computed, onMounted, ref } from 'vue'
import api from '../layanan/api'
import { useOtentikasiStore } from '../penyimpanan/otentikasi'

const otentikasi = useOtentikasiStore()
const daftarPaket = ref([])
const daftarKriteria = ref([])
const memuat = ref(true)

const jumlahProvider = computed(() => {
  const unik = new Set(daftarPaket.value.map((p) => p.provider_id))
  return unik.size
})

const paketSorotan = computed(() => daftarPaket.value.slice(0, 4))

onMounted(async () => {
  try {
    const [resPaket, resKriteria] = await Promise.all([
      api.get('/paket-wifi', { params: { aktif: 1 } }),
      api.get('/kriteria', { params: { aktif: 1 } }),
    ])
    daftarPaket.value = resPaket.data.data || []
    daftarKriteria.value = resKriteria.data.data || []
  } catch {
    // Tetap tampilkan beranda meski API belum merespons
  } finally {
    memuat.value = false
  }
})
</script>

<template>
  <div>
    <!-- Hero Editorial -->
    <section class="hero-beranda relative isolate overflow-hidden">
      <div class="relative z-10 max-w-[1200px] mx-auto px-5 pt-14 pb-20 sm:pt-20 sm:pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <div class="lg:col-span-7">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/80 ring-1 ring-[#e9ddd2] text-[13px] text-sienna-brown mb-6">
              <span class="w-2 h-2 rounded-full bg-[#a95e3d] animate-pulse"></span>
              <span>Sistem Pendukung Keputusan · Metode TOPSIS</span>
            </div>

            <h1 class="judul-serif text-[44px] sm:text-[60px] leading-[1.08] tracking-[-0.035em] text-ink-black">
              Temukan WiFi yang <span class="teks-aksen italic">tepat</span> untuk usaha Anda.
            </h1>
            <p class="text-[17px] sm:text-[18px] leading-[1.65] text-slate-gray mt-6 max-w-[560px]">
              Bandingkan paket internet fiber dari provider Indonesia secara objektif — langsung hitung bobot prioritas usaha Anda tanpa perlu login.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4">
              <RouterLink to="/rekomendasi" class="tombol-pil-isi inline-flex items-center gap-2">
                Mulai Hitung <span aria-hidden="true">→</span>
              </RouterLink>
              <RouterLink to="/riwayat" class="tombol-pil-garis">
                Lihat Riwayat
              </RouterLink>
              <RouterLink
                v-if="otentikasi.adalahAdmin"
                to="/admin/provider"
                class="text-[15px] text-ink-black px-2 py-2 hover:underline underline-offset-4"
              >
                Panel Admin →
              </RouterLink>
            </div>
          </div>

          <!-- Floating Product Artifact Collage -->
          <div class="lg:col-span-5 space-y-4">
            <div class="kartu-melayang kartu-katalog p-6 sm:p-7">
              <div class="flex items-center justify-between pb-4 border-b border-[#f0f0f2]">
                <div>
                  <div class="text-[12px] uppercase tracking-[0.12em] text-ash-gray">Pilihan untuk usaha</div>
                  <div class="text-[22px] font-medium text-ink-black mt-1 tabular-nums">
                    {{ memuat ? '...' : `${daftarPaket.length} Paket WiFi` }}
                  </div>
                </div>
                <div class="text-right">
                  <div class="text-[13px] text-ash-gray">Provider</div>
                  <div class="text-[22px] font-medium text-sienna-brown mt-0.5 tabular-nums">
                    {{ memuat ? '...' : jumlahProvider }}
                  </div>
                </div>
              </div>

              <!-- Kurva gestural SVG sesuai DESAIN.md -->
              <div class="my-4 rounded-2xl bg-[#fbf5ef] px-3 py-1">
                <svg viewBox="0 0 320 56" class="w-full h-12 overflow-visible" fill="none">
                  <path
                    d="M4 46 C 48 44, 72 28, 118 32 C 164 36, 198 14, 244 18 C 276 21, 296 8, 316 6"
                    stroke="#5d2a1a"
                    stroke-width="2"
                    stroke-linecap="round"
                  />
                  <circle cx="316" cy="6" r="4" fill="#17191c" />
                </svg>
              </div>

              <div class="space-y-2.5 pt-3 border-t border-[#f5f5f7]">
                <div class="text-[13px] text-ash-gray">Sebagian paket tersedia:</div>
                <div v-if="memuat" class="text-[14px] text-slate-gray">Memuat katalog...</div>
                <div v-else-if="paketSorotan.length === 0" class="text-[14px] text-slate-gray">
                  Katalog paket akan segera tersedia.
                </div>
                <div
                  v-for="paket in paketSorotan"
                  :key="paket.id"
                  class="flex items-center justify-between text-[14px] py-1"
                >
                  <span class="text-ink-black font-medium truncate pr-3">{{ paket.nama_paket }}</span>
                  <span class="text-slate-gray shrink-0">{{ paket.kode }}</span>
                </div>
              </div>
            </div>

            <div class="kartu-netral kartu-kriteria p-4 px-5 flex items-center justify-between text-[14px]">
              <span class="text-slate-gray">Kriteria penilaian aktif</span>
              <span class="font-medium text-sienna-brown tabular-nums">{{ memuat ? '...' : `${daftarKriteria.length} Kriteria` }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section Fog -->
    <section class="bg-fog-white py-20">
      <div class="max-w-[1200px] mx-auto px-5">
        <div class="max-w-[680px]">
          <h2 class="judul-serif text-[36px] sm:text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black">
            Transparan dari matriks keputusan hingga nilai preferensi.
          </h2>
          <p class="text-[17px] text-slate-gray mt-4">
            Setiap perhitungan dapat diaudit langkah demi langkah dan tersimpan otomatis di peramban Anda.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
          <div class="kartu-netral kartu-netral-interaktif p-7">
            <span class="text-[14px] text-ash-gray">01 · Kriteria Terukur</span>
            <h3 class="text-[20px] font-medium text-ink-black mt-3">Biaya & Keuntungan</h3>
            <p class="text-[15px] text-slate-gray mt-2 leading-[1.55]">
              Harga dan biaya pasang dihitung sebagai biaya (makin kecil makin baik), sementara kecepatan, kestabilan, dan layanan sebagai keuntungan.
            </p>
          </div>
          <div class="kartu-netral kartu-netral-interaktif p-7">
            <span class="text-[14px] text-ash-gray">02 · Presisi Penuh</span>
            <h3 class="text-[20px] font-medium text-ink-black mt-3">Tanpa Pembulatan Tengah</h3>
            <p class="text-[15px] text-slate-gray mt-2 leading-[1.55]">
              Normalisasi vektor, matriks terbobot, solusi ideal A+/A-, dan jarak dihitung penuh di server sebelum ditampilkan.
            </p>
          </div>
          <div class="kartu-netral kartu-netral-interaktif p-7">
            <span class="text-[14px] text-ash-gray">03 · Arsip Peramban</span>
            <h3 class="text-[20px] font-medium text-ink-black mt-3">Riwayat Lokal</h3>
            <p class="text-[15px] text-slate-gray mt-2 leading-[1.55]">
              Riwayat perhitungan tersimpan di peramban Anda sehingga tetap dapat dibuka kembali kapan saja tanpa perlu membuat akun.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Single Blush Peach Callout -->
    <section class="max-w-[1200px] mx-auto px-5 pt-20">
      <div class="kartu-peach kartu-ajakan p-8 sm:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="max-w-[680px]">
          <h3 class="text-[24px] font-medium tracking-[-0.01em] text-sienna-brown">
            Catatan Sebelum Berlangganan
          </h3>
          <p class="text-[17px] text-sienna-brown mt-2 leading-[1.5]">
            Hasil perhitungan TOPSIS merupakan rekomendasi berbasis data kriteria. Pelaku UMKM tetap perlu memastikan ketersediaan jaringan provider di lokasi usaha.
          </p>
        </div>
        <RouterLink to="/rekomendasi" class="tombol-pil-isi shrink-0 text-center">
          Cari Rekomendasi
        </RouterLink>
      </div>
    </section>
  </div>
</template>
