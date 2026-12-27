<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { ambilPesanGalat } from '../layanan/api'
import { useOtentikasiStore } from '../penyimpanan/otentikasi'

const router = useRouter()
const otentikasi = useOtentikasiStore()

const formulir = reactive({
  surel: '',
  kata_sandi: '',
})
const memuat = ref(false)
const galat = ref('')

async function kirim() {
  galat.value = ''
  memuat.value = true
  try {
    const data = await otentikasi.masuk(formulir)
    if (data.pengguna.peran !== 'admin') {
      await otentikasi.keluar()
      galat.value = 'Halaman masuk ini khusus untuk Admin.'
      return
    }
    router.push('/admin/provider')
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Gagal masuk. Periksa surel dan kata sandi Admin.')
  } finally {
    memuat.value = false
  }
}
</script>

<template>
  <section class="max-w-[480px] mx-auto px-5 py-16">
    <h1 class="judul-serif text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black">
      Masuk Admin
    </h1>
    <p class="text-[16px] text-slate-gray mt-2">
      Khusus administrator untuk mengelola data provider, paket WiFi, kriteria, dan matriks penilaian.
    </p>

    <div v-if="galat" class="kartu-peach p-4 mt-6 text-[15px]">
      {{ galat }}
    </div>

    <form class="mt-8 space-y-5" @submit.prevent="kirim">
      <div>
        <label class="block text-[14px] text-ink-black mb-2">Surel Admin</label>
        <input
          v-model="formulir.surel"
          type="email"
          required
          placeholder="admin@spkwifi.local"
          class="input-editorial"
        />
      </div>

      <div>
        <label class="block text-[14px] text-ink-black mb-2">Kata Sandi</label>
        <input
          v-model="formulir.kata_sandi"
          type="password"
          required
          placeholder="Masukkan kata sandi"
          class="input-editorial"
        />
      </div>

      <div class="pt-2 flex flex-wrap items-center gap-4">
        <button type="submit" :disabled="memuat" class="tombol-pil-isi cursor-pointer">
          {{ memuat ? 'Memproses...' : 'Masuk' }}
        </button>
        <RouterLink to="/rekomendasi" class="text-[15px] text-slate-gray hover:text-ink-black">
          Hitung rekomendasi tanpa login →
        </RouterLink>
      </div>
    </form>
  </section>
</template>
