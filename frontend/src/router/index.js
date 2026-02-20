import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('../views/HomeView.vue'),
      meta: { title: 'Home' },
    },
    {
      path: '/products',
      name: 'products',
      component: () => import('../views/ProductsView.vue'),
      meta: { title: 'Products' },
    },
  ],
})

router.beforeEach((to) => {
  if (to.meta?.title) {
    document.title = `${to.meta.title} — Shopify Product Sync`
  }
})

export default router
