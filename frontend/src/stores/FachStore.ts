import { reactive, ref } from 'vue';
import { defineStore } from 'pinia';
import type { Abteilung } from '@/services/fachService.ts';

export const useFachStore = defineStore('fach', () => {
  const abteilungen = ref<Abteilung[]>([]);
  const form = reactive({ name: '', art: 'Theorie/Labor', abteilungen: [], schulstufen: [], wochenstunden: '', gruppenteiler: '' });

  async function fetchAbteilungen() {
    const res = await fetch('http://localhost/api/faecher/abteilungen');
    abteilungen.value = await res.json();
  }

  async function createFach() {
    try {
      const res = await fetch('http://localhost/api/faecher', {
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
    }
  }

  return { abteilungen, form, fetchAbteilungen, createFach };
});
