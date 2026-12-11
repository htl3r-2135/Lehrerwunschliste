<script setup lang="ts">
import { ref } from 'vue'
import { useTeacherStore } from '@/stores/teacherStore'

const teacherStore = useTeacherStore()

const kuerzel = ref('')
const name = ref('')
const wochenstunden = ref<number | null>(null)
const karenz_von = ref('')
const karenz_bis = ref('')
const teilzeit_hinweis = ref('')

async function submit() {
  const teacher = {
    kuerzel: kuerzel.value,
    name: name.value,
    wochenstunden: wochenstunden.value,
    karenz_von: karenz_von.value || null,
    karenz_bis: karenz_bis.value || null,
    teilzeit_hinweis: teilzeit_hinweis.value || null
  }

  await teacherStore.createTeacher(teacher)
}
</script>

<template>
  <section class="page">
    <div class="page-heading">
      <div>
        <p class="eyebrow">ADMINISTRATION</p>
        <h1>Lehrer erstellen</h1>
        <p class="subheading">Neuen Lehrer hinzufügen.</p>
      </div>

      <button type="button">
        Zur Übersicht
      </button>
    </div>

    <form class="panel form-panel" @submit.prevent="submit">
      <h2>Lehrerdaten</h2>

      <div class="form-grid">
        <label class="field">
          <span>Lehrerkürzel</span>
          <input v-model="kuerzel" required />
        </label>

        <label class="field">
          <span>Name</span>
          <input v-model="name" required />
        </label>

        <label class="field">
          <span>Wochenstunden</span>
          <input
            v-model.number="wochenstunden"
            type="number"
            min="0"
            step="0.5"
          />
        </label>

        <label class="field">
          <span>Karenz von</span>
          <input v-model="karenz_von" type="date" />
        </label>

        <label class="field">
          <span>Karenz bis</span>
          <input v-model="karenz_bis" type="date" />
        </label>

        <label class="field">
          <span>Teilzeit-Hinweis</span>
          <input v-model="teilzeit_hinweis" />
        </label>
      </div>

      <p v-if="teacherStore.error" class="error">
        {{ teacherStore.error }}
      </p>

      <p v-if="teacherStore.message" class="success">
        {{ teacherStore.message }}
      </p>

      <div class="form-actions">
        <button type="button">
          Abbrechen
        </button>

        <button class="button button-primary" type="submit">
          Speichern
        </button>
      </div>
    </form>
  </section>
</template>