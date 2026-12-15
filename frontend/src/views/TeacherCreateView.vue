<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import { useTeacherStore, type Teacher } from '@/stores/teacherStore.ts'

const API = 'http://localhost/api'

interface FachOption {
  id: number
  name: string
}

const store = useTeacherStore()
const router = useRouter()

const form = reactive({
  kuerzel: '',
  name: '',
  email: '',
  wochenstunden: '',
  fachverantwortlich: false,
  faecher: [] as number[],
  karenz_von: '',
  karenz_bis: '',
  teilzeit_hinweis: '',
})

const saving = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

const faecher = ref<FachOption[]>([])
const faecherLaden = ref(true)
const faecherFehler = ref('')

const offeneZeilen = ref<number[]>([])
const loeschtId = ref<number | null>(null)
const editId = ref<number | null>(null)
const listenFehler = ref('')
const listenErfolg = ref('')

const validationError = computed<string>(() => {
  if (form.kuerzel.trim().length !== 3) return 'Das Kürzel muss genau 3 Zeichen lang sein.'
  if (form.name.trim() === '') return 'Bitte Vor- und Nachname angeben.'

  const stunden = Number(form.wochenstunden)
  if (form.wochenstunden === '' || !Number.isInteger(stunden) || stunden < 0 || stunden > 40) {
    return 'Wochenstunden müssen eine ganze Zahl zwischen 0 und 40 sein.'
  }

  if (form.karenz_von && form.karenz_bis && form.karenz_bis < form.karenz_von) {
    return 'Das Karenz-Ende darf nicht vor dem Karenz-Beginn liegen.'
  }

  if (form.fachverantwortlich && form.faecher.length === 0) {
    return 'Bitte mindestens ein Fach auswählen oder den Haken bei „Fachverantwortliche(r)“ entfernen.'
  }
  return ''
})

async function submit(): Promise<void> {
  errorMessage.value = ''
  successMessage.value = ''

  if (validationError.value) {
    errorMessage.value = validationError.value
    return
  }

  saving.value = true

  try {
    const daten = {
      kuerzel: form.kuerzel.trim(),
      name: form.name.trim(),
      email: form.email.trim(),
      wochenstunden: Number(form.wochenstunden),
      karenz_von: form.karenz_von || null,
      karenz_bis: form.karenz_bis || null,
      teilzeit_hinweis: form.teilzeit_hinweis.trim() || null,
      faecher: form.fachverantwortlich ? [...form.faecher] : [],
    }

    if (editId.value !== null) {
      const updated = await store.updateTeacher(editId.value, daten)
      successMessage.value = `Lehrer ${updated.name} wurde aktualisiert.`
    } else {
      const created = await store.createTeacher(daten)
      successMessage.value = `Lehrer ${created.name} wurde angelegt.`
    }

    resetForm()
  } catch (e) {
    errorMessage.value = e instanceof Error ? e.message : 'Unbekannter Fehler.'
  } finally {
    saving.value = false
  }
}

function resetForm(): void {
  form.kuerzel = ''
  form.name = ''
  form.email = ''
  form.wochenstunden = ''
  form.fachverantwortlich = false
  form.faecher = []
  form.karenz_von = ''
  form.karenz_bis = ''
  form.teilzeit_hinweis = ''
  editId.value = null
}

function formatDate(value: string | null): string {
  if (!value) return '–'
  const [year, month, day] = value.split('-')
  return `${day}.${month}.${year}`
}

async function ladeFaecher(): Promise<void> {
  faecherLaden.value = true
  faecherFehler.value = ''
  try {
    const response = await fetch(`${API}/faecher`)
    if (!response.ok) throw new Error()
    faecher.value = await response.json()
  } catch {
    faecherFehler.value = 'Fächer konnten nicht geladen werden.'
  } finally {
    faecherLaden.value = false
  }
}

function toggleDetails(id: number): void {
  offeneZeilen.value = offeneZeilen.value.includes(id)
    ? offeneZeilen.value.filter((offen) => offen !== id)
    : [...offeneZeilen.value, id]
}

