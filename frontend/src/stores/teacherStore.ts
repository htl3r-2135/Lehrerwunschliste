import { defineStore } from 'pinia'
import { ref } from 'vue'

export interface Fach {
  id: number
  name: string
}

export interface Teacher {
  id: number
  user_id: number
  email: string
  kuerzel: string
  name: string
  wochenstunden: number
  karenz_von: string | null
  karenz_bis: string | null
  teilzeit_hinweis: string | null
}

export interface NewTeacher {
  email: string
  kuerzel: string
  name: string
  wochenstunden: number
  karenz_von: string | null
  karenz_bis: string | null
  teilzeit_hinweis: string | null
}

export const useTeacherStore = defineStore('teacher', () => {
  const teachers = ref<Teacher[]>([])
  const loading = ref(false)

  async function fetchTeachers() {
    loading.value = true
    try {
      const response = await fetch("http://localhost/api/teacher/")
      if (!response.ok) {
        throw new Error('Lehrer konnten nicht geladen werden.')
      }
      teachers.value = await response.json()
    } finally {
      loading.value = false
    }
  }

  async function createTeacher(newTeacher: NewTeacher) {
    const response = await fetch("http://localhost/api/teacher/", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(newTeacher),
    })

    const body = await response.json().catch(() => ({}))

    if (!response.ok) {
        throw new Error(body.message ?? 'Lehrer konnte nicht erstellt werden.')
    }

    const created: Teacher = body

    teachers.value = [...teachers.value, created]
        .sort((a, b) => a.kuerzel.localeCompare(b.kuerzel))

    return created
  }

  async function updateTeacher(id: number, teacher: NewTeacher) {
    const response = await fetch(`http://localhost/api/teacher/${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(teacher),
    })

    const body = await response.json().catch(() => ({}))

    if (!response.ok) {
      throw new Error(body.message ?? 'Lehrer konnte nicht bearbeitet werden.')
    }

    const updated: Teacher = body

    teachers.value = teachers.value
      .map((t) => t.id === id ? updated : t)
      .sort((a, b) => a.kuerzel.localeCompare(b.kuerzel))

    return updated
  }

  return { teachers, loading, fetchTeachers, createTeacher, updateTeacher }
})
