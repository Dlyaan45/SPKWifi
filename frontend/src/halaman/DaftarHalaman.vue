<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { ambilPesanGalat } from '../layanan/api'
import { useOtentikasiStore } from '../penyimpanan/otentikasi'

const router = useRouter()
const otentikasi = useOtentikasiStore()

const formulir = reactive({
  nama: '',
  nama_usaha: '',
  surel: '',
  kata_sandi: '',
})
const memuat = ref(false)
const galat = ref('')

async function kirim() {
  galat.value = ''
  memuat.value = true
  try {
    await otentikasi.daftar(formulir)
    router.push('/rekomendasi')
  } catch (e) {
    galat.value = ambilPesanGalat(e, 'Pendaftaran gagal. Periksa kembali isian Anda.')
  } finally {
    memuat.value = false
  }
}
</script>

<template>
  <section class="max-w-[480px] mx-auto px-5 py-16">
    <h1 class="judul-serif text-[44px] leading-[1.2] tracking-[-0.015em] text-ink-black">
      Daftar Akun UMKM
    </h1>
    <p class="text-[16px] text-slate-gray mt-2">
      Buat akun pelaku UMKM untuk mengatur bobot prioritas dan menyimpan riwayat rekomendasi.
    </p>

    <div v-if="galat" class="kartu-peach p-4 mt-6 text-[15px]">
      {{ galat }}
    </div>

    <form class="mt-8 space-y-5" @submit.prevent="kirim">
      <div>
        <label class="block text-[14px] text-ink-black mb-2">Nama Lengkap</label>
        <input
          v-model="formulir.nama"
          type="text"
          required
          placeholder="Contoh: Siti Aminah"
          class="input-editorial"
        />
      </div>

      <div>
        <label class="block text-[14px] text-ink-black mb-2">Nama Usaha (Opsional)</label>
        <input
          v-model="formulir.nama_usaha"
          type="text"
          placeholder="Contoh: Warung Kopi Nusantara"
          class="input-editorial"
        />
      </div>

      <div>
        <label class="block text-[14px] text-ink-black mb-2">Surel</label>
        <input
          v-model="formulir.surel"
          type="email"
          required
          placeholder="nama@usaha.id"
          class="input-editorial"
        />
      </div>

      <div>
        <label class="block text-[14px] text-ink-black mb-2">Kata Sandi (minimal 8 karakter)</label>
        <input
          v-model="formulir.kata_sandi"
          type="password"
          minlength="8"
          required
          placeholder="Minimal 8 karakter"
          class="input-editorial"
        />
      </div>

      <div class="pt-2 flex flex-wrap items-center gap-4">
        <button type="submit" :disabled="memuat" class="tombol-pil-isi cursor-pointer">
          {{ memuat ? 'Mendaftarkan...' : 'Daftar Sekarang' }}
        </button>
        <RouterLink to="/masuk" class="text-[15px] text-slate-gray hover:text-ink-black">
          Sudah punya akun? Masuk →
        </RouterLink>
      </div>
    </form>
  </section>
</template>
