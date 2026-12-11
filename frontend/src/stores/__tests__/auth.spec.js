import { describe, it, expect, vi, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useAuthStore } from '../auth'
import api from '@/api'

// Ganti api asli dengan "api palsu", supaya test tidak memanggil Laravel sungguhan
vi.mock('@/api', () => ({
  default: { post: vi.fn() },
}))

describe('auth store', () => {
  beforeEach(() => {
    localStorage.clear()
    setActivePinia(createPinia())
  })

  it('belum login saat pertama kali dibuka', () => {
    const auth = useAuthStore()
    expect(auth.isLoggedIn).toBe(false)
  })

  it('menyimpan token setelah login berhasil', async () => {
    api.post.mockResolvedValue({
      data: { token: 'token-palsu', user: { name: 'Achmad' } },
    })

    const auth = useAuthStore()
    await auth.login('admin@example.com', 'rahasia123')

    expect(auth.isLoggedIn).toBe(true)
    expect(auth.user.name).toBe('Achmad')
    expect(localStorage.getItem('token')).toBe('token-palsu')
  })

  it('menghapus token setelah logout', async () => {
    localStorage.setItem('token', 'token-lama')
    api.post.mockResolvedValue({ data: {} })

    const auth = useAuthStore()
    await auth.logout()

    expect(auth.isLoggedIn).toBe(false)
    expect(localStorage.getItem('token')).toBeNull()
  })
})