import { createRouter, createWebHistory } from 'vue-router'
import TeacherCreateView from '../views/TeacherCreateView.vue'
import AbteilungView from '../views/AbteilungView.vue'
import FachErstellenView from '../views/FachErstellenView.vue'
import FristenView from '../views/FristenView.vue'
import AdminView from '@/views/AdminView.vue'
import KlassenView from '@/views/KlassenView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { 
      path: '/admin', 
      name: 'admin', 
      component: AdminView
    },
    { 
      path: '/admin/lehrer', 
      name: 'teacher-create', 
      component: TeacherCreateView
    },
    {
      path: '/admin/abteilungen',
      name: 'abteilungen',
      component: AbteilungView,
    },
    {
      path: '/admin/fach',
      name: 'fach',
      component: FachErstellenView,
    },
    {
      path: '/admin/fristen',
      name: 'fristen',
      component: FristenView,
    },
    {
      path: '/admin/klassen',
      name: 'klasse',
      component: KlassenView,
    },
  ],
})

export default router