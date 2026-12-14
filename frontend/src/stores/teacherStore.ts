import { defineStore } from 'pinia'
import { ref } from 'vue'

export interface Teacher {
  id: number
  user_id: number
  kuerzel: string
  name: string
  wochenstunden: number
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
      const res = await fetch('http://localhost/api/teacher/', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify(teacher)
      })

      const responseText = await res.text()

      let data

      try {
        data = responseText ? JSON.parse(responseText) : {}
      } catch {
        throw new Error(
          `Backend liefert kein gültiges JSON (HTTP ${res.status}): ${responseText.slice(0, 300)}`
        )
      }

      if (!res.ok) {
        error.value = data.message || 'Fehler beim Erstellen des Lehrers.'
        return
      }

      teachers.value.push(data.teacher)
      message.value = data.message

    } catch (e) {
      console.error('Fehler beim Erstellen:', e)
      error.value = e instanceof Error
        ? e.message
        : 'Fehler beim Erstellen des Lehrers.'
    } finally {
      loading.value = false
    }
  }

  return {
    teachers,
    loading,
    error,
    message,
    createTeacher
  }
})
