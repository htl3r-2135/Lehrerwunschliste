import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { klasseService, type Klasse, type NeueKlasse } from '@/services/klassenService'

export const useKlasseStore = defineStore('klasse', () => {
  const klassen = ref<Klasse[]>([])
  const operation = ref<'fetch' | 'create' | null>(null)
  const loading = computed(() => operation.value !== null)

  async function fetchKlassen(): Promise<void> {
    operation.value = 'fetch'
    try {
      klassen.value = await klasseService.liste()
    } finally {
      operation.value = null
    }
  }

  async function createKlasse(daten: NeueKlasse): Promise<string> {
    operation.value = 'create'
    try {
      const meldung = await klasseService.erstellen(daten)
      klassen.value = await klasseService.liste()
      return meldung
    } finally {
      operation.value = null
    }
  }

  return { klassen, operation, loading, fetchKlassen, createKlasse }
})