import { mount } from '@vue/test-utils'
import { describe, expect, it, vi } from 'vitest'
import { createRouter, createWebHistory } from 'vue-router'
import TabelPeringkat from '../TabelPeringkat.vue'
import CariRekomendasiHalaman from '../../halaman/CariRekomendasiHalaman.vue'
import api from '../../layanan/api'

describe('TabelPeringkat.vue', () => {
  it('menampilkan peringkat dan nilai V dengan format 4 desimal', () => {
    const wrapper = mount(TabelPeringkat, {
      props: {
        hasil: [
          {
            peringkat: 1,
            kode: 'A3',
            nama_paket: 'Paket Bisnis 100',
            nama_provider: 'Provider C',
            jarak_positif: 0.1003,
            jarak_negatif: 0.1465,
            nilai_preferensi: 0.5935,
          },
        ],
      },
    })

    expect(wrapper.text()).toContain('Provider C')
    expect(wrapper.text()).toContain('0,5935')
  })
})

describe('CariRekomendasiHalaman.vue', () => {
  it('menonaktifkan tombol hitung saat total bobot bukan 100%', async () => {
    vi.spyOn(api, 'get').mockResolvedValue({
      data: {
        data: [
          { id: 1, kode: 'C1', nama: 'Harga bulanan', jenis: 'biaya', bobot_bawaan: 0.3, satuan: 'Rupiah' },
          { id: 2, kode: 'C2', nama: 'Kecepatan unduh', jenis: 'keuntungan', bobot_bawaan: 0.7, satuan: 'Mbps' },
        ],
      },
    })

    const router = createRouter({
      history: createWebHistory(),
      routes: [{ path: '/', component: { template: '<div />' } }],
    })

    const wrapper = mount(CariRekomendasiHalaman, {
      global: { plugins: [router] },
    })

    await new Promise((r) => setTimeout(r, 20))
    await wrapper.vm.$nextTick()

    const tombol = wrapper.find('button[type="submit"]')
    expect(tombol.attributes('disabled')).toBeUndefined()

    const inputAngka = wrapper.findAll('input[type="number"]')
    // inputAngka[2] is first criterion weight
    await inputAngka[2].setValue(10)
    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toContain('80%')
    expect(tombol.attributes('disabled')).toBeDefined()
  })
})