function bearbeiten(teacher: Teacher): void {
  editId.value = teacher.id

  form.kuerzel = teacher.kuerzel
  form.name = teacher.name
  form.email = teacher.email
  form.wochenstunden = String(teacher.wochenstunden)
  form.karenz_von = teacher.karenz_von ?? ''
  form.karenz_bis = teacher.karenz_bis ?? ''
  form.teilzeit_hinweis = teacher.teilzeit_hinweis ?? ''

  form.fachverantwortlich = (teacher.faecher?.length ?? 0) > 0
  form.faecher = teacher.faecher?.map(fach => fach.id) ?? []

  errorMessage.value = ''
  successMessage.value = ''

  window.scrollTo({ top: 0, behavior: 'smooth' })
}

async function loeschen(id: number, kuerzel: string, name: string): Promise<void> {
  if (!window.confirm(`${name} (${kuerzel}) wirklich löschen?`)) return

  listenFehler.value = ''
  listenErfolg.value = ''
  loeschtId.value = id
  try {
    const response = await fetch(`${API}/teacher/${id}`, { method: 'DELETE' })
    if (!response.ok) {
      const daten = await response.json().catch(() => null)
      throw new Error(daten?.fehler?.join(' ') || 'Lehrer konnte nicht gelöscht werden.')
    }
    listenErfolg.value = `Lehrer ${kuerzel} (${name}) wurde gelöscht.`
    await store.fetchTeachers()
  } catch (e) {
    listenFehler.value = e instanceof Error ? e.message : 'Lehrer konnte nicht gelöscht werden.'
  } finally {
    loeschtId.value = null
  }
}

onMounted(async () => {
  void ladeFaecher()
  try {
    await store.fetchTeachers()
  } catch (e) {
    errorMessage.value = e instanceof Error ? e.message : 'Lehrer konnten nicht geladen werden.'
  }
})

function logout() {
  router.push('/anmeldung')
}
</script>

