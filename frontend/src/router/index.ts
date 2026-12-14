import { createRouter, createWebHistory } from 'vue-router'
import TeacherCreateView from '../views/TeacherCreateView.vue'
import AbteilungView from '../views/AbteilungView.vue'
import FachErstellenView from '../views/FachErstellenView.vue'
import FristenView from '../views/FristenView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { 
      path: '/lehrer/neu', 
      name: 'teacher-create', 
      component: TeacherCreateView
    },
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
    }
  ],
})

export default router