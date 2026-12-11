import { describe, it, expect } from 'vitest'
import { rupiah } from '../format'

describe('rupiah', () => {
  it('memformat angka ke Rupiah dengan titik ribuan', () => {
    expect(rupiah(25000)).toContain('25.000')
  })

  it('menampilkan simbol Rp', () => {
    expect(rupiah(1000)).toContain('Rp')
  })

  it('bisa memformat angka nol', () => {
    expect(rupiah(0)).toContain('0')
  })
})