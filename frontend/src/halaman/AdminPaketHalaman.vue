<script setup>
import { onMounted, reactive, ref } from 'vue'
import KeadaanHalaman from '../komponen/KeadaanHalaman.vue'
import api, { ambilPesanGalat } from '../layanan/api'

const memuat = ref(true)
const galat = ref('')
const pesanSukses = ref('')
const daftarPaket = ref([])
const daftarProvider = ref([])

const idEdit = ref(null)
const menyimpan = ref(false)
const galatForm = ref('')
const formulir = reactive({
  provider_id: '',
  kode: '',
  nama_paket: '',
  keterangan: '',
  aktif: true,
})

function resetForm() {
  idEdit.value = null
  formulir.provider_id = daftarProvider.value[0]?.id || ''
  formulir.kode = ''
  formulir.nama_paket = ''
  formulir.keterangan = ''
  formulir.aktif = true
  galatForm.value = ''
}

function mulaiEdit(item) {
  idEdit.value = item.id
  formulir.provider_id = item.provider_id
  formulir.kode = item.kode
  formulir.nama_paket = item.nama_paket
  formulir.keterangan = item.keterangan || ''
  formulir.aktif = Boolean(item.aktif)
  galatForm.value = ''
}

async function muatData() {
  memuat.value = true
  galat.value = ''
  try {
    const [resPaket, resProvider] = await Promise.all([
      api.get('/paket-wifi'),
      api.get('/provider'),
    ])
    daftarPaket.value = resPaket.data.data || []
    daftarProvider.value = resProvider.data.data || []
    if (!formulir.provider_id && daftarProvider.value.length > 0) {
      formulir.provider_id = daftarProvider.value[0].id
    }
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Gagal memuat data paket WiFi.')
  } finally {
    memuat.value = false
  }
}

async function simpan() {
  galatForm.value = ''
  pesanSukses.value = ''
  menyimpan.value = true
  try {
    const payload = { ...formulir, keterangan: formulir.keterangan || null }
    if (idEdit.value) {
      await api.put(`/paket-wifi/${idEdit.value}`, payload)
      pesanSukses.value = 'Paket WiFi berhasil diperbarui.'
    } else {
      await api.post('/paket-wifi', payload)
      pesanSukses.value = 'Paket WiFi berhasil ditambahkan.'
    }
    resetForm()
    await muatData()
  } catch (e) {
    galatForm.value = ambilPesanGalat(e, 'Gagal menyimpan paket WiFi.')
  } finally {
    menyimpan.value = false
  }
}

async function hapus(item) {
  if (!window.confirm(`Hapus atau nonaktifkan paket "${item.kode} — ${item.nama_paket}"?`)) return
  pesanSukses.value = ''
  try {
    const { data } = await api.delete(`/paket-wifi/${item.id}`)
    pesanSukses.value = data.pesan
    await muatData()
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Gagal menghapus paket WiFi.')
  }
}

onMounted(muatData)
</script>

<template>
  <section class="max-w-[1200px] mx-auto px-5 py-12 space-y-10">
    <div>
      <span class="text-[14px] text-ash-gray">Administrasi</span>
      <h1 class="judul-serif text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black mt-1">
        Kelola Paket WiFi
      </h1>
    </div>

    <div v-if="pesanSukses" class="kartu-peach p-4 text-[15px]">
      {{ pesanSukses }}
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <form class="lg:col-span-4 kartu-netral p-6 space-y-4" @submit.prevent="simpan">
        <h2 class="text-[20px] font-medium text-ink-black font-sans">
          {{ idEdit ? 'Ubah Paket' : 'Tambah Paket' }}
        </h2>

        <div v-if="galatForm" class="bg-blush-peach text-sienna-brown rounded-[16px] p-3 text-[14px]">
          {{ galatForm }}
        </div>

        <div>
          <label class="block text-[14px] mb-1.5">Provider</label>
          <select v-model="formulir.provider_id" required class="input-editorial">
            <option v-for="p in daftarProvider" :key="p.id" :value="p.id">
              {{ p.nama }} {{ p.aktif ? '' : '(Nonaktif)' }}
            </option>
          </select>
        </div>
        <div>
          <label class="block text-[14px] mb-1.5">Kode Paket</label>
          <input v-model="formulir.kode" type="text" maxlength="10" required class="input-editorial" placeholder="Contoh: A5" />
        </div>
        <div>
          <label class="block text-[14px] mb-1.5">Nama Paket</label>
          <input v-model="formulir.nama_paket" type="text" required class="input-editorial" placeholder="Contoh: Paket Fiber 75" />
        </div>
        <div>
          <label class="block text-[14px] mb-1.5">Keterangan</label>
          <textarea v-model="formulir.keterangan" rows="2" class="input-editorial" placeholder="Opsional" />
        </div>
        <label class="flex items-center gap-2 text-[14px] cursor-pointer">
          <input v-model="formulir.aktif" type="checkbox" class="accent-ink-black" />
          <span>Paket aktif</span>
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

      <div class="lg:col-span-8">
        <KeadaanHalaman
          :memuat="memuat"
          :galat="galat"
          :kosong="daftarPaket.length === 0"
          pesan-kosong="Belum ada data paket WiFi."
          @muat-ulang="muatData"
        >
          <div class="kartu-melayang p-6 overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[560px] text-[15px]">
              <thead>
                <tr class="border-b border-[#ececee] text-[13px] text-ash-gray">
                  <th class="py-3 pr-4 font-normal">Kode</th>
                  <th class="py-3 pr-4 font-normal">Paket & Provider</th>
                  <th class="py-3 pr-4 font-normal">Status</th>
                  <th class="py-3 font-normal text-right">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in daftarPaket" :key="item.id" class="border-b border-[#f4f4f5]">
                  <td class="py-3.5 pr-4 font-medium">{{ item.kode }}</td>
                  <td class="py-3.5 pr-4">
                    <div class="font-medium text-ink-black">{{ item.nama_paket }}</div>
                    <div class="text-[13px] text-slate-gray">{{ item.provider?.nama }}</div>
                  </td>
                  <td class="py-3.5 pr-4">
                    <span class="text-[13px]" :class="item.aktif ? 'text-ink-black' : 'text-ash-gray'">
                      {{ item.aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                  </td>
                  <td class="py-3.5 text-right whitespace-nowrap space-x-3">
                    <button type="button" class="text-[14px] text-ink-black hover:underline cursor-pointer" @click="mulaiEdit(item)">
                      Ubah
                    </button>
                    <button type="button" class="text-[14px] text-slate-gray hover:text-ink-black cursor-pointer" @click="hapus(item)">
                      Hapus
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </KeadaanHalaman>
      </div>
    </div>
  </section>
</template>
