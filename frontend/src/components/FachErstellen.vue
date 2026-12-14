<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import { onBeforeRouteLeave, useRouter } from 'vue-router';
import { useFachStore } from '@/stores/FachStore.ts';
import AppHeader from '@/components/AppHeader.vue';
import AppFooter from '@/components/AppFooter.vue';

const router = useRouter();
const store = useFachStore();
const result = ref({ ok: false, message: '' });

const hasChanges = computed(() => {
  return store.form.name !== '' || store.form.abteilungen.length > 0 || store.form.schulstufen.length > 0
    || store.form.wochenstunden !== '' || store.form.gruppenteiler !== '';
});

onMounted(() => {
  store.fetchAbteilungen();
});

onBeforeRouteLeave(() => {
  if (!hasChanges.value) return true;
  return confirm('Es gibt nicht gespeicherte Änderungen. Seite trotzdem verlassen?');
});

const handleSave = async () => {
  result.value = await store.createFach();
};
</script>

<template>
  <AppHeader titel="Fächer" @logout="router.push('/anmeldung')" />

  <main>
    <form @submit.prevent="handleSave">
      <label>Name <input v-model="store.form.name" type="text"></label>

      <label>Art
        <select v-model="store.form.art">
          <option>Theorie</option>
          <option>Labor</option>
          <option>Theorie/Labor</option>
        </select>
      </label>

      <p>Abteilungen</p>
      <label v-for="a in store.abteilungen" :key="a.id">
        <input v-model="store.form.abteilungen" type="checkbox" :value="a.id"> {{ a.name }}
      </label>

      <p>Schulstufen</p>
      <label v-for="s in [1, 2, 3, 4, 5]" :key="s">
        <input v-model="store.form.schulstufen" type="checkbox" :value="s"> {{ s }}
      </label>

      <label>Wochenstunden <input v-model="store.form.wochenstunden" type="number"></label>
      <label>Gruppenteiler <input v-model="store.form.gruppenteiler" type="number"></label>

      <p v-if="result.message" :class="result.ok ? 'erfolg' : 'fehler'">{{ result.message }}</p>
      <p v-if="hasChanges" class="hinweis">Nicht gespeicherte Änderungen</p>

      <button type="submit">Speichern</button>
    </form>
  </main>

  <AppFooter @zurueck="router.push('/admin/klassen')" @weiter="router.push('/admin/lehrer')" />
</template>

<style scoped>
main {
  max-width: 1100px;
  margin: 0 auto;
  padding: 40px 28px;
}

label {
  display: block;
  margin-bottom: 10px;
}

.erfolg {
  color: #166534;
}

.fehler {
  color: #b91c1c;
}

.hinweis {
  color: #92400e;
}
</style>
