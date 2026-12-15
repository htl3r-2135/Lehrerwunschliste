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
  <div class="faecher-seite">
    <AppHeader titel="Fächer" @logout="router.push('/anmeldung')" />

    <main>
      <button type="button" class="zurueck" :disabled="store.loading"
        @click="router.push('/admin')">Zurück zur Übersicht</button>

      <section class="karte">
        <h3>Fach erstellen</h3>
        <form class="inhalt" novalidate @submit.prevent="handleSave">
          <div class="formular-grid">
            <div class="feld">
              <label for="fachname">Name</label>
              <input id="fachname" v-model="store.form.name" type="text" maxlength="100"
                placeholder="z. B. Mathematik" autocomplete="off" :disabled="store.loading">
            </div>

            <div class="feld">
              <label for="fachart">Art</label>
              <select id="fachart" v-model="store.form.art" :disabled="store.loading">
                <option>Theorie</option>
                <option>Labor</option>
                <option>Theorie/Labor</option>
              </select>
            </div>

            <fieldset class="feld feld-breit">
              <legend>Abteilungen</legend>
              <div class="auswahl">
                <label v-for="a in store.abteilungen" :key="a.id" class="option">
                  <input v-model="store.form.abteilungen" type="checkbox" :value="a.id" :disabled="store.loading">
                  <span>{{ a.name }}</span>
                </label>
              </div>
            </fieldset>

            <fieldset class="feld feld-breit">
              <legend>Schulstufen</legend>
              <div class="auswahl">
                <label v-for="s in [1, 2, 3, 4, 5]" :key="s" class="option">
                  <input v-model="store.form.schulstufen" type="checkbox" :value="s" :disabled="store.loading">
                  <span>{{ s }}</span>
                </label>
              </div>
            </fieldset>

            <div class="feld">
              <label for="wochenstunden">Wochenstunden</label>
              <input id="wochenstunden" v-model="store.form.wochenstunden" type="number" min="1" max="20"
                :disabled="store.loading">
            </div>

            <div class="feld">
              <label for="gruppenteiler">Gruppenteiler (Anz. Schüler/Lehrer) – optional</label>
              <input id="gruppenteiler" v-model="store.form.gruppenteiler" type="number" min="1" max="40"
                :disabled="store.loading">
            </div>
          </div>

          <div class="aktionen">
            <p v-if="result.message" class="meldung" :class="result.ok ? 'erfolg' : 'fehler'" role="status">
              {{ result.message }}
            </p>
            <p v-if="hasChanges" class="hinweis">Nicht gespeicherte Änderungen</p>
            <button class="primaer speichern" type="submit" :disabled="store.loading">
              {{ store.loading ? 'Wird gespeichert …' : 'Speichern' }}
            </button>
          </div>
        </form>
      </section>
    </main>

    <AppFooter @zurueck="router.push('/admin/klassen')" @weiter="router.push('/admin/lehrer')" />
  </div>
</template>

<style>
@import '@/assets/main.css';

.faecher-seite {
  min-height: 100vh;
  background: #f8f7f2;
  color: #292a26;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Inter, Arial, sans-serif;
  font-size: 14px;
  line-height: 1.5;
}

.faecher-seite *,
.faecher-seite *::before,
.faecher-seite *::after {
  box-sizing: border-box;
}

.faecher-seite header h2,
.faecher-seite header button {
  color: #292a26;
}

.faecher-seite main {
  display: flex;
  flex-direction: column;
  width: 100%;
  max-width: 1100px;
  margin: 0 auto;
  padding: 55px 28px 90px;
}

.faecher-seite main > button.zurueck {
  align-self: flex-start;
  margin-bottom: 30px;
}

.faecher-seite button,
.faecher-seite footer button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 43px;
  padding: 11px 22px;
  font-family: inherit;
  font-size: 13px;
  font-weight: 700;
  background: #fffefa;
  color: #292a26;
  border: 1px solid #ede9dd;
  border-radius: 9px;
  cursor: pointer;
  transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
}

.faecher-seite button:hover:not(:disabled),
.faecher-seite footer button:hover:not(:disabled) {
  background: #fffbeb;
  border-color: #e2b444;
}

.faecher-seite button:active:not(:disabled) {
  transform: translateY(1px);
}

.faecher-seite button.primaer,
.faecher-seite .speichern {
  min-width: 135px;
  background: #e2b444;
  border-color: #e2b444;
  font-weight: 750;
  box-shadow: 0 4px 12px rgb(63 54 27 / 5%);
}

.faecher-seite button.primaer:hover:not(:disabled),
.faecher-seite .speichern:hover:not(:disabled) {
  background: #d3a32e;
  border-color: #d3a32e;
}

.faecher-seite .karte {
  width: 100%;
  background: #fffefa;
  border: 1px solid #ede9dd;
  border-radius: 15px;
  box-shadow: 0 7px 24px rgb(63 54 27 / 5%);
  overflow: hidden;
}

.faecher-seite .karte h3 {
  position: relative;
  margin: 0;
  padding: 27px 32px;
  font-size: 21px;
  font-weight: 750;
  letter-spacing: -0.5px;
  line-height: 1.3;
  border-bottom: 1px solid #ede9dd;
}

