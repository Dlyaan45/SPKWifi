<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import KeadaanHalaman from '../komponen/KeadaanHalaman.vue'
import api, { ambilPesanGalat } from '../layanan/api'
import { simpanRiwayat } from '../penyimpanan/riwayatLokal'

const router = useRouter()

const memuatData = ref(true)
const galatMuat = ref('')
const daftarKriteria = ref([])

const judul = ref('')
const anggaranMaksimum = ref('')
const kecepatanMinimum = ref('')
const bobot = reactive({})

const sedangMenghitung = ref(false)
const galatHitung = ref('')

const warnaSegmen = ['#17191c', '#5d2a1a', '#777b86', '#a3a6af', '#d4d4d8']

const totalBobot = computed(() => {
  return daftarKriteria.value.reduce((acc, k) => acc + Number(bobot[k.kode] || 0), 0)
})

const totalTepatSeratus = computed(() => Math.abs(totalBobot.value - 100) <= 0.01)

function keteranganJenis(jenis) {
  return jenis === 'keuntungan'
    ? 'Keuntungan (makin besar makin baik)'
    : 'Biaya (makin kecil makin baik)'
}

function pakaiBobotBawaan() {
  for (const k of daftarKriteria.value) {
    bobot[k.kode] = Math.round(Number(k.bobot_bawaan) * 100)
  }
}

function terapkanPreset(preset) {
  for (const k of daftarKriteria.value) {
    if (preset[k.kode] !== undefined) {
      bobot[k.kode] = preset[k.kode]
    }
  }
}

async function muatKriteria() {
  memuatData.value = true
  galatMuat.value = ''
  try {
    const { data } = await api.get('/kriteria', { params: { aktif: 1 } })
    daftarKriteria.value = data.data || []
    pakaiBobotBawaan()
  } catch (e) {
    galatMuat.value = ambilPesanGalat(e, 'Gagal memuat daftar kriteria.')
  } finally {
    memuatData.value = false
  }
}

async function kirimPerhitungan() {
  if (!totalTepatSeratus.value) return
  galatHitung.value = ''
  sedangMenghitung.value = true

  try {
    const payload = {
      judul: judul.value || null,
      bobot: { ...bobot },
      anggaran_maksimum: anggaranMaksimum.value === '' ? null : Number(anggaranMaksimum.value),
      kecepatan_minimum: kecepatanMinimum.value === '' ? null : Number(kecepatanMinimum.value),
    }
    const { data } = await api.post('/rekomendasi', payload)
    simpanRiwayat(data)
    router.push(`/hasil/${data.id_riwayat}`)
  } catch (e) {
    galatHitung.value = ambilPesanGalat(e, 'Perhitungan TOPSIS gagal dilakukan.')
  } finally {
    sedangMenghitung.value = false
  }
}

onMounted(muatKriteria)
</script>

