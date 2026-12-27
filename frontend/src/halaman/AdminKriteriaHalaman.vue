<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import KeadaanHalaman from '../komponen/KeadaanHalaman.vue'
import api, { ambilPesanGalat } from '../layanan/api'

const memuat = ref(true)
const galat = ref('')
const pesanSukses = ref('')
const daftarKriteria = ref([])
const bobotPersen = reactive({})
const menyimpanBobot = ref(false)

const idEdit = ref(null)
const menyimpan = ref(false)
const galatForm = ref('')
const formulir = reactive({
  kode: '',
  nama: '',
  jenis: 'keuntungan',
  satuan: '',
  nilai_minimum: 0,
  nilai_maksimum: '',
  aktif: true,
})

const kriteriaAktif = computed(() => daftarKriteria.value.filter((k) => k.aktif))
const totalBobot = computed(() =>
  kriteriaAktif.value.reduce((acc, k) => acc + Number(bobotPersen[k.kode] || 0), 0)
)
const totalSah = computed(() => Math.abs(totalBobot.value - 100) <= 0.01)

function labelJenis(jenis) {
  return jenis === 'keuntungan'
    ? 'Keuntungan (makin besar makin baik)'
    : 'Biaya (makin kecil makin baik)'
}

function resetForm() {
  idEdit.value = null
  formulir.kode = ''
  formulir.nama = ''
  formulir.jenis = 'keuntungan'
  formulir.satuan = ''
  formulir.nilai_minimum = 0
  formulir.nilai_maksimum = ''
  formulir.aktif = true
  galatForm.value = ''
}

function mulaiEdit(item) {
  idEdit.value = item.id
  formulir.kode = item.kode
  formulir.nama = item.nama
  formulir.jenis = item.jenis
  formulir.satuan = item.satuan
  formulir.nilai_minimum = Number(item.nilai_minimum)
  formulir.nilai_maksimum = item.nilai_maksimum ?? ''
  formulir.aktif = Boolean(item.aktif)
  galatForm.value = ''
}

async function muatData() {
  memuat.value = true
  galat.value = ''
  try {
    const { data } = await api.get('/kriteria')
    daftarKriteria.value = data.data || []
    for (const k of daftarKriteria.value) {
      bobotPersen[k.kode] = Math.round(Number(k.bobot_bawaan) * 100)
    }
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Gagal memuat daftar kriteria.')
  } finally {
    memuat.value = false
  }
}

async function simpanKriteria() {
  galatForm.value = ''
  pesanSukses.value = ''
  menyimpan.value = true
  try {
    const payload = {
      ...formulir,
      nilai_maksimum: formulir.nilai_maksimum === '' ? null : Number(formulir.nilai_maksimum),
    }
    if (idEdit.value) {
      await api.put(`/kriteria/${idEdit.value}`, payload)
      pesanSukses.value = 'Kriteria berhasil diperbarui.'
    } else {
      await api.post('/kriteria', payload)
      pesanSukses.value = 'Kriteria berhasil ditambahkan.'
    }
    resetForm()
    await muatData()
  } catch (e) {
    galatForm.value = ambilPesanGalat(e, 'Gagal menyimpan kriteria.')
  } finally {
    menyimpan.value = false
  }
}

async function simpanSemuaBobot() {
  if (!totalSah.value) return
  pesanSukses.value = ''
  galat.value = ''
  menyimpanBobot.value = true
  try {
    const bobotKirim = {}
    for (const k of kriteriaAktif.value) {
      bobotKirim[k.kode] = Number(bobotPersen[k.kode] || 0)
    }
    await api.put('/kriteria-bobot', { bobot: bobotKirim })
    pesanSukses.value = 'Bobot bawaan seluruh kriteria aktif berhasil disimpan.'
    await muatData()
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Gagal menyimpan bobot kriteria.')
  } finally {
    menyimpanBobot.value = false
  }
}

async function hapus(item) {
  if (!window.confirm(`Hapus atau nonaktifkan kriteria "${item.kode} — ${item.nama}"?`)) return
  pesanSukses.value = ''
  try {
    const { data } = await api.delete(`/kriteria/${item.id}`)
    pesanSukses.value = data.pesan
    await muatData()
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Gagal menghapus kriteria.')
  }
}

onMounted(muatData)
</script>

