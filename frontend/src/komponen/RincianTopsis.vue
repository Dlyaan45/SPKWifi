<script setup>
import { ref } from 'vue'

defineProps({
  rincian: { type: Object, required: true },
  hasil: { type: Array, required: true },
})

const terbuka = ref(false)

function formatEmpatDesimal(angka) {
  return Number(angka ?? 0).toFixed(4).replace('.', ',')
}

function formatAsli(angka) {
  return Number(angka ?? 0).toLocaleString('id-ID', { maximumFractionDigits: 4 })
}
</script>

<template>
  <div class="kartu-netral p-6 sm:p-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <span class="text-[14px] text-ash-gray">Transparansi Metode</span>
        <h3 class="text-[20px] font-medium text-ink-black mt-1">
          Rincian Langkah Perhitungan TOPSIS
        </h3>
        <p class="text-[14px] text-slate-gray mt-1">
          Matriks → Normalisasi → Terbobot → A+/A- → Jarak → Preferensi
        </p>
      </div>
      <button type="button" class="tombol-pil-garis shrink-0 cursor-pointer" @click="terbuka = !terbuka">
        {{ terbuka ? 'Sembunyikan rincian ▴' : 'Lihat rincian ▾' }}
      </button>
    </div>

    <div v-if="terbuka" class="mt-8 space-y-8">
      <!-- 1. Matriks Keputusan -->
      <div>
        <h4 class="text-[16px] font-medium text-ink-black mb-3">1. Matriks Keputusan (x)</h4>
        <div class="overflow-x-auto bg-paper-white rounded-[20px] p-4">
          <table class="w-full text-left border-collapse min-w-[560px] text-[14px]">
            <thead>
              <tr class="border-b border-[#ececee] text-ash-gray">
                <th class="py-2 pr-4 font-normal">Paket</th>
                <th v-for="k in rincian.kriteria" :key="k.kode" class="py-2 pr-4 font-normal">
                  {{ k.kode }} ({{ k.nama }})
                </th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(baris, kodePaket) in rincian.matriks_keputusan" :key="kodePaket" class="border-b border-[#f4f4f5]">
                <td class="py-2.5 pr-4 font-medium">{{ kodePaket }}</td>
                <td v-for="k in rincian.kriteria" :key="k.kode" class="py-2.5 pr-4 tabular-nums">
                  {{ formatAsli(baris[k.kode]) }}
                </td>
              </tr>
              <tr class="text-slate-gray bg-fog-white">
                <td class="py-2.5 pr-4 font-medium">Penyebut</td>
                <td v-for="k in rincian.kriteria" :key="k.kode" class="py-2.5 pr-4 tabular-nums">
                  {{ formatEmpatDesimal(rincian.penyebut?.[k.kode]) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 2. Matriks Normalisasi -->
      <div>
        <h4 class="text-[16px] font-medium text-ink-black mb-3">2. Matriks Normalisasi (r)</h4>
        <div class="overflow-x-auto bg-paper-white rounded-[20px] p-4">
          <table class="w-full text-left border-collapse min-w-[560px] text-[14px]">
            <thead>
              <tr class="border-b border-[#ececee] text-ash-gray">
                <th class="py-2 pr-4 font-normal">Paket</th>
                <th v-for="k in rincian.kriteria" :key="k.kode" class="py-2 pr-4 font-normal">{{ k.kode }}</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(baris, kodePaket) in rincian.normalisasi" :key="kodePaket" class="border-b border-[#f4f4f5]">
                <td class="py-2.5 pr-4 font-medium">{{ kodePaket }}</td>
                <td v-for="k in rincian.kriteria" :key="k.kode" class="py-2.5 pr-4 tabular-nums">
                  {{ formatEmpatDesimal(baris[k.kode]) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 3. Matriks Terbobot & Solusi Ideal -->
      <div>
        <h4 class="text-[16px] font-medium text-ink-black mb-3">3. Matriks Terbobot (y) dan Solusi Ideal (A+ / A-)</h4>
        <div class="overflow-x-auto bg-paper-white rounded-[20px] p-4">
          <table class="w-full text-left border-collapse min-w-[560px] text-[14px]">
            <thead>
              <tr class="border-b border-[#ececee] text-ash-gray">
                <th class="py-2 pr-4 font-normal">Paket</th>
                <th v-for="k in rincian.kriteria" :key="k.kode" class="py-2 pr-4 font-normal">
                  {{ k.kode }} ({{ k.bobot_persen }}%)
                </th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(baris, kodePaket) in rincian.terbobot" :key="kodePaket" class="border-b border-[#f4f4f5]">
                <td class="py-2.5 pr-4 font-medium">{{ kodePaket }}</td>
                <td v-for="k in rincian.kriteria" :key="k.kode" class="py-2.5 pr-4 tabular-nums">
                  {{ formatEmpatDesimal(baris[k.kode]) }}
                </td>
              </tr>
              <tr class="bg-fog-white font-medium text-ink-black">
                <td class="py-2.5 pr-4">A+ (Ideal Positif)</td>
                <td v-for="k in rincian.kriteria" :key="k.kode" class="py-2.5 pr-4 tabular-nums">
                  {{ formatEmpatDesimal(rincian.ideal_positif?.[k.kode]) }}
                </td>
              </tr>
              <tr class="bg-fog-white text-slate-gray">
                <td class="py-2.5 pr-4 font-medium">A- (Ideal Negatif)</td>
                <td v-for="k in rincian.kriteria" :key="k.kode" class="py-2.5 pr-4 tabular-nums">
                  {{ formatEmpatDesimal(rincian.ideal_negatif?.[k.kode]) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 4. Jarak & Preferensi -->
      <div>
        <h4 class="text-[16px] font-medium text-ink-black mb-3">4. Jarak Solusi Ideal (D+ / D-) dan Preferensi (V)</h4>
        <div class="overflow-x-auto bg-paper-white rounded-[20px] p-4">
          <table class="w-full text-left border-collapse min-w-[480px] text-[14px]">
            <thead>
              <tr class="border-b border-[#ececee] text-ash-gray">
                <th class="py-2 pr-4 font-normal">Peringkat</th>
                <th class="py-2 pr-4 font-normal">Paket</th>
                <th class="py-2 pr-4 font-normal">D+</th>
                <th class="py-2 pr-4 font-normal">D-</th>
                <th class="py-2 font-normal">V = D- / (D- + D+)</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="baris in hasil" :key="baris.kode" class="border-b border-[#f4f4f5]">
                <td class="py-2.5 pr-4 font-medium">{{ baris.peringkat }}</td>
                <td class="py-2.5 pr-4">{{ baris.kode }} — {{ baris.nama_provider }}</td>
                <td class="py-2.5 pr-4 tabular-nums">{{ formatEmpatDesimal(baris.jarak_positif) }}</td>
                <td class="py-2.5 pr-4 tabular-nums">{{ formatEmpatDesimal(baris.jarak_negatif) }}</td>
                <td class="py-2.5 tabular-nums font-medium">{{ formatEmpatDesimal(baris.nilai_preferensi) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>
