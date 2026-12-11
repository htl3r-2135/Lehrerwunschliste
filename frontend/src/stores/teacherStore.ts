
import { defineStore } from 'pinia'
import { ref } from 'vue'

export interface Teacher {
  id: number
  kuerzel: string
  name: string
  wochenstunden: number | null
  karenz_von: string | null
  karenz_bis: string | null
  teilzeit_hinweis: string | null
}

export type CreateTeacher = Omit<Teacher, 'id'>

export const useTeacherStore = defineStore('teacher', () => {
  const teachers = ref<Teacher[]>([])
  const loading = ref(false)
  const message = ref('')
  const error = ref('')

  async function createTeacher(teacher: CreateTeacher) {
    loading.value = true
    error.value = ''
    message.value = ''

    try {
      const res = await fetch('/api/teacher/', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(teacher)
      })

      const data = await res.json()

      if (!res.ok) {
        error.value = data.message || 'Fehler beim Erstellen des Lehrers.'
        return
      }

      teachers.value.push(data.teacher)
      message.value = data.message

    } catch (e) {
      console.error('Error:', e)
      error.value = 'Fehler beim Erstellen des Lehrers.'
    } finally {
      loading.value = false
    }
  }

  return { teachers, loading, error, message, createTeacher }
})
