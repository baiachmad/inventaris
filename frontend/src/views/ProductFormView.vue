<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api'

const props = defineProps({ id: String })
const router = useRouter()
const isEdit = computed(() => !!props.id)

const form = ref({ name: '', sku: '', stock: 0, price: 0, description: '' })
const errors = ref({})
const saving = ref(false)

onMounted(async () => {
  if (!isEdit.value) return
  const { data } = await api.get(`/products/${props.id}`)
  const { name, sku, stock, price, description } = data.data
  form.value = { name, sku, stock, price, description: description ?? '' }
})

async function simpan() {
  errors.value = {}
  saving.value = true
  try {
    if (isEdit.value) {
      await api.put(`/products/${props.id}`, form.value)
    } else {
      await api.post('/products', form.value)
    }
    router.push({ name: 'products' })
  } catch (e) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors
    } else {
      alert('Terjadi kesalahan, coba lagi.')
    }
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <form class="card" @submit.prevent="simpan">
    <h1>{{ isEdit ? 'Edit Produk' : 'Tambah Produk' }}</h1>

    <label>Nama <input v-model="form.name" /></label>
    <p v-if="errors.name" class="error">{{ errors.name[0] }}</p>

    <label>SKU <input v-model="form.sku" /></label>
    <p v-if="errors.sku" class="error">{{ errors.sku[0] }}</p>

    <label>Stok <input v-model.number="form.stock" type="number" min="0" /></label>
    <p v-if="errors.stock" class="error">{{ errors.stock[0] }}</p>

    <label>Harga <input v-model.number="form.price" type="number" min="0" /></label>
    <p v-if="errors.price" class="error">{{ errors.price[0] }}</p>

    <label>Deskripsi <textarea v-model="form.description"></textarea></label>

    <div class="actions">
      <RouterLink to="/products">Batal</RouterLink>
      <button :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
    </div>
  </form>
</template>