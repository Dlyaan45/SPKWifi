<script setup>
import { onMounted, reactive, ref } from 'vue'
import KeadaanHalaman from '../komponen/KeadaanHalaman.vue'
import api, { ambilPesanGalat } from '../layanan/api'

const memuat = ref(true)
const galat = ref('')
const pesanSukses = ref('')
const daftarProvider = ref([])

const idEdit = ref(null)
const menyimpan = ref(false)
const galatForm = ref('')
const formulir = reactive({
  nama: '',
  deskripsi: '',
  situs_web: '',
  nomor_kontak: '',
  aktif: true,
})

function resetForm() {
  idEdit.value = null
  formulir.nama = ''
  formulir.deskripsi = ''
  formulir.situs_web = ''
  formulir.nomor_kontak = ''
  formulir.aktif = true
  galatForm.value = ''
}

function mulaiEdit(item) {
  idEdit.value = item.id
  formulir.nama = item.nama
  formulir.deskripsi = item.deskripsi || ''
  formulir.situs_web = item.situs_web || ''
  formulir.nomor_kontak = item.nomor_kontak || ''
  formulir.aktif = Boolean(item.aktif)
  galatForm.value = ''
}

async function muatData() {
  memuat.value = true
  galat.value = ''
  try {
    const { data } = await api.get('/provider')
    daftarProvider.value = data.data || []
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Gagal memuat daftar provider.')
  } finally {
    memuat.value = false
  }
}

async function simpan() {
  galatForm.value = ''
  pesanSukses.value = ''
  menyimpan.value = true
  try {
    const payload = {
      nama: formulir.nama,
      deskripsi: formulir.deskripsi || null,
      situs_web: formulir.situs_web || null,
      nomor_kontak: formulir.nomor_kontak || null,
      aktif: formulir.aktif,
    }
    if (idEdit.value) {
      await api.put(`/provider/${idEdit.value}`, payload)
      pesanSukses.value = 'Provider berhasil diperbarui.'
    } else {
      await api.post('/provider', payload)
      pesanSukses.value = 'Provider berhasil ditambahkan.'
    }
    resetForm()
    await muatData()
  } catch (e) {
    galatForm.value = ambilPesanGalat(e, 'Gagal menyimpan provider.')
  } finally {
    menyimpan.value = false
  }
}

async function hapus(item) {
  if (!window.confirm(`Hapus atau nonaktifkan provider "${item.nama}"?`)) return
  pesanSukses.value = ''
  try {
    const { data } = await api.delete(`/provider/${item.id}`)
    pesanSukses.value = data.pesan
    await muatData()
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Gagal menghapus provider.')
  }
}

onMounted(muatData)
</script>

<template>
  <section class="max-w-[1200px] mx-auto px-5 py-12 space-y-10">
    <div>
      <span class="text-[14px] text-ash-gray">Administrasi</span>
      <h1 class="judul-serif text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black mt-1">
        Kelola Provider
      </h1>
    </div>

    <div v-if="pesanSukses" class="kartu-peach p-4 text-[15px]">
      {{ pesanSukses }}
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <form class="lg:col-span-4 kartu-netral p-6 space-y-4" @submit.prevent="simpan">
        <h2 class="text-[20px] font-medium text-ink-black font-sans">
          {{ idEdit ? 'Ubah Provider' : 'Tambah Provider' }}
        </h2>

        <div v-if="galatForm" class="bg-blush-peach text-sienna-brown rounded-[16px] p-3 text-[14px]">
          {{ galatForm }}
        </div>

        <div>
          <label class="block text-[14px] mb-1.5">Nama Provider</label>
          <input v-model="formulir.nama" type="text" required class="input-editorial" placeholder="Contoh: Provider E" />
        </div>
        <div>
          <label class="block text-[14px] mb-1.5">Nomor Kontak</label>
          <input v-model="formulir.nomor_kontak" type="text" class="input-editorial" placeholder="0812..." />
        </div>
        <div>
          <label class="block text-[14px] mb-1.5">Situs Web</label>
          <input v-model="formulir.situs_web" type="url" class="input-editorial" placeholder="https://..." />
        </div>
        <div>
          <label class="block text-[14px] mb-1.5">Deskripsi</label>
          <textarea v-model="formulir.deskripsi" rows="3" class="input-editorial" placeholder="Keterangan singkat" />
        </div>
        <label class="flex items-center gap-2 text-[14px] cursor-pointer">
          <input v-model="formulir.aktif" type="checkbox" class="accent-ink-black" />
          <span>Provider aktif</span>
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
          :kosong="daftarProvider.length === 0"
          pesan-kosong="Belum ada data provider."
          @muat-ulang="muatData"
        >
          <div class="kartu-melayang p-6 overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[540px] text-[15px]">
              <thead>
                <tr class="border-b border-[#ececee] text-[13px] text-ash-gray">
                  <th class="py-3 pr-4 font-normal">Nama</th>
                  <th class="py-3 pr-4 font-normal">Kontak</th>
                  <th class="py-3 pr-4 font-normal">Status</th>
                  <th class="py-3 font-normal text-right">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in daftarProvider" :key="item.id" class="border-b border-[#f4f4f5]">
                  <td class="py-3.5 pr-4">
                    <div class="font-medium text-ink-black">{{ item.nama }}</div>
                    <div v-if="item.deskripsi" class="text-[13px] text-slate-gray">{{ item.deskripsi }}</div>
                  </td>
                  <td class="py-3.5 pr-4 text-slate-gray">{{ item.nomor_kontak || '-' }}</td>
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
