import { defineStore } from 'pinia'
import { reactive, ref } from 'vue'
import { ladeFristen, speichereFristen } from '@/services/fristenService'
import { FRIST_ROLLEN, type Frist, type FristRolle } from '@/types/frist'

export const useFristenStore = defineStore('fristen', () => {
  const eingaben = reactive<Record<FristRolle, string>>({
    admin: '',
    lehrer: '',
    fachverantwortliche: '',
    av_direktion: '',
  })

  const gespeichert = reactive<Record<FristRolle, string | null>>({
    admin: null,
    lehrer: null,
    fachverantwortliche: null,
    av_direktion: null,
  })

  const loading = ref(false)
  const operation = ref<'fetch' | 'save' | null>(null)

  function uebernehme(fristen: Frist[]): void {
    for (const { rolle } of FRIST_ROLLEN) {
      const datum = fristen.find((frist) => frist.rolle === rolle)?.datum ?? null
      gespeichert[rolle] = datum
      eingaben[rolle] = datum ?? ''
    }
  }

  async function fetchFristen(): Promise<void> {
    loading.value = true
    operation.value = 'fetch'
    try {
      uebernehme(await ladeFristen())
    } finally {
      loading.value = false
      operation.value = null
    }
  }

  async function saveFristen(): Promise<Frist[]> {
    loading.value = true
    operation.value = 'save'
    try {
      const fristen = await speichereFristen(
        FRIST_ROLLEN.map(({ rolle }) => ({
          rolle,
          datum: eingaben[rolle] || null,
        })),
      )
      uebernehme(fristen)
      return fristen
    } finally {
      loading.value = false
      operation.value = null
    }
  }

  return {
    eingaben,
    gespeichert,
    loading,
    operation,
    fetchFristen,
    saveFristen,
  }
})
