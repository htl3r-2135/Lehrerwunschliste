<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import { useKlasseStore } from '@/stores/klassenStore'
import { useAbteilungStore } from '@/stores/abteilungStore'

const router = useRouter()
const store = useKlasseStore()
const abteilungStore = useAbteilungStore()

const form = reactive<{
  bezeichnung: string
  abteilung: number | ''
  schulstufe: number | ''
  schuelerAnzahl: number | ''
}>({
  bezeichnung: '',
  abteilung: '',
  schulstufe: '',
  schuelerAnzahl: '',
})

const meldung = ref('')
const fehler = ref('')

const validationError = computed<string>(() => {
  const bezeichnung = form.bezeichnung.trim()
  if (bezeichnung === '' || bezeichnung.length > 20) {
    return 'Bitte eine Klassenbezeichnung (max. 20 Zeichen) eingeben.'
  }
  if (form.abteilung === '') return 'Bitte eine Abteilung auswählen.'

  const stufe = Number(form.schulstufe)
  if (form.schulstufe === '' || !Number.isInteger(stufe) || stufe < 1 || stufe > 5) {
    return 'Bitte eine gültige Schulstufe (1–5) angeben.'
  }

  const anzahl = Number(form.schuelerAnzahl)
  if (form.schuelerAnzahl === '' || !Number.isInteger(anzahl) || anzahl < 1 || anzahl > 40) {
    return 'Bitte eine gültige Schüleranzahl (1–40) angeben.'
  }
  return ''
})

async function laden(): Promise<void> {
  try {
    await Promise.all([store.fetchKlassen(), abteilungStore.fetchAbteilungen()])
  } catch (e) {
    fehler.value = e instanceof Error ? e.message : 'Daten konnten nicht geladen werden.'
  }
}

onMounted(laden)

async function erstellen(): Promise<void> {
  meldung.value = ''
  fehler.value = ''

  if (validationError.value) {
    fehler.value = validationError.value
    return
  }

  try {
    meldung.value = await store.createKlasse({
      bezeichnung: form.bezeichnung.trim(),
      abteilung: Number(form.abteilung),
      schulstufe: Number(form.schulstufe),
      schuelerAnzahl: Number(form.schuelerAnzahl),
    })
    resetForm()
  } catch (e) {
    fehler.value = e instanceof Error ? e.message : 'Klasse konnte nicht erstellt werden.'
  }
}

function resetForm(): void {
  form.bezeichnung = ''
  form.abteilung = ''
  form.schulstufe = ''
  form.schuelerAnzahl = ''
}

function logout() {
  router.push('/anmeldung')
}

function zurueck() {
  router.push('/admin')
}
</script>

<template>
  <div>
    <AppHeader titel="Klassen" @logout="logout" />

    <main>
      <div>
        <button type="button" :disabled="store.loading" @click="zurueck">Zurück zur Übersicht</button>
      </div>

      <section class="card">
        <header class="card-header">
          <h2>Klasse erstellen</h2>
        </header>

        <form class="card-body" novalidate @submit.prevent="erstellen">
          <div class="grid">
            <label class="span-2">
              Bezeichnung
              <input
                v-model="form.bezeichnung"
                type="text"
                maxlength="20"
                placeholder="z. B. 3AHIF"
                autocomplete="off"
                :disabled="store.loading"
              />
            </label>

            <label class="span-2">
              Abteilung
              <select v-model="form.abteilung" :disabled="store.loading">
                <option value="" disabled>Bitte wählen</option>
                <option v-for="abteilung in abteilungStore.abteilungen" :key="abteilung.id" :value="abteilung.id">
                  {{ abteilung.name }}
                </option>
              </select>
            </label>

            <label class="span-2">
              Schulstufe
              <input v-model="form.schulstufe" type="number" min="1" max="5" step="1" :disabled="store.loading" />
            </label>

            <label class="span-2">
              Schüleranzahl
              <input v-model="form.schuelerAnzahl" type="number" min="1" max="40" step="1" :disabled="store.loading" />
            </label>
          </div>

          <p v-if="fehler" class="message error" role="alert">{{ fehler }}</p>
          <p v-if="meldung" class="message success" role="status">{{ meldung }}</p>

          <div class="form-footer">
            <button class="primary" type="submit" :disabled="store.loading">
              {{ store.operation === 'create' ? 'Wird gespeichert …' : 'Speichern' }}
            </button>
          </div>
        </form>
      </section>

      <section class="card">
        <header class="card-header">
          <h2>Angelegte Klassen</h2>
          <span v-if="!store.loading" class="count">({{ store.klassen.length }})</span>
        </header>

        <p v-if="store.operation === 'fetch'" class="card-body hint">Klassen werden geladen …</p>
        <p v-else-if="store.klassen.length === 0" class="card-body hint">Noch keine Klassen angelegt.</p>

        <table v-else>
          <thead>
            <tr>
              <th>Bezeichnung</th>
              <th>Abteilung</th>
              <th>Schulstufe</th>
              <th>Schüler</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="klasse in store.klassen" :key="klasse.id">
              <td>{{ klasse.bezeichnung }}</td>
              <td>{{ klasse.abteilung }}</td>
              <td>{{ klasse.schulstufe }}</td>
              <td>{{ klasse.schuelerAnzahl }}</td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</template>