.faecher-seite .karte h3::before {
  content: '';
  position: absolute;
  left: 0;
  top: 26px;
  bottom: 26px;
  width: 4px;
  background: #e2b444;
  border-radius: 0 3px 3px 0;
}

.faecher-seite .inhalt {
  padding: 28px 32px 30px;
}

.faecher-seite .formular-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 22px;
}

.faecher-seite .feld {
  min-width: 0;
}

.faecher-seite .feld-breit {
  grid-column: 1 / -1;
}

.faecher-seite fieldset {
  margin: 0;
  padding: 0;
  border: 0;
}

.faecher-seite label,
.faecher-seite legend {
  display: block;
  margin-bottom: 9px;
  padding: 0;
  font-size: 13px;
  font-weight: 650;
}

.faecher-seite input[type='text'],
.faecher-seite input[type='number'],
.faecher-seite select {
  width: 100%;
  min-height: 45px;
  padding: 11px 15px;
  background: #fffefa;
  color: #292a26;
  border: 1px solid #ede9dd;
  border-radius: 9px;
  font-family: inherit;
  font-size: 14px;
  font-weight: 550;
  outline: none;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.faecher-seite input::placeholder {
  color: #77766d;
  opacity: 0.8;
}

.faecher-seite input:hover:not(:disabled),
.faecher-seite input:focus,
.faecher-seite select:hover:not(:disabled),
.faecher-seite select:focus {
  border-color: #e2b444;
}

.faecher-seite input:focus,
.faecher-seite select:focus {
  box-shadow: 0 0 0 3px #fff2c9;
}

.faecher-seite .auswahl {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.faecher-seite .option {
  margin: 0;
  cursor: pointer;
}

.faecher-seite .option input {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}

.faecher-seite .option span {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 43px;
  min-width: 62px;
  padding: 9px 14px;
  background: #fffefa;
  border: 1px solid #ede9dd;
  border-radius: 9px;
  font-size: 13px;
  transition: background-color 0.2s ease, border-color 0.2s ease;
}

.faecher-seite .option input:checked + span {
  background: #fff2c9;
  border-color: #e2b444;
  color: #816013;
}

.faecher-seite .option input:focus-visible + span {
  outline: 3px solid rgb(226 180 68 / 23%);
  outline-offset: 3px;
}

.faecher-seite .aktionen {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 16px;
  margin-top: 28px;
}

.faecher-seite .meldung,
.faecher-seite .hinweis {
  margin: 0 auto 0 0;
  padding: 10px 16px;
  border-radius: 9px;
  font-size: 14px;
  font-weight: 650;
}

.faecher-seite .meldung.erfolg {
  background: #eaf1e6;
  color: #55734f;
}

.faecher-seite .meldung.fehler {
  background: #fbe9dd;
  color: #9c582f;
}

.faecher-seite .hinweis {
  background: #fff2c9;
  color: #816013;
}

.faecher-seite button:focus-visible,
.faecher-seite input:focus-visible,
.faecher-seite select:focus-visible {
  outline: 3px solid rgb(226 180 68 / 23%);
  outline-offset: 3px;
}

.faecher-seite button:disabled,
.faecher-seite input:disabled,
.faecher-seite select:disabled,
.faecher-seite button:disabled:hover,
.faecher-seite input:disabled:hover,
.faecher-seite select:disabled:hover {
  background-color: #efefef;
  background-image: repeating-linear-gradient(135deg,
      rgba(255, 255, 255, 0.2) 0 12px,
      transparent 12px 24px);
  background-size: 34px 34px;
  border-color: #afafaf;
  color: #afafaf;
  cursor: not-allowed;
  animation: slide-bg 10s linear infinite;
}

.faecher-seite .option input:disabled + span {
  background: #efefef;
  border-color: #afafaf;
  color: #afafaf;
  cursor: not-allowed;
  animation: slide-bg 10s linear infinite;
  background-image: repeating-linear-gradient(135deg,
      rgba(255, 255, 255, 0.2) 0 12px,
      transparent 12px 24px);
  background-size: 34px 34px;
}

@keyframes slide-bg {
  from { background-position: 0 0; }
  to { background-position: 300px 300px; }
}

@media (max-width: 800px) {
  .faecher-seite main {
    padding: 40px 24px 70px;
  }
}

@media (max-width: 600px) {
  .faecher-seite main {
    padding: 32px 18px 60px;
  }

  .faecher-seite main > button.zurueck {
    margin-bottom: 22px;
  }

  .faecher-seite .karte {
    border-radius: 11px;
  }

  .faecher-seite .karte h3 {
    padding: 22px 20px;
    font-size: 19px;
  }

  .faecher-seite .karte h3::before {
    top: 21px;
    bottom: 21px;
  }

  .faecher-seite .inhalt {
    padding: 22px 20px;
  }

  .faecher-seite .formular-grid {
    grid-template-columns: 1fr;
  }

  .faecher-seite .feld-breit {
    grid-column: auto;
  }

  .faecher-seite .aktionen {
    flex-direction: column;
    align-items: stretch;
  }

  .faecher-seite .meldung,
  .faecher-seite .hinweis {
    margin: 0;
  }

  .faecher-seite .speichern {
    width: 100%;
  }
}

@media (prefers-reduced-motion: reduce) {
  .faecher-seite * {
    transition: none !important;
    animation: none !important;
  }
}
</style>
