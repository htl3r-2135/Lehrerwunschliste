<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { FRIST_ROLLEN } from '@/types/frist'
import { ladeSchuljahr } from '@/services/schuljahrService'
import AppHeader from '@/components/AppHeader.vue'
import { useFristenStore } from '@/stores/fristenStore'

const router = useRouter()
const store = useFristenStore()

const schuljahr = ref("");
const meldung = ref<{ typ: 'erfolg' | 'fehler'; text: string } | null>(null)

const hatAenderungen = computed(() =>
  FRIST_ROLLEN.some(({ rolle }) => (store.eingaben[rolle] || null) !== store.gespeichert[rolle]),
)

function formatiere(iso: string | null): string {
  if (!iso) return '–'
  const [j, m, t] = iso.split('-')
  return `${t}.${m}.${j}`
}

onMounted(async () => {
  try {
    await store.fetchFristen()
    schuljahr.value = (await ladeSchuljahr())[0].bezeichnung;
  } catch {
    meldung.value = { typ: 'fehler', text: 'Die Fristen konnten nicht geladen werden.' }
  }
})

async function speichern() {
  meldung.value = null
  try {
    await store.saveFristen()
    meldung.value = { typ: 'erfolg', text: 'Die Fristen wurden gespeichert.' }
  } catch {
    meldung.value = { typ: 'fehler', text: 'Speichern fehlgeschlagen. Bitte erneut versuchen.' }
  }
}

function zurueck() {
  router.push('/admin')
}

function logout() {
  // TODO: LOGOUT LOGIC
  router.push('/anmeldung')
}
</script>

<template>
  <div class="fristen-seite">
    <AppHeader titel="Fristen" @logout="logout" />

    <main>
      <button type="button" class="zurueck" @click="zurueck" :disabled="store.loading">Zurück zur Übersicht</button>

      <form class="karte" @submit.prevent="speichern">
        <h3>Fristen eintragen</h3>

        <p v-if="store.loading && store.operation === 'fetch'" class="hinweis">
          Fristen werden geladen …
        </p>
        <p v-else-if="store.loading && store.operation === 'save'" class="hinweis">
          Fristen werden gespeichert …
        </p>

        <template v-else>
          <div v-for="({ rolle, label }, i) in FRIST_ROLLEN" :key="rolle" class="frist">
            <div class="frist-text">
              <label :for="`frist-${rolle}`">{{ i + 1 }}. {{ label }}</label>
              <span class="frist-gespeichert">
                Gespeichert: <strong>{{ formatiere(store.gespeichert[rolle]) }}</strong>
              </span>
            </div>
            <input :id="`frist-${rolle}`" v-model="store.eingaben[rolle]" type="date" :disabled="store.loading" />
          </div>
        </template>
      </form>

      <div class="aktionen">
        <p v-if="meldung" class="meldung" :class="meldung.typ" :role="meldung.typ === 'fehler' ? 'alert' : 'status'">
          {{ meldung.text }}
        </p>
        <button id="speichern" type="button" :disabled="store.loading" @click="speichern">
          {{ store.operation === 'save' ? 'Speichert …' : 'Speichern' }}
        </button>
      </div>
    </main>
  </div>
</template>

<style scoped>
@import '@/assets/main.css';

.fristen-seite {
  min-height: 100vh;
  background: #f8f7f2;
  color: #292a26;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Inter, Arial, sans-serif;
  font-size: 14px;
  line-height: 1.5;
}

.fristen-seite *,
.fristen-seite *::before,
.fristen-seite *::after {
  box-sizing: border-box;
}

/* TOPBAR */
header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  width: 100%;
  min-height: 88px;
  padding: 20px max(28px, calc((100vw - 1100px) / 2));
  background: #fffefa;
  border-bottom: 1px solid #ede9dd;
}

header h2 {
  margin: 0;
  font-size: 21px;
  font-weight: 750;
  letter-spacing: -0.5px;
  line-height: 1.3;
}

/* BUTTONS */
button {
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
  transition:
    background-color 0.2s ease,
    border-color 0.2s ease,
    box-shadow 0.2s ease,
    transform 0.2s ease;
}

button:hover:not(:disabled) {
  background: #fffbeb;
  border-color: #e2b444;
}

button:active:not(:disabled) {
  transform: translateY(1px);
}

button:disabled {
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
  animation: slide-bg 1.5s linear infinite;
}

input[type='date']:disabled {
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
  animation: slide-bg 1.5s linear infinite;
}

button:focus-visible,
input:focus-visible {
  outline: 3px solid rgb(226 180 68 / 23%);
  outline-offset: 3px;
}

