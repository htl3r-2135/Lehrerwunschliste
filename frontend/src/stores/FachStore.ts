import { reactive, ref } from 'vue';
import { defineStore } from 'pinia';
import type { Abteilung } from '@/services/fachService.ts';

const API_URL = (import.meta.env.VITE_API_URL ?? 'http://localhost').replace(/\/$/, '')

export const useFachStore = defineStore('fach', () => {
  const abteilungen = ref<Abteilung[]>([]);
  const loading = ref(false);
  const form = reactive({ name: '', art: 'Theorie/Labor', abteilungen: [], schulstufen: [], wochenstunden: '', gruppenteiler: '' });

  async function fetchAbteilungen() {
    loading.value = true;
    try {
      const res = await fetch(`${API_URL}/api/faecher/abteilungen`);
      abteilungen.value = await res.json();
    } finally {
      loading.value = false;
    }
  }

  async function createFach() {
    loading.value = true;
    try {
      const res = await fetch(`${API_URL}/api/faecher`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
      const data = await res.json();

      if (res.ok) {
        Object.assign(form, { name: '', art: 'Theorie/Labor', abteilungen: [], schulstufen: [], wochenstunden: '', gruppenteiler: '' });
        return { ok: true, message: `${data.message} Angelegte Fächer: ${data.anzahl}` };
      }
      return { ok: false, message: data.fehler.join(' ') };
    } catch {
      return { ok: false, message: 'Server nicht erreichbar.' };
    } finally {
      loading.value = false;
    }
  }

  return { abteilungen, form, loading, fetchAbteilungen, createFach };
});
