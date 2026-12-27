<script setup>
import { onMounted, reactive, ref } from 'vue'
import KeadaanHalaman from '../komponen/KeadaanHalaman.vue'
import api, { ambilPesanGalat } from '../layanan/api'

const memuat = ref(true)
const galat = ref('')
const pesanSukses = ref('')
const daftarKriteria = ref([])
const daftarBaris = ref([])
const isian = reactive({})
const menyimpanId = ref(null)

async function muatMatriks() {
  memuat.value = true
  galat.value = ''
  try {
    const { data } = await api.get('/penilaian')
    daftarKriteria.value = data.kriteria || []
    daftarBaris.value = data.matriks || []

    for (const baris of daftarBaris.value) {
      const nilaiMap = {}
      let sumber = ''
      for (const k of daftarKriteria.value) {
        const sel = baris.nilai[k.kode]
        nilaiMap[k.kode] = sel ? sel.nilai : ''
        if (!sumber && sel?.sumber_data) {
          sumber = sel.sumber_data
        }
      }
      isian[baris.paket_wifi_id] = {
        nilai: nilaiMap,
        sumber_data: sumber || '',
      }
    }
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Gagal memuat matriks penilaian.')
  } finally {
    memuat.value = false
  }
}

async function simpanBaris(baris) {
  pesanSukses.value = ''
  galat.value = ''
  menyimpanId.value = baris.paket_wifi_id

  try {
    const dataBaris = isian[baris.paket_wifi_id]
    const nilaiBersih = {}
    for (const k of daftarKriteria.value) {
      const v = dataBaris.nilai[k.kode]
      nilaiBersih[k.kode] = v === '' || v === null ? null : Number(v)
    }

    const { data } = await api.put(`/paket-wifi/${baris.paket_wifi_id}/penilaian`, {
      nilai: nilaiBersih,
      sumber_data: dataBaris.sumber_data || null,
    })
    pesanSukses.value = data.pesan
  } catch (e) {
    galat.value = ambilPesanGalat(e, `Gagal menyimpan penilaian paket ${baris.kode}.`)
  } finally {
    menyimpanId.value = null
  }
}

onMounted(muatMatriks)
</script>

<template>
  <section class="max-w-[1200px] mx-auto px-5 py-12 space-y-8">
    <div>
      <span class="text-[14px] text-ash-gray">Administrasi</span>
      <h1 class="judul-serif text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black mt-1">
        Penilaian Matriks Keputusan
      </h1>
      <p class="text-[16px] text-slate-gray mt-2">
        Isi nilai setiap paket aktif berdasarkan kriteria aktif. Nilai tidak boleh negatif.
      </p>
    </div>

    <div v-if="pesanSukses" class="kartu-peach p-4 text-[15px]">
      {{ pesanSukses }}
    </div>

    <KeadaanHalaman
      :memuat="memuat"
      :galat="galat"
      :kosong="daftarBaris.length === 0 || daftarKriteria.length === 0"
      pesan-kosong="Pastikan terdapat paket WiFi aktif dan kriteria aktif terlebih dahulu."
      @muat-ulang="muatMatriks"
    >
      <div class="kartu-melayang p-6 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[780px] text-[14px]">
          <thead>
            <tr class="border-b border-[#ececee] text-[13px] text-ash-gray">
              <th class="py-3 pr-4 font-normal">Paket</th>
              <th v-for="k in daftarKriteria" :key="k.id" class="py-3 pr-3 font-normal">
                <div>{{ k.kode }} — {{ k.nama }}</div>
                <div class="text-[12px] text-smoke-gray">{{ k.satuan }}</div>
              </th>
              <th class="py-3 pr-3 font-normal">Sumber Data</th>
              <th class="py-3 font-normal text-right">Simpan</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="baris in daftarBaris" :key="baris.paket_wifi_id" class="border-b border-[#f4f4f5]">
              <td class="py-3.5 pr-4 whitespace-nowrap">
                <div class="font-medium text-ink-black">{{ baris.kode }} — {{ baris.nama_provider }}</div>
                <div class="text-[12px] text-slate-gray">{{ baris.nama_paket }}</div>
              </td>
              <td v-for="k in daftarKriteria" :key="k.id" class="py-3.5 pr-3">
                <input
                  v-model="isian[baris.paket_wifi_id].nilai[k.kode]"
                  type="number"
                  min="0"
                  step="any"
                  class="w-28 input-editorial py-1.5 px-2.5 text-right tabular-nums"
                />
              </td>
              <td class="py-3.5 pr-3">
                <input
                  v-model="isian[baris.paket_wifi_id].sumber_data"
                  type="text"
                  placeholder="Sumber"
                  class="w-36 input-editorial py-1.5 px-2.5"
                />
              </td>
              <td class="py-3.5 text-right whitespace-nowrap">
                <button
                  type="button"
                  :disabled="menyimpanId === baris.paket_wifi_id"
                  class="tombol-pil-isi text-[13px] py-1.5 px-4 cursor-pointer"
                  @click="simpanBaris(baris)"
                >
                  {{ menyimpanId === baris.paket_wifi_id ? 'Menyimpan...' : 'Simpan' }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Rubrik Skor C3 & C5 -->
      <div class="kartu-netral p-6 sm:p-8">
        <h3 class="text-[18px] font-medium text-ink-black mb-3">Rubrik Penilaian Skor C3 & C5 (Skor 1–100)</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse min-w-[460px] text-[14px]">
            <thead>
              <tr class="border-b border-[#e5e5e7] text-ash-gray">
                <th class="py-2 pr-4 font-normal">Skor</th>
                <th class="py-2 pr-4 font-normal">Kestabilan (gangguan/bulan)</th>
                <th class="py-2 font-normal">Layanan (tanggapan keluhan)</th>
              </tr>
            </thead>
            <tbody class="text-slate-gray">
              <tr class="border-b border-[#ececee]">
                <td class="py-2 pr-4 font-medium text-ink-black">90–100</td>
                <td class="py-2 pr-4">0–1 kali</td>
                <td class="py-2">Di bawah 1 jam</td>
              </tr>
              <tr class="border-b border-[#ececee]">
                <td class="py-2 pr-4 font-medium text-ink-black">80–89</td>
                <td class="py-2 pr-4">2–3 kali</td>
                <td class="py-2">1–6 jam</td>
              </tr>
              <tr class="border-b border-[#ececee]">
                <td class="py-2 pr-4 font-medium text-ink-black">70–79</td>
                <td class="py-2 pr-4">4–5 kali</td>
                <td class="py-2">6–24 jam</td>
              </tr>
              <tr>
                <td class="py-2 pr-4 font-medium text-ink-black">1–69</td>
                <td class="py-2 pr-4">Lebih dari 5 kali</td>
                <td class="py-2">Lebih dari 24 jam</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </KeadaanHalaman>
  </section>
</template>
