<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { useTeacherStore } from '@/stores/teacherStore.ts'

const store = useTeacherStore()

const form = reactive({
  kuerzel: '',
  name: '',
  email: '',
  wochenstunden: '',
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
</script>

<template>
  <main class="page">
    <h1>Lehrer anlegen</h1>

    <form class="card" novalidate @submit.prevent="submit">
      <div class="grid">
        <label>
          Kürzel *
          <input v-model="form.kuerzel" type="text" maxlength="3" placeholder="MUS" />
        </label>

        <label>
          Vor- und Nachname *
          <input v-model="form.name" type="text" maxlength="255" placeholder="Max Mustermann" />
        </label>

        <label class="wide">
          Schul-E-Mail (Microsoft) *
          <input v-model="form.email" type="email" placeholder="max.mustermann@schule.at" />
        </label>

        <label>
          Wochenstunden *
          <input v-model="form.wochenstunden" type="number" min="0" max="40" step="1" />
        </label>

        <label>
          Karenz von
          <input v-model="form.karenz_von" type="date" />
        </label>

        <label>
          Karenz bis
          <input v-model="form.karenz_bis" type="date" />
        </label>

        <label class="wide">
          Teilzeit-Hinweis
          <input v-model="form.teilzeit_hinweis" type="text" maxlength="255" />
        </label>
      </div>

      <p v-if="errorMessage" class="message error" role="alert">{{ errorMessage }}</p>
      <p v-if="successMessage" class="message success" role="status">{{ successMessage }}</p>

      <button type="submit" :disabled="saving">
        {{ saving ? 'Speichern …' : 'Lehrer speichern' }}
      </button>
    </form>

    <h2>Übersicht</h2>

    <p v-if="store.loading">Lade Lehrer …</p>
    <p v-else-if="store.teachers.length === 0">Noch keine Lehrer angelegt.</p>

    <table v-else class="card">
      <thead>
        <tr>
          <th>Kürzel</th>
          <th>Name</th>
          <th>E-Mail</th>
          <th>Wochenstd.</th>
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
  </main>
</template>

<style scoped>
.page {
  max-width: 960px;
  margin: 0 auto;
  padding: 24px 16px;
  background: #f5f6f8;
  color: #1f2933;
  min-height: 100vh;
  font-family: system-ui, sans-serif;
}

.card {
  background: #ffffff;
  border: 1px solid #d9dee5;
  border-radius: 8px;
  padding: 16px;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 12px;
}

.wide {
  grid-column: 1 / -1;
}

label {
  display: flex;
  flex-direction: column;
  gap: 4px;
  font-size: 0.9rem;
  font-weight: 600;
}

input {
  padding: 8px;
  border: 1px solid #b8c0cc;
  border-radius: 4px;
  font: inherit;
  font-weight: 400;
  background: #ffffff;
  color: inherit;
}

button {
  margin-top: 16px;
  padding: 10px 18px;
  border: 0;
  border-radius: 4px;
  background: #2563eb;
  color: #ffffff;
  font: inherit;
  cursor: pointer;
}

button:disabled {
  background: #93aee6;
  cursor: not-allowed;
}

.message {
  margin: 12px 0 0;
  padding: 8px 12px;
  border-radius: 4px;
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
  padding: 8px;
  border-bottom: 1px solid #e5e9ef;
}
</style>
