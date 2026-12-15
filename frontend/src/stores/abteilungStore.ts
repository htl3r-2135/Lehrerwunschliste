import { defineStore } from 'pinia'
import { ref } from 'vue'
import {
  aktualisiereAbteilung,
  erstelleAbteilung,
  ladeAbteilungen,
  loescheAbteilung,
  type Abteilung,
} from '@/services/abteilungService'

export const useAbteilungStore = defineStore('abteilung', () => {
  const abteilungen = ref<Abteilung[]>([])
  const loading = ref(false)
  const operation = ref<'fetch' | 'create' | 'update' | 'delete' | null>(null)

  async function fetchAbteilungen(): Promise<void> {
    loading.value = true
    operation.value = 'fetch'
    try {
      abteilungen.value = await ladeAbteilungen()
    } finally {
      loading.value = false
      operation.value = null
    }
  }

  async function createAbteilung(name: string): Promise<Abteilung> {
    loading.value = true
    operation.value = 'create'
    try {
      const created = await erstelleAbteilung(name)
      abteilungen.value = [...abteilungen.value, created]
        .sort((a, b) => a.name.localeCompare(b.name))
      return created
    } finally {
      loading.value = false
      operation.value = null
    }
  }

  async function updateAbteilung(id: number, name: string): Promise<Abteilung> {
    loading.value = true
    operation.value = 'update'
    try {
      const updated = await aktualisiereAbteilung(id, name)
      abteilungen.value = abteilungen.value
        .map((abteilung) => abteilung.id === id ? updated : abteilung)
        .sort((a, b) => a.name.localeCompare(b.name))
      return updated
    } finally {
      loading.value = false
      operation.value = null
    }
  }

  async function deleteAbteilung(id: number): Promise<void> {
    loading.value = true
    operation.value = 'delete'
    try {
      await loescheAbteilung(id)
      abteilungen.value = abteilungen.value.filter((abteilung) => abteilung.id !== id)
    } finally {
      loading.value = false
      operation.value = null
    }
  }

  return {
    abteilungen,
    loading,
    operation,
    fetchAbteilungen,
    createAbteilung,
    updateAbteilung,
    deleteAbteilung,
  }
})