<template>
  <section class="max-w-[960px] mx-auto px-5 py-12">
    <div class="mb-10">
      <span class="text-[14px] text-ash-gray">Tanpa Login · Langkah Cepat</span>
      <h1 class="judul-serif text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black mt-2">
        Cari Rekomendasi WiFi
      </h1>
      <p class="text-[17px] text-slate-gray mt-2">
        Tentukan syarat awal (opsional) dan atur bobot kepentingan kriteria hingga totalnya tepat 100%.
      </p>
    </div>

    <KeadaanHalaman
      :memuat="memuatData"
      :galat="galatMuat"
      :kosong="daftarKriteria.length < 2"
      pesan-kosong="Belum cukup kriteria aktif untuk melakukan perhitungan (minimal 2 kriteria)."
      @muat-ulang="muatKriteria"
    >
      <form class="space-y-8" @submit.prevent="kirimPerhitungan">
        <div class="kartu-netral p-6 sm:p-8 space-y-6">
          <div>
            <label class="block text-[14px] text-ink-black mb-2">Judul Perhitungan (Opsional)</label>
            <input
              v-model="judul"
              type="text"
              maxlength="150"
              placeholder="Contoh: WiFi warung kopi"
              class="input-editorial"
            />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-[14px] text-ink-black mb-2">Anggaran Maksimum / Bulan (Rp)</label>
              <input
                v-model="anggaranMaksimum"
                type="number"
                min="0"
                step="1000"
                placeholder="Kosongkan jika bebas"
                class="input-editorial"
              />
            </div>
            <div>
              <label class="block text-[14px] text-ink-black mb-2">Kecepatan Minimum (Mbps)</label>
              <input
                v-model="kecepatanMinimum"
                type="number"
                min="0"
                step="1"
                placeholder="Kosongkan jika bebas"
                class="input-editorial"
              />
            </div>
          </div>
        </div>

        <div class="kartu-netral p-6 sm:p-8">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
              <h2 class="text-[22px] font-medium text-ink-black font-sans">Seberapa penting setiap kriteria?</h2>
              <p class="text-[14px] text-slate-gray mt-1">
                Geser atau pilih preset cepat. Total bobot harus tepat 100%.
              </p>
            </div>
            <div class="flex flex-wrap gap-2">
              <button type="button" class="tombol-pil-garis text-[13px] py-1.5 px-3.5 cursor-pointer" @click="pakaiBobotBawaan">
                Bawaan
              </button>
              <button
                type="button"
                class="tombol-pil-garis text-[13px] py-1.5 px-3.5 cursor-pointer"
                @click="terapkanPreset({ C1: 45, C2: 20, C3: 15, C4: 15, C5: 5 })"
              >
                Hemat Biaya
              </button>
              <button
                type="button"
                class="tombol-pil-garis text-[13px] py-1.5 px-3.5 cursor-pointer"
                @click="terapkanPreset({ C1: 15, C2: 40, C3: 30, C4: 5, C5: 10 })"
              >
                Kecepatan & Stabil
              </button>
            </div>
          </div>

          <!-- Pita proporsi bobot -->
          <div class="w-full h-2.5 rounded-full bg-[#e4e4e7] overflow-hidden flex mb-6">
            <div
              v-for="(k, indeks) in daftarKriteria"
              :key="k.id"
              class="h-full transition-all duration-200"
              :style="{
                width: `${Math.max(0, Math.min(100, Number(bobot[k.kode] || 0)))}%`,
                backgroundColor: warnaSegmen[indeks % warnaSegmen.length],
              }"
              :title="`${k.kode}: ${bobot[k.kode] || 0}%`"
            />
          </div>

          <div class="space-y-4">
            <div
              v-for="(k, indeks) in daftarKriteria"
              :key="k.id"
              class="bg-paper-white rounded-[20px] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border border-[#ececee]"
            >
              <div class="min-w-[220px] flex items-start gap-3">
                <span
                  class="w-2.5 h-2.5 rounded-full mt-2 shrink-0"
                  :style="{ backgroundColor: warnaSegmen[indeks % warnaSegmen.length] }"
                />
                <div>
                  <div class="text-[16px] font-medium text-ink-black">
                    {{ k.kode }} — {{ k.nama }}
                  </div>
                  <div class="text-[13px] text-slate-gray mt-0.5">
                    {{ keteranganJenis(k.jenis) }} · Satuan: {{ k.satuan }}
                  </div>
                </div>
              </div>

              <div class="flex items-center gap-4 flex-1 max-w-[360px]">
                <input
                  v-model.number="bobot[k.kode]"
                  type="range"
                  min="0"
                  max="100"
                  step="1"
                  class="w-full slider-editorial"
                />
                <div class="flex items-center gap-1.5 shrink-0">
                  <input
                    v-model.number="bobot[k.kode]"
                    type="number"
                    min="0"
                    max="100"
                    class="w-20 input-editorial py-2 px-3 text-right tabular-nums"
                  />
                  <span class="text-[15px] text-slate-gray">%</span>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-6 pt-6 border-t border-[#e5e5e7] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-[16px]">
              Total Bobot:
              <span
                class="font-medium tabular-nums ml-1"
                :class="totalTepatSeratus ? 'text-ink-black' : 'text-sienna-brown'"
              >
                {{ totalBobot }}% {{ totalTepatSeratus ? '✔' : '(harus 100%)' }}
              </span>
            </div>

            <button
              type="submit"
              :disabled="!totalTepatSeratus || sedangMenghitung"
              class="tombol-pil-isi cursor-pointer"
            >
              {{ sedangMenghitung ? 'Menghitung...' : 'Hitung Rekomendasi' }}
            </button>
          </div>
        </div>

        <div v-if="galatHitung" class="kartu-peach p-5 text-[15px]">
          {{ galatHitung }}
        </div>
      </form>
    </KeadaanHalaman>
  </section>
</template>
