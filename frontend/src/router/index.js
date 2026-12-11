import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import LoginView from '@/views/LoginView.vue'
import ProductListView from '@/views/ProductListView.vue'
import ProductFormView from '@/views/ProductFormView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/', redirect: '/products' },
    { path: '/login', name: 'login', component: LoginView, meta: { guest: true } },
    { path: '/products', name: 'products', component: ProductListView },
    { path: '/products/create', name: 'product-create', component: ProductFormView },
    { path: '/products/:id/edit', name: 'product-edit', component: ProductFormView, props: true },
  ],
})

// Belum login → paksa ke /login. Sudah login → jangan buka /login lagi.
router.beforeEach((to) => {
  const auth = useAuthStore()
  if (!to.meta.guest && !auth.isLoggedIn) return { name: 'login' }
  if (to.meta.guest && auth.isLoggedIn) return { name: 'products' }
})

export default router