/* HAUPTBEREICH */
main {
  display: flex;
  flex-direction: column;
  align-items: stretch;
  width: 100%;
  max-width: 1100px;
  margin: 0 auto;
  padding: 55px 28px 90px;
}

.zurueck {
  align-self: flex-start;
  min-width: 90px;
  margin-bottom: 30px;
}

/* KARTE */
.karte {
  width: 100%;
  background: #fffefa;
  border: 1px solid #ede9dd;
  border-radius: 15px;
  box-shadow: 0 7px 24px rgb(63 54 27 / 5%);
  overflow: hidden;
}

.karte h3 {
  position: relative;
  margin: 0;
  padding: 27px 32px;
  font-size: 21px;
  font-weight: 750;
  letter-spacing: -0.5px;
  line-height: 1.3;
  border-bottom: 1px solid #ede9dd;
}

.karte h3::before {
  content: '';
  position: absolute;
  left: 0;
  top: 26px;
  bottom: 26px;
  width: 4px;
  background: #e2b444;
  border-radius: 0 3px 3px 0;
}

.hinweis {
  margin: 0;
  padding: 32px;
  color: #77766d;
}

/* EINZELNE FRISTEN */
.frist {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 30px;
  min-height: 100px;
  padding: 22px 32px;
  background: #fffefa;
  border-bottom: 1px solid #ede9dd;
  transition: background-color 0.2s ease;
}

.frist:last-child {
  border-bottom: none;
}

.frist:hover {
  background: #fff8e4;
}

.frist-text {
  display: flex;
  flex: 1;
  flex-direction: column;
  gap: 4px;
}

.frist-text label {
  font-size: 15px;
  font-weight: 650;
  line-height: 1.5;
}

.frist-gespeichert {
  font-size: 13px;
  color: #77766d;
}

.frist-gespeichert strong {
  color: #816013;
}

/* DATUMSEINGABE */
input[type='date'] {
  width: 190px;
  min-height: 45px;
  flex-shrink: 0;
  padding: 11px 15px;
  background: #fffefa;
  color: #292a26;
  border: 1px solid #ede9dd;
  border-radius: 9px;
  font-family: inherit;
  font-size: 14px;
  font-weight: 550;
  outline: none;
  transition:
    border-color 0.2s ease,
    box-shadow 0.2s ease;
}

input[type='date']:hover,
input[type='date']:focus {
  border-color: #e2b444;
}

input[type='date']:focus {
  box-shadow: 0 0 0 3px #fff2c9;
}

/* AKTIONEN */
.aktionen {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 20px;
  margin-top: 25px;
}

.meldung {
  margin: 0;
  padding: 10px 16px;
  border-radius: 9px;
  font-weight: 600;
}

.meldung.erfolg {
  background: #eaf1e6;
  color: #55734f;
}

.meldung.fehler {
  background: #fbe9dd;
  color: #9c582f;
}

#speichern {
  min-width: 135px;
  min-height: 46px;
  padding: 13px 27px;
  background: #e2b444;
  color: #292a26;
  border: 1px solid #e2b444;
  border-radius: 9px;
  font-weight: 750;
  box-shadow: 0 4px 12px rgb(63 54 27 / 5%);
}

#speichern:hover:not(:disabled) {
  background: #d3a32e;
  border-color: #d3a32e;
}

#speichern:disabled {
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
  animation: slide-bg 1.5s linear infinite;
}

/* TABLET */
@media (max-width: 800px) {
  header {
    padding: 20px 24px;
  }

  main {
    padding: 40px 24px 70px;
  }

  .karte h3,
  .frist {
    padding: 20px 24px;
  }

  input[type='date'] {
    width: 165px;
  }
}

/* SMARTPHONE */
@media (max-width: 600px) {
  header {
    min-height: 74px;
    padding: 16px 18px;
  }

  header h2 {
    font-size: 16px;
  }

  main {
    padding: 32px 18px 60px;
  }

  .karte {
    border-radius: 11px;
  }

  .frist {
    flex-direction: column;
    align-items: stretch;
    gap: 13px;
    min-height: auto;
    padding: 20px;
  }

  input[type='date'] {
    width: 100%;
  }

  .aktionen {
    flex-direction: column-reverse;
    align-items: stretch;
  }

  #speichern {
    width: 100%;
  }
}

@media (prefers-reduced-motion: reduce) {
  .fristen-seite * {
    transition: none !important;
    animation: none !important;
  }
}

@keyframes slide-bg {
  from {
    background-position: 0 0;
  }

  to {
    background-position: 34px 34px;
  }
}
</style>