<template>
  <section class="max-w-[1200px] mx-auto px-5 py-12 space-y-10">
    <div>
      <span class="text-[14px] text-ash-gray">Administrasi</span>
      <h1 class="judul-serif text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black mt-1">
        Kelola Kriteria & Bobot Bawaan
      </h1>
    </div>

    <div v-if="pesanSukses" class="kartu-peach p-4 text-[15px]">
      {{ pesanSukses }}
    </div>

    <KeadaanHalaman
      :memuat="memuat"
      :galat="galat"
      :kosong="false"
      @muat-ulang="muatData"
    >
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Form Kriteria -->
        <form class="lg:col-span-4 kartu-netral p-6 space-y-4" @submit.prevent="simpanKriteria">
          <h2 class="text-[20px] font-medium text-ink-black font-sans">
            {{ idEdit ? 'Ubah Kriteria' : 'Tambah Kriteria' }}
          </h2>

          <div v-if="galatForm" class="bg-blush-peach text-sienna-brown rounded-[16px] p-3 text-[14px]">
            {{ galatForm }}
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-[14px] mb-1.5">Kode</label>
              <input v-model="formulir.kode" type="text" maxlength="5" required class="input-editorial" placeholder="C6" />
            </div>
            <div>
              <label class="block text-[14px] mb-1.5">Satuan</label>
              <input v-model="formulir.satuan" type="text" maxlength="20" required class="input-editorial" placeholder="Mbps" />
            </div>
          </div>

          <div>
            <label class="block text-[14px] mb-1.5">Nama Kriteria</label>
            <input v-model="formulir.nama" type="text" required class="input-editorial" placeholder="Contoh: Latensi" />
          </div>

          <div>
            <label class="block text-[14px] mb-1.5">Jenis</label>
            <select v-model="formulir.jenis" class="input-editorial">
              <option value="keuntungan">Keuntungan (makin besar makin baik)</option>
              <option value="biaya">Biaya (makin kecil makin baik)</option>
            </select>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-[14px] mb-1.5">Nilai Min</label>
              <input v-model.number="formulir.nilai_minimum" type="number" min="0" step="any" required class="input-editorial" />
            </div>
            <div>
              <label class="block text-[14px] mb-1.5">Nilai Maks</label>
              <input v-model="formulir.nilai_maksimum" type="number" min="0" step="any" class="input-editorial" placeholder="Opsional" />
            </div>
          </div>

          <label class="flex items-center gap-2 text-[14px] cursor-pointer">
            <input v-model="formulir.aktif" type="checkbox" class="accent-ink-black" />
            <span>Kriteria aktif</span>
          </label>

          <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" :disabled="menyimpan" class="tombol-pil-isi cursor-pointer">
              {{ menyimpan ? 'Menyimpan...' : (idEdit ? 'Simpan Perubahan' : 'Tambah') }}
            </button>
            <button v-if="idEdit" type="button" class="tombol-pil-garis cursor-pointer" @click="resetForm">
              Batal
            </button>
          </div>
        </form>

        <!-- Daftar & Atur Bobot Bawaan -->
        <div class="lg:col-span-8 space-y-6">
          <div class="kartu-melayang p-6 overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px] text-[15px]">
              <thead>
                <tr class="border-b border-[#ececee] text-[13px] text-ash-gray">
                  <th class="py-3 pr-4 font-normal">Kode</th>
                  <th class="py-3 pr-4 font-normal">Kriteria</th>
                  <th class="py-3 pr-4 font-normal">Jenis</th>
                  <th class="py-3 pr-4 font-normal">Bobot (%)</th>
                  <th class="py-3 font-normal text-right">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="k in daftarKriteria" :key="k.id" class="border-b border-[#f4f4f5]">
                  <td class="py-3.5 pr-4 font-medium">{{ k.kode }}</td>
                  <td class="py-3.5 pr-4">
                    <div class="font-medium text-ink-black">{{ k.nama }}</div>
                    <div class="text-[13px] text-slate-gray">
                      Satuan: {{ k.satuan }} · {{ k.aktif ? 'Aktif' : 'Nonaktif' }}
                    </div>
                  </td>
                  <td class="py-3.5 pr-4 text-[14px] text-slate-gray">{{ labelJenis(k.jenis) }}</td>
                  <td class="py-3.5 pr-4">
                    <input
                      v-if="k.aktif"
                      v-model.number="bobotPersen[k.kode]"
                      type="number"
                      min="0"
                      max="100"
                      class="w-20 input-editorial py-1.5 px-2.5 text-right tabular-nums"
                    />
                    <span v-else class="text-ash-gray text-[13px]">-</span>
                  </td>
                  <td class="py-3.5 text-right whitespace-nowrap space-x-3">
                    <button type="button" class="text-[14px] text-ink-black hover:underline cursor-pointer" @click="mulaiEdit(k)">
                      Ubah
                    </button>
                    <button type="button" class="text-[14px] text-slate-gray hover:text-ink-black cursor-pointer" @click="hapus(k)">
                      Hapus
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>

            <div class="mt-6 pt-5 border-t border-[#ececee] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div class="text-[15px]">
                Total Bobot Kriteria Aktif:
                <strong class="font-medium tabular-nums ml-1" :class="totalSah ? 'text-ink-black' : 'text-sienna-brown'">
                  {{ totalBobot }}% {{ totalSah ? '✔' : '(harus 100%)' }}
                </strong>
              </div>
              <button
                type="button"
                :disabled="!totalSah || menyimpanBobot"
                class="tombol-pil-isi cursor-pointer"
                @click="simpanSemuaBobot"
              >
                {{ menyimpanBobot ? 'Menyimpan...' : 'Simpan Bobot Bawaan' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </KeadaanHalaman>
  </section>
</template>
