import { createRouter, createWebHistory } from 'vue-router'
import { useOtentikasiStore } from '../penyimpanan/otentikasi'

import BerandaHalaman from '../halaman/BerandaHalaman.vue'
import MasukHalaman from '../halaman/MasukHalaman.vue'
import CariRekomendasiHalaman from '../halaman/CariRekomendasiHalaman.vue'
import HasilRekomendasiHalaman from '../halaman/HasilRekomendasiHalaman.vue'
import RiwayatHalaman from '../halaman/RiwayatHalaman.vue'
import AdminProviderHalaman from '../halaman/AdminProviderHalaman.vue'
import AdminPaketHalaman from '../halaman/AdminPaketHalaman.vue'
import AdminKriteriaHalaman from '../halaman/AdminKriteriaHalaman.vue'
import AdminPenilaianHalaman from '../halaman/AdminPenilaianHalaman.vue'

const rute = [
  { path: '/', name: 'beranda', component: BerandaHalaman },
  { path: '/masuk', name: 'masuk', component: MasukHalaman, meta: { tamu: true } },
  { path: '/rekomendasi', name: 'rekomendasi', component: CariRekomendasiHalaman },
  { path: '/hasil/:id', name: 'hasil', component: HasilRekomendasiHalaman },
  { path: '/riwayat', name: 'riwayat', component: RiwayatHalaman },
  {
    path: '/admin/provider',
    name: 'admin-provider',
    component: AdminProviderHalaman,
    meta: { wajibMasuk: true, peran: 'admin' },
  },
  {
    path: '/admin/paket',
    name: 'admin-paket',
    component: AdminPaketHalaman,
    meta: { wajibMasuk: true, peran: 'admin' },
  },
  {
    path: '/admin/kriteria',
    name: 'admin-kriteria',
    component: AdminKriteriaHalaman,
    meta: { wajibMasuk: true, peran: 'admin' },
  },
  {
    path: '/admin/penilaian',
    name: 'admin-penilaian',
    component: AdminPenilaianHalaman,
    meta: { wajibMasuk: true, peran: 'admin' },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes: rute,
  scrollBehavior() {
    return { top: 0 }
  },
})

router.beforeEach(async (tujuan) => {
  const store = useOtentikasiStore()

  if (!store.sudahMemuatProfil && store.token) {
    await store.muatProfil()
  }

  if (tujuan.meta.tamu && store.sudahMasuk) {
    return store.adalahAdmin ? '/admin/provider' : '/'
  }

  if (tujuan.meta.wajibMasuk && !store.sudahMasuk) {
    return '/masuk'
  }

  if (tujuan.meta.peran && store.pengguna?.peran !== tujuan.meta.peran) {
    return '/'
  }

  return true
})

export default router
