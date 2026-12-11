<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api'
import { rupiah } from '@/utils/format'

const products = ref([])
const meta = ref(null)
const search = ref('')
const page = ref(1)
const loading = ref(false)

async function load() {
  loading.value = true
  try {
    const { data } = await api.get('/products', {
      params: { search: search.value, page: page.value },
    })
    products.value = data.data
    meta.value = data.meta
  } finally {
    loading.value = false
  }
}

function cari() {
  page.value = 1
  load()
}

function goTo(p) {
  page.value = p
  load()
}

async function hapus(product) {
  if (!confirm(`Hapus ${product.name}?`)) return
  await api.delete(`/products/${product.id}`)
  load()
}

onMounted(load)
</script>

<template>
  <div class="toolbar">
    <h1>Daftar Produk</h1>
    <RouterLink to="/products/create" class="btn">+ Tambah</RouterLink>
  </div>

  <form class="search" @submit.prevent="cari">
    <input v-model="search" placeholder="Cari nama produk..." />
    <button>Cari</button>
  </form>

  <p v-if="loading">Memuat...</p>
  <table v-else>
    <thead>
      <tr><th>SKU</th><th>Nama</th><th>Stok</th><th>Harga</th><th></th></tr>
    </thead>
    <tbody>
      <tr v-for="p in products" :key="p.id">
        <td>{{ p.sku }}</td>
        <td>{{ p.name }}</td>
        <td>{{ p.stock }}</td>
        <td>{{ rupiah(p.price) }}</td>
        <td>
          <RouterLink :to="`/products/${p.id}/edit`">Edit</RouterLink>
          <button class="danger" @click="hapus(p)">Hapus</button>
        </td>
      </tr>
      <tr v-if="products.length === 0"><td colspan="5">Belum ada data.</td></tr>
    </tbody>
  </table>

  <div v-if="meta && meta.last_page > 1" class="pagination">
    <button :disabled="page === 1" @click="goTo(page - 1)">Sebelumnya</button>
    <span>Halaman {{ meta.current_page }} dari {{ meta.last_page }}</span>
    <button :disabled="page === meta.last_page" @click="goTo(page + 1)">Berikutnya</button>
  </div>
</template>