<template>
  <div>
    <AppHeader titel="Lehrer" @logout="logout" />

    <main>
      <div>
        <button type="button" @click="router.back()">Zurück zur Übersicht</button>
      </div>

      <div class="banner">
        <p>Im Schuljahr 2025/26 gab es 4 Lehrer.</p>
        <div class="banner-actions">
          <button type="button">Ansehen</button>
          <button type="button" class="primary">Aus 2025/26 übernehmen</button>
        </div>
      </div>

      <section class="card">
        <header class="card-header">
          <h2>{{ editId !== null ? 'Lehrer bearbeiten' : 'Lehrer erstellen' }}</h2>
        </header>

        <form class="card-body" novalidate @submit.prevent="submit">
          <div class="grid">
            <label class="span-1">
              Kürzel
              <input v-model="form.kuerzel" type="text" maxlength="3" :disabled="saving" />
            </label>

            <label class="span-3">
              Name
              <input v-model="form.name" type="text" maxlength="255" :disabled="saving" />
            </label>

            <label class="span-3">
              E-Mail
              <input v-model="form.email" type="email" :disabled="saving" />
            </label>

            <label class="span-1">
              Wochenstd.
              <input
                v-model="form.wochenstunden"
                type="number"
                min="0"
                max="40"
                step="1"
                :disabled="saving"
              />
            </label>

            <label class="span-2">
              Karenz von
              <input v-model="form.karenz_von" type="date" :disabled="saving" />
            </label>

            <label class="span-2">
              Karenz bis
              <input v-model="form.karenz_bis" type="date" :disabled="saving" />
            </label>

            <label class="span-4">
              Teilzeit-Hinweis
              <input v-model="form.teilzeit_hinweis" type="text" maxlength="255" :disabled="saving" />
            </label>

            <label class="check span-4">
              <input v-model="form.fachverantwortlich" type="checkbox" :disabled="saving" />
              Fachverantwortliche(r)
            </label>

            <fieldset v-if="form.fachverantwortlich" class="faecher span-4" :disabled="saving">
              <legend>Fachverantwortlich für</legend>

              <p v-if="faecherLaden" class="hint">Lade Fächer …</p>
              <p v-else-if="faecherFehler" class="hint">
                {{ faecherFehler }}
                <button type="button" class="link" @click="ladeFaecher">Erneut versuchen</button>
              </p>
              <p v-else-if="faecher.length === 0" class="hint">
                Noch keine Fächer angelegt – zuerst unter
                <RouterLink class="link" to="/faecher">Fächer</RouterLink> anlegen.
              </p>
              <div v-else class="chips">
                <label v-for="fach in faecher" :key="fach.id" class="check chip">
                  <input v-model="form.faecher" type="checkbox" :value="fach.id" />
                  {{ fach.name }}
                </label>
              </div>
            </fieldset>
          </div>

          <p v-if="errorMessage" class="message error" role="alert">{{ errorMessage }}</p>
          <p v-if="successMessage" class="message success" role="status">{{ successMessage }}</p>

          <div class="form-footer">
            <p class="hint">→ Lehrer erhält E-Mail mit OTP zur Anmeldung</p>
            <button class="primary" type="submit" :disabled="saving">
              {{
                saving
                  ? 'Speichern …'
                  : editId !== null
                    ? 'Änderungen speichern'
                    : 'Speichern'
              }}
            </button>
            <button v-if="editId !== null" type="button" @click="resetForm">
              Abbrechen
            </button>
          </div>
        </form>
      </section>

      <section class="card">
        <header class="card-header">
          <h2>Angelegte Lehrer</h2>
          <span class="count">({{ store.teachers.length }})</span>
        </header>

        <p v-if="listenFehler" class="message error listen-meldung" role="alert">{{ listenFehler }}</p>
        <p v-if="listenErfolg" class="message success listen-meldung" role="status">
          {{ listenErfolg }}
        </p>

        <p v-if="store.loading" class="card-body">Lade Lehrer …</p>
        <p v-else-if="store.teachers.length === 0" class="card-body hint">
          Noch keine Lehrer angelegt.
        </p>

        <div v-else class="tabelle">
          <table>
            <thead>
              <tr>
                <th>Kürzel</th>
                <th>Name</th>
                <th>E-Mail</th>
                <th>Std.</th>
                <th>Fachverantwortlich für</th>
                <th>Details</th>
                <th>Bearbeiten</th>
                <th>Löschen</th>
              </tr>
            </thead>
            <tbody>
              <template v-for="teacher in store.teachers" :key="teacher.id">
                <tr>
                  <td>{{ teacher.kuerzel }}</td>
                  <td>{{ teacher.name }}</td>
                  <td>{{ teacher.email }}</td>
                  <td>{{ teacher.wochenstunden }}</td>
                  <td>
                    <div v-if="teacher.faecher?.length" class="tags">
                      <span v-for="fach in teacher.faecher" :key="fach.id" class="tag">
                        {{ fach.name }}
                      </span>
                    </div>
                    <template v-else>–</template>
                  </td>
                  <td>
                    <button
                      v-if="teacher.karenz_von || teacher.karenz_bis || teacher.teilzeit_hinweis"
                      type="button"
                      class="klein"
                      :aria-expanded="offeneZeilen.includes(teacher.id)"
                      :aria-label="`Karenz und Hinweis von ${teacher.name}`"
                      @click="toggleDetails(teacher.id)"
                    >
                      <span class="pfeil" aria-hidden="true">▸</span>
                    </button>
                    <template v-else>–</template>
                  </td>
                  <td>
                    <button
                      type="button"
                      class="klein"
                      :disabled="saving || loeschtId !== null"
                      @click="bearbeiten(teacher)"
                    >
                      ✏️
                    </button>
                  </td>
                  <td>
                    <button
                      type="button"
                      class="klein loeschen"
                      :disabled="loeschtId !== null"
                      :aria-label="`${teacher.name} löschen`"
                      @click="loeschen(teacher.id, teacher.kuerzel, teacher.name)"
                    >
                      {{ loeschtId === teacher.id ? '🗑️ …' : '🗑️' }}
                    </button>
                  </td>
                </tr>
                <tr v-if="offeneZeilen.includes(teacher.id)" class="details">
                  <td colspan="8">
                    <dl>
                      <div>
                        <dt>Karenz</dt>
                        <dd>
                          <template v-if="teacher.karenz_von || teacher.karenz_bis">
                            {{ formatDate(teacher.karenz_von) }} -
                            {{ formatDate(teacher.karenz_bis) }}
                          </template>
                          <template v-else>–</template>
                        </dd>
                      </div>
                      <div>
                        <dt>Hinweis</dt>
                        <dd>{{ teacher.teilzeit_hinweis || '–' }}</dd>
                      </div>
                    </dl>
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
</template>

<style scoped>
h2 {
  color: var(--farbe-text);
  font-weight: 700;
}

/* Seite */
main {
  max-width: 1100px;
  margin: 0 auto;
  padding: 48px 24px;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

/* Banner */
.banner {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  padding: 16px 20px;
  background: var(--farbe-oberflaeche-sanft);
  border: 1px solid var(--farbe-primaer-hell);
  border-radius: 12px;
  font-size: 0.9rem;
}

.banner-actions {
  display: flex;
  gap: 12px;
}

/* Karte mit gelbem Balken */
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

/* Formular */
.grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
}

.span-1 { grid-column: span 1; }
.span-2 { grid-column: span 2; }
.span-3 { grid-column: span 3; }
.span-4 { grid-column: span 4; }

@media (max-width: 700px) {
  .grid > * { grid-column: 1 / -1; }
  .banner,
  .form-footer { flex-direction: column; align-items: stretch; }
}

label {
  display: flex;
  flex-direction: column;
  gap: 9px;
  font-size: 13px;
  font-weight: 650;
}

label.check {
  flex-direction: row;
  align-items: center;
  gap: 12px;
}

/* Input-Design wie bei Abteilungen */
input {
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
input:focus {
  border-color: var(--farbe-primaer);
}

input:focus {
  box-shadow: 0 0 0 3px var(--farbe-primaer-hell);
}

input:focus-visible {
  outline: 3px solid var(--farbe-fokus);
  outline-offset: 3px;
}

/* muss nach der input-Regel stehen */
input[type='checkbox'] {
  width: 18px;
  height: 18px;
  min-height: 0;
  padding: 0;
  accent-color: var(--farbe-primaer);
}

/* Fachverantwortlich für */
.faecher {
  min-width: 0;
  margin: 0;
  padding: 0;
  border: 0;
}

.faecher legend {
  margin-bottom: 14px;
  padding: 0;
  font-size: 13px;
  font-weight: 650;
}

.chips,
.tags {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

label.chip {
  padding: 10px 14px;
  border: 1px solid var(--farbe-rahmen);
  border-radius: 9px;
  cursor: pointer;
}

label.chip:hover,
label.chip:has(input:checked) {
  border-color: var(--farbe-primaer);
}

label.chip:has(input:checked) {
  background: var(--farbe-oberflaeche-sanft);
}

.link,
button.link,
button.link:hover:not(:disabled) {
  padding: 0;
  border: 0;
  background: none;
  color: #7d5a14;
  font-size: inherit;
  font-weight: 700;
  text-decoration: underline;
}

.form-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  margin-top: 24px;
}

.hint {
  color: var(--farbe-text-sekundaer);
  font-size: 0.85rem;
}

/* Buttons */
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

/* Disabled-Zustand mit Animation wie bei Abteilungen/Fristen */
button:disabled,
input:disabled,
button:disabled:hover,
input:disabled:hover {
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
  input:disabled {
    animation: none;
  }
}

/* Meldungen */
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

.listen-meldung {
  margin: 20px 32px;
}

/* Tabelle */
.tabelle {
  overflow-x: auto;
}

th:nth-child(7),
td:nth-child(7) {
  text-align: center;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th,
td {
  text-align: left;
  padding: 14px 16px;
  border-bottom: 1px solid var(--farbe-rahmen);
  font-size: 0.9rem;
}

th {
  font-size: 0.85rem;
  font-weight: 700;
}

th:first-child,
td:first-child {
  padding-left: 32px;
}

th:last-child,
td:last-child {
  padding-right: 32px;
}

.tags {
  gap: 6px;
}

.tag {
  padding: 3px 10px;
  background: var(--farbe-oberflaeche-sanft);
  border: 1px solid var(--farbe-primaer-hell);
  border-radius: 999px;
  font-size: 0.8rem;
}

button.klein {
  padding: 7px 12px;
  border-radius: 9px;
  font-size: 0.8rem;
  white-space: nowrap;
}

button.loeschen:not(:disabled) {
  color: #a12626;
}

.pfeil {
  display: inline-block;
  transition: transform 0.2s ease;
}

button[aria-expanded='true'] .pfeil {
  transform: rotate(90deg);
}

.details td {
  background: var(--farbe-oberflaeche-sanft);
}

.details dl {
  display: flex;
  flex-wrap: wrap;
  gap: 12px 48px;
  margin: 0;
}

.details dt {
  font-size: 0.8rem;
  font-weight: 700;
}

.details dd {
  margin: 4px 0 0;
}

tbody tr:last-child td {
  border-bottom: 0;
}

tbody tr:hover {
  background: var(--farbe-oberflaeche-sanft);
}
</style>