<script setup>
defineProps({
  hasil: { type: Array, required: true },
})

function formatDesimal(angka) {
  return Number(angka ?? 0).toFixed(4).replace('.', ',')
}

function lebarBatang(nilai) {
  const persen = Math.max(0, Math.min(100, Number(nilai ?? 0) * 100))
  return `${persen.toFixed(1)}%`
}
</script>

<template>
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[640px]">
      <thead>
        <tr class="border-b border-[#e5e5e7] text-[13px] text-ash-gray">
          <th class="py-3 pr-4 font-normal">#</th>
          <th class="py-3 pr-4 font-normal">Kode</th>
          <th class="py-3 pr-4 font-normal">Paket & Provider</th>
          <th class="py-3 pr-4 font-normal">D+</th>
          <th class="py-3 pr-4 font-normal">D-</th>
          <th class="py-3 pr-4 font-normal">Nilai V</th>
          <th class="py-3 font-normal w-48">Visualisasi</th>
        </tr>
      </thead>
      <tbody>
        <tr
          v-for="baris in hasil"
          :key="baris.kode"
          class="border-b border-[#f0f0f2] text-[16px] transition-colors hover:bg-fog-white"
        >
          <td class="py-4 pr-4">
            <span
              v-if="baris.peringkat === 1"
              class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blush-peach text-sienna-brown text-[14px] font-medium"
            >
              1
            </span>
            <span v-else class="font-medium text-ink-black pl-2">{{ baris.peringkat }}</span>
          </td>
          <td class="py-4 pr-4 text-slate-gray">{{ baris.kode }}</td>
          <td class="py-4 pr-4">
            <div class="font-medium text-ink-black">{{ baris.nama_provider }}</div>
            <div class="text-[14px] text-slate-gray">{{ baris.nama_paket }}</div>
          </td>
          <td class="py-4 pr-4 tabular-nums text-slate-gray">{{ formatDesimal(baris.jarak_positif) }}</td>
          <td class="py-4 pr-4 tabular-nums text-slate-gray">{{ formatDesimal(baris.jarak_negatif) }}</td>
          <td class="py-4 pr-4 tabular-nums font-medium text-ink-black">{{ formatDesimal(baris.nilai_preferensi) }}</td>
          <td class="py-4">
            <div class="w-full h-2.5 bg-mist-gray rounded-full overflow-hidden">
              <div
                class="h-full rounded-full transition-all duration-500"
                :class="baris.peringkat === 1 ? 'bg-sienna-brown' : 'bg-ink-black'"
                :style="{ width: lebarBatang(baris.nilai_preferensi) }"
              />
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
