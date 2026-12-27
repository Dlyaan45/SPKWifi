const KUNCI_RIWAYAT = 'riwayat_spk_wifi'

export function daftarRiwayat() {
  try {
    const mentah = localStorage.getItem(KUNCI_RIWAYAT)
    const daftar = mentah ? JSON.parse(mentah) : []
    return Array.isArray(daftar) ? daftar : []
  } catch {
    return []
  }
}

export function simpanRiwayat(hasilPerhitungan) {
  const daftar = daftarRiwayat().filter((item) => item.id_riwayat !== hasilPerhitungan.id_riwayat)
  const terbaru = [hasilPerhitungan, ...daftar]
  localStorage.setItem(KUNCI_RIWAYAT, JSON.stringify(terbaru))
  return hasilPerhitungan
}

export function ambilRiwayat(idRiwayat) {
  return daftarRiwayat().find((item) => String(item.id_riwayat) === String(idRiwayat)) || null
}

export function hapusRiwayat(idRiwayat) {
  const sisa = daftarRiwayat().filter((item) => String(item.id_riwayat) !== String(idRiwayat))
  localStorage.setItem(KUNCI_RIWAYAT, JSON.stringify(sisa))
  return sisa
}
