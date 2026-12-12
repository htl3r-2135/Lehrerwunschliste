import { createRouter, createWebHistory } from 'vue-router'
import AbteilungView from '../views/AbteilungView.vue'
import FachErstellenView from '../views/FachErstellenView.vue'
import FristenView from '../views/FristenView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/abteilungen',
      name: 'abteilungen',
      component: AbteilungView,
    },
    {
      path: '/fach',
      name: 'fach',
      component: FachErstellenView,
    },
    {
      path: '/fristen',
      name: 'fristen',
      component: FristenView,
    },
  ],
})

export default router
