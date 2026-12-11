<script setup>
import { RouterView, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()

async function handleLogout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <header v-if="auth.isLoggedIn" class="topbar">
    <strong>Inventaris</strong>
    <button @click="handleLogout">Logout</button>
  </header>
  <main class="container">
    <RouterView />
  </main>
</template>