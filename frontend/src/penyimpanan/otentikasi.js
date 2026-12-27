import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import api from '../layanan/api'

export const useOtentikasiStore = defineStore('otentikasi', () => {
  const token = ref(localStorage.getItem('token_spk') || '')
  const pengguna = ref(JSON.parse(localStorage.getItem('pengguna_spk') || 'null'))
  const sudahMemuatProfil = ref(false)

  const sudahMasuk = computed(() => Boolean(token.value && pengguna.value))
  const adalahAdmin = computed(() => pengguna.value?.peran === 'admin')
  const adalahUmkm = computed(() => pengguna.value?.peran === 'umkm')

  function simpanSesi(tokenBaru, penggunaBaru) {
    token.value = tokenBaru
    pengguna.value = penggunaBaru
    localStorage.setItem('token_spk', tokenBaru)
    localStorage.setItem('pengguna_spk', JSON.stringify(penggunaBaru))
  }

  function hapusSesi() {
    token.value = ''
    pengguna.value = null
    localStorage.removeItem('token_spk')
    localStorage.removeItem('pengguna_spk')
  }

  async function daftar(formulir) {
    const { data } = await api.post('/daftar', formulir)
    simpanSesi(data.token, data.pengguna)
    sudahMemuatProfil.value = true
    return data
  }

  async function masuk(formulir) {
    const { data } = await api.post('/masuk', formulir)
    simpanSesi(data.token, data.pengguna)
    sudahMemuatProfil.value = true
    return data
  }

  async function keluar() {
    try {
      if (token.value) {
        await api.post('/keluar')
      }
    } finally {
      hapusSesi()
    }
  }

  async function muatProfil() {
    if (!token.value) {
      sudahMemuatProfil.value = true
      return null
    }
    try {
      const { data } = await api.get('/profil')
      pengguna.value = data.pengguna
      localStorage.setItem('pengguna_spk', JSON.stringify(data.pengguna))
      return data.pengguna
    } catch {
      hapusSesi()
      return null
    } finally {
      sudahMemuatProfil.value = true
    }
  }

  return {
    token,
    pengguna,
    sudahMemuatProfil,
    sudahMasuk,
    adalahAdmin,
    adalahUmkm,
    daftar,
    masuk,
    keluar,
    muatProfil,
    hapusSesi,
  }
})
