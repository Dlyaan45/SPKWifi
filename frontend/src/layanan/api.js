import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api',
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

api.interceptors.request.use((konfigurasi) => {
  const token = localStorage.getItem('token_spk')
  if (token) {
    konfigurasi.headers.Authorization = `Bearer ${token}`
  }
  return konfigurasi
})

api.interceptors.response.use(
  (respons) => respons,
  (galat) => {
    if (galat.response?.status === 401) {
      localStorage.removeItem('token_spk')
      localStorage.removeItem('pengguna_spk')
    }
    return Promise.reject(galat)
  }
)

export function ambilPesanGalat(galat, bawaan = 'Terjadi kesalahan saat memproses permintaan.') {
  const data = galat?.response?.data
  if (data?.pesan) {
    return data.pesan
  }
  if (data?.errors) {
    const daftarPesan = Object.values(data.errors).flat()
    if (daftarPesan.length > 0) {
      return daftarPesan[0]
    }
  }
  if (data?.message) {
    return data.message
  }
  return bawaan
}

export default api
