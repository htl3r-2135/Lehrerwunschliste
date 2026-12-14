import { createRouter, createWebHistory } from 'vue-router'
import FachErstellenView from '../views/FachErstellenView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/admin/faecher',
      name: 'faecher',
      component: FachErstellenView,
    },
  ],
})

export default router