<style scoped>
h2 {
  color: var(--farbe-text);
  font-weight: 700;
}

main {
  max-width: 1100px;
  margin: 0 auto;
  padding: 48px 24px;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.card {
  background: var(--farbe-oberflaeche);
  border: 1px solid var(--farbe-rahmen);
  border-radius: 20px;
  box-shadow: 0 2px 12px var(--farbe-schatten);
  overflow: hidden;
}

.card-header {
  position: relative;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 24px 32px;
  border-bottom: 1px solid var(--farbe-rahmen);
}

.card-header::before {
  content: '';
  position: absolute;
  left: 0;
  top: 50%;
  transform: translateY(-50%);
  width: 5px;
  height: 30px;
  background: var(--farbe-primaer);
  border-radius: 0 4px 4px 0;
}

.card-header h2 {
  font-size: 1.4rem;
}

.count {
  color: var(--farbe-text-sekundaer);
  font-size: 0.85rem;
  font-weight: 700;
}

.card-body {
  display: block;
  padding: 32px;
}

.grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
}

.span-2 { grid-column: span 2; }

@media (max-width: 700px) {
  .grid > * { grid-column: 1 / -1; }
  .form-footer { flex-direction: column; align-items: stretch; }
}

label {
  display: flex;
  flex-direction: column;
  gap: 9px;
  font-size: 13px;
  font-weight: 650;
}

input,
select {
  width: 100%;
  min-height: 45px;
  padding: 11px 15px;
  background: var(--farbe-oberflaeche);
  color: var(--farbe-text);
  border: 1px solid var(--farbe-rahmen);
  border-radius: 9px;
  font-family: inherit;
  font-size: 14px;
  font-weight: 550;
  outline: none;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

input::placeholder {
  color: var(--farbe-text-sekundaer);
  opacity: 0.8;
}

input:hover,
input:focus,
select:hover,
select:focus {
  border-color: var(--farbe-primaer);
}

input:focus,
select:focus {
  box-shadow: 0 0 0 3px var(--farbe-primaer-hell);
}

input:focus-visible,
select:focus-visible {
  outline: 3px solid var(--farbe-fokus);
  outline-offset: 3px;
}

.form-footer {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 16px;
  margin-top: 24px;
}

.hint {
  color: var(--farbe-text-sekundaer);
  font-size: 0.85rem;
}

button {
  padding: 12px 24px;
  border: 1px solid var(--farbe-rahmen);
  border-radius: 12px;
  background: var(--farbe-oberflaeche);
  color: var(--farbe-text);
  font: inherit;
  font-size: 0.85rem;
  font-weight: 700;
  cursor: pointer;
  transition:
    background 0.2s,
    transform 0.1s;
}

button:hover:not(:disabled) {
  background: var(--farbe-oberflaeche-sanft);
}

button.primary {
  background: var(--farbe-primaer);
  border-color: var(--farbe-primaer);
  box-shadow: 0 2px 6px var(--farbe-schatten);
}

button.primary:hover:not(:disabled) {
  background: var(--farbe-primaer-hover);
}

button:active:not(:disabled) {
  transform: translateY(1px);
}

button:disabled,
input:disabled,
select:disabled,
button:disabled:hover,
input:disabled:hover,
select:disabled:hover {
  background-color: #efefef;
  background-image: repeating-linear-gradient(
    135deg,
    rgba(255, 255, 255, 0.2) 0 12px,
    transparent 12px 24px
  );
  background-size: 34px 34px;
  border-color: #afafaf;
  color: #afafaf;
  cursor: not-allowed;
  animation: slide-bg 10s linear infinite;
}

@keyframes slide-bg {
  from { background-position: 0 0; }
  to { background-position: 300px 300px; }
}

@media (prefers-reduced-motion: reduce) {
  button:disabled,
  input:disabled,
  select:disabled {
    animation: none;
  }
}

.message {
  margin-top: 20px;
  padding: 12px 16px;
  border-radius: 12px;
  font-size: 0.9rem;
}

.error {
  background: #fdecec;
  color: #a12626;
}

.success {
  background: #e8f6ec;
  color: #1d6b36;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th,
td {
  text-align: left;
  padding: 14px 32px;
  border-bottom: 1px solid var(--farbe-rahmen);
  font-size: 0.9rem;
}

th {
  font-size: 0.85rem;
  font-weight: 700;
}

tbody tr:last-child td {
  border-bottom: 0;
}

tbody tr:hover {
  background: var(--farbe-oberflaeche-sanft);
}
</style>