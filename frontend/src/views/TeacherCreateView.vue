<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import { useTeacherStore } from '@/stores/teacherStore.ts'

const store = useTeacherStore()
const router = useRouter()

const form = reactive({
  kuerzel: '',
  name: '',
  email: '',
  wochenstunden: '',
  fachverantwortlich: false,
  karenz_von: '',
  karenz_bis: '',
  teilzeit_hinweis: '',
})

const saving = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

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
    const created = await store.createTeacher({
      kuerzel: form.kuerzel.trim(),
      name: form.name.trim(),
      email: form.email.trim(),
      wochenstunden: Number(form.wochenstunden),
      karenz_von: form.karenz_von || null,
      karenz_bis: form.karenz_bis || null,
      teilzeit_hinweis: form.teilzeit_hinweis.trim() || null,
    })
    successMessage.value = `Lehrer ${created.kuerzel} (${created.name}) wurde angelegt.`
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
  form.karenz_von = ''
  form.karenz_bis = ''
  form.teilzeit_hinweis = ''
}

function formatDate(value: string | null): string {
  if (!value) return '–'
  const [year, month, day] = value.split('-')
  return `${day}.${month}.${year}`
}

onMounted(async () => {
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
          <h2>Lehrer erstellen</h2>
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
          </div>

          <p v-if="errorMessage" class="message error" role="alert">{{ errorMessage }}</p>
          <p v-if="successMessage" class="message success" role="status">{{ successMessage }}</p>

          <div class="form-footer">
            <p class="hint">→ Lehrer erhält E-Mail mit OTP zur Anmeldung</p>
            <button class="primary" type="submit" :disabled="saving">
              {{ saving ? 'Speichern …' : 'Speichern' }}
            </button>
          </div>
        </form>
      </section>

      <section class="card">
        <header class="card-header">
          <h2>Angelegte Lehrer</h2>
          <span class="count">({{ store.teachers.length }})</span>
        </header>

        <p v-if="store.loading" class="card-body">Lade Lehrer …</p>
        <p v-else-if="store.teachers.length === 0" class="card-body hint">
          Noch keine Lehrer angelegt.
        </p>

        <table v-else>
          <thead>
            <tr>
              <th>Kürzel</th>
              <th>Name</th>
              <th>E-Mail</th>
              <th>Std.</th>
              <th>Karenz</th>
              <th>Hinweis</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="teacher in store.teachers" :key="teacher.id">
              <td>{{ teacher.kuerzel }}</td>
              <td>{{ teacher.name }}</td>
              <td>{{ teacher.email }}</td>
              <td>{{ teacher.wochenstunden }}</td>
              <td>
                <template v-if="teacher.karenz_von || teacher.karenz_bis">
                  {{ formatDate(teacher.karenz_von) }} – {{ formatDate(teacher.karenz_bis) }}
                </template>
                <template v-else>–</template>
              </td>
              <td>{{ teacher.teilzeit_hinweis ?? '–' }}</td>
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

/* Tabelle */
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