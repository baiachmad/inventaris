<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

async function submit() {
  error.value = ''
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    router.push({ name: 'products' })
  } catch (e) {
    error.value = e.response?.data?.message ?? 'Login gagal, coba lagi.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <form class="card" @submit.prevent="submit">
    <h1>Login</h1>
    <label>Email <input v-model="email" type="email" required /></label>
    <label>Password <input v-model="password" type="password" required /></label>
    <p v-if="error" class="error">{{ error }}</p>
    <button :disabled="loading">{{ loading ? 'Memproses...' : 'Masuk' }}</button>
  </form>
</template>