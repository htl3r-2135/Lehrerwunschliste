<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import { useAbteilungStore } from '@/stores/abteilungStore'
import type { Abteilung } from '@/services/abteilungService'
import AppFooter from '@/components/AppFooter.vue'

const router = useRouter()
const store = useAbteilungStore()
const neuerName = ref('')
const bearbeiteId = ref<number | null>(null)
const bearbeiteName = ref('')
const meldung = ref('')
const fehler = ref('')

async function laden() {
  fehler.value = ''
  try {
    await store.fetchAbteilungen()
  } catch (error) {
    fehler.value = error instanceof Error ? error.message : 'Abteilungen konnten nicht geladen werden.'
  }
}

onMounted(laden)

async function erstellen() {
  meldung.value = ''
  fehler.value = ''
  const name = neuerName.value.trim()

  if (!name) {
    fehler.value = 'Bitte einen Namen eingeben.'
    return
  }
  if (store.abteilungen.some((abteilung) => abteilung.name.toLowerCase() === name.toLowerCase())) {
    fehler.value = `Die Abteilung „${name}“ gibt es bereits.`
    return
  }

  try {
    await store.createAbteilung(name)
    neuerName.value = ''
    meldung.value = `Abteilung „${name}“ hinzugefügt.`
  } catch (error) {
    fehler.value = error instanceof Error ? error.message : 'Abteilung konnte nicht erstellt werden.'
  }
}

function bearbeitungStarten(abteilung: Abteilung) {
  bearbeiteId.value = abteilung.id
  bearbeiteName.value = abteilung.name
  meldung.value = ''
  fehler.value = ''
}

function bearbeitungAbbrechen() {
  bearbeiteId.value = null
  bearbeiteName.value = ''
}

async function aktualisieren() {
  if (bearbeiteId.value === null) return

  meldung.value = ''
  fehler.value = ''
  try {
    await store.updateAbteilung(bearbeiteId.value, bearbeiteName.value)
    bearbeitungAbbrechen()
    meldung.value = 'Abteilung wurde aktualisiert.'
  } catch (error) {
    fehler.value = error instanceof Error ? error.message : 'Abteilung konnte nicht aktualisiert werden.'
  }
}

async function loeschen(id: number) {
  const abteilung = store.abteilungen.find((eintrag) => eintrag.id === id)
  if (!abteilung) return
  if (abteilung.klassen > 0) {
    fehler.value = `„${abteilung.name}“ kann nicht gelöscht werden: ${abteilung.klassen} Klasse(n) gehören zu dieser Abteilung.`
    return
  }
  if (!window.confirm(`Abteilung „${abteilung.name}“ löschen?`)) return

  meldung.value = ''
  fehler.value = ''
  try {
    await store.deleteAbteilung(id)
    if (bearbeiteId.value === id) bearbeitungAbbrechen()
    meldung.value = `Abteilung „${abteilung.name}“ gelöscht.`
  } catch (error) {
    fehler.value = error instanceof Error ? error.message : 'Abteilung konnte nicht gelöscht werden.'
  }
}

function logout() {
  router.push('/anmeldung')
}

function zurueck() {
  router.push('/admin')
}
</script>

<template>
  <div class="abteilungen-seite">
    <AppHeader titel="Abteilungen" @logout="logout" />

    <main>
      <button type="button" class="zurueck" @click="zurueck" :disabled="store.loading">Zurück zur Übersicht</button>

      <p v-if="meldung" class="meldung" role="status">{{ meldung }}</p>
      <p v-if="fehler" class="meldung fehler" role="alert">{{ fehler }}</p>

      <section class="karte">
        <h3>Abteilung erstellen</h3>
        <form class="inhalt" novalidate @submit.prevent="erstellen">
          <div class="zeile">
            <div class="feld">
              <label for="abteilungsname">Name</label>
              <input id="abteilungsname" v-model="neuerName" type="text" maxlength="100" placeholder="z. B. NWT"
                autocomplete="off" :disabled="store.loading" />
            </div>
            <div class="feld fest">
              <button class="primaer" type="submit" :disabled="store.loading">
                {{ store.operation === 'create' ? 'Wird hinzugefügt …' : '+ Hinzufügen' }}
              </button>
            </div>
          </div>
        </form>
      </section>

      <section class="karte">
        <h3>
          Bestehende Abteilungen
          <span v-if="!store.loading">({{ store.abteilungen.length }})</span>
        </h3>
        <div class="tabelle">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Klassen</th>
                <th>Löschen</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="store.loading">
                <td class="leer" colspan="3">
                  {{ store.operation === 'fetch'
                    ? 'Abteilungen werden geladen …'
                    : store.operation === 'create'
                      ? 'Abteilung wird hinzugefügt …'
                      : store.operation === 'update'
                        ? 'Abteilung wird gespeichert …'
                        : 'Abteilung wird gelöscht …' }}
                </td>
              </tr>
              <tr v-for="abteilung in store.abteilungen" v-else :key="abteilung.id">
                <td>
                  <div v-if="bearbeiteId === abteilung.id" class="bearbeiten">
                    <input v-model="bearbeiteName" type="text" maxlength="100" />
                    <button type="button" class="speichern" :disabled="store.loading" @click="aktualisieren">
                      {{ store.loading ? 'Wird gespeichert …' : 'Speichern' }}
                    </button>
                    <button type="button" :disabled="store.loading" @click="bearbeitungAbbrechen">Abbrechen</button>
                  </div>
                  <button v-else type="button" class="name" :title="`${abteilung.name} bearbeiten`"
                    @click="bearbeitungStarten(abteilung)">
                    {{ abteilung.name }}
                  </button>
                </td>
                <td>{{ abteilung.klassen ?? 0 }}</td>
                <td class="loeschen">
                  <button type="button" :aria-label="`${abteilung.name} löschen`" :disabled="store.loading"
                    @click="loeschen(abteilung.id)">
                    ✕
                  </button>
                </td>
              </tr>
              <tr v-if="!store.loading && store.abteilungen.length === 0">
                <td class="leer" colspan="3">Noch keine Abteilungen angelegt</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>

    <AppFooter @weiter="router.push('/admin/klasse')" />
  </div>
</template>

<style>
.abteilungen-seite {
  min-height: 100vh;
  background: #f8f7f2;
  color: #292a26;
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Inter, Arial, sans-serif;
  font-size: 14px;
  line-height: 1.5;
}

.abteilungen-seite header {
  min-height: 88px;
  background: #fffefa;
  border-bottom: 1px solid #ede9dd;
  color: #292a26;
}

.abteilungen-seite header h2 {
  color: #292a26;
}

.abteilungen-seite header button {
  background: #fffefa;
  color: #292a26;
  border: 1px solid #ede9dd;
}

.abteilungen-seite *,
.abteilungen-seite *::before,
.abteilungen-seite *::after {
  box-sizing: border-box;
}

.abteilungen-seite main {
  display: flex;
  flex-direction: column;
  align-items: stretch;
  width: 100%;
  max-width: 1100px;
  margin: 0 auto;
  padding: 55px 28px 90px;
}

.abteilungen-seite main>button.zurueck {
  align-self: flex-start;
  margin-bottom: 30px;
}

.abteilungen-seite button {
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

.abteilungen-seite button:hover {
  background: #fffbeb;
  border-color: #e2b444;
}

.abteilungen-seite button:active {
  transform: translateY(1px);
}

.abteilungen-seite button:focus-visible,
.abteilungen-seite input:focus-visible {
  outline: 3px solid rgb(226 180 68 / 23%);
  outline-offset: 3px;
}

.abteilungen-seite button.primaer,
.abteilungen-seite .bearbeiten .speichern {
  min-width: 135px;
  background: #e2b444;
  border-color: #e2b444;
  font-weight: 750;
  box-shadow: 0 4px 12px rgb(63 54 27 / 5%);
}

.abteilungen-seite button.primaer:hover,
.abteilungen-seite .bearbeiten .speichern:hover {
  background: #d3a32e;
  border-color: #d3a32e;
}

.abteilungen-seite .meldung {
  margin-bottom: 24px;
  padding: 13px 18px;
  border-radius: 9px;
  background: #eaf1e6;
  color: #55734f;
  font-size: 14px;
  font-weight: 650;
}

.abteilungen-seite .meldung.fehler {
  background: #fbe9dd;
  color: #9c582f;
}

.abteilungen-seite .karte {
  width: 100%;
  margin-bottom: 24px;
  background: #fffefa;
  border: 1px solid #ede9dd;
  border-radius: 15px;
  box-shadow: 0 7px 24px rgb(63 54 27 / 5%);
  overflow: hidden;
}

.abteilungen-seite .karte h3 {
  position: relative;
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  gap: 15px;
  margin: 0;
  padding: 27px 32px;
  font-size: 21px;
  font-weight: 750;
  letter-spacing: -0.5px;
  line-height: 1.3;
  border-bottom: 1px solid #ede9dd;
}

.abteilungen-seite .karte h3::before {
  content: "";
  position: absolute;
  left: 0;
  top: 26px;
  bottom: 26px;
  width: 4px;
  background: #e2b444;
  border-radius: 0 3px 3px 0;
}

.abteilungen-seite .karte h3 span {
  font-size: 13px;
  color: #77766d;
}

.abteilungen-seite .inhalt {
  padding: 28px 32px 30px;
}

.abteilungen-seite .zeile {
  display: flex;
  align-items: flex-end;
  gap: 22px;
  margin-bottom: 0;
}

.abteilungen-seite .feld {
  flex: 1;
  min-width: 0;
}

.abteilungen-seite .feld.fest {
  flex: 0 0 auto;
}

.abteilungen-seite label {
  display: block;
  margin-bottom: 9px;
  font-size: 13px;
  font-weight: 650;
}

.abteilungen-seite input {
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

.abteilungen-seite input::placeholder {
  color: #77766d;
  opacity: 0.8;
}

.abteilungen-seite input:hover,
.abteilungen-seite input:focus {
  border-color: #e2b444;
}

.abteilungen-seite input:focus {
  box-shadow: 0 0 0 3px #fff2c9;
}

.abteilungen-seite .tabelle {
  overflow-x: auto;
}

.abteilungen-seite table {
  width: 100%;
  border-collapse: collapse;
  text-align: center;
}

.abteilungen-seite th,
.abteilungen-seite td {
  padding: 16px 18px;
  font-size: 15px;
  border-bottom: 1px solid #ede9dd;
}

.abteilungen-seite th {
  font-size: 13px;
  font-weight: 700;
  background: #faf7ec;
  border-bottom: 2px solid #e2b444;
}

.abteilungen-seite tbody tr {
  transition: background-color 0.2s ease;
}

.abteilungen-seite tbody tr:last-child td {
  border-bottom: none;
}

.abteilungen-seite tbody tr:hover {
  background: #fffbeb;
}

.abteilungen-seite td.leer {
  padding: 26px 18px;
  opacity: 0.7;
}

.abteilungen-seite th:last-child,
.abteilungen-seite td.loeschen {
  width: 80px;
  text-align: center;
}

.abteilungen-seite td.loeschen button {
  min-width: 40px;
  min-height: 40px;
  padding: 6px 10px;
  font-size: 15px;
  font-weight: 500;
}

.abteilungen-seite button.name {
  min-height: 40px;
  padding: 6px 12px;
  background: transparent;
  border-color: transparent;
  color: #292a26;
}

.abteilungen-seite button.name:hover {
  background: #fff2c9;
  border-color: #e2b444;
  color: #816013;
}

.abteilungen-seite .bearbeiten {
  display: flex;
  justify-content: center;
  gap: 8px;
}

.abteilungen-seite .bearbeiten input {
  max-width: 260px;
}

.abteilungen-seite .bearbeiten button {
  min-height: 45px;
  padding: 8px 12px;
}

@media (max-width: 600px) {
  .abteilungen-seite main {
    padding: 32px 18px 60px;
  }

  .abteilungen-seite main>button.zurueck {
    margin-bottom: 22px;
  }

  .abteilungen-seite button {
    padding: 10px 15px;
  }

  .abteilungen-seite .karte {
    border-radius: 11px;
  }

  .abteilungen-seite .karte h3 {
    padding: 22px 20px;
    font-size: 19px;
  }

  .abteilungen-seite .karte h3::before {
    top: 21px;
    bottom: 21px;
  }

  .abteilungen-seite .inhalt {
    padding: 22px 20px;
  }

  .abteilungen-seite .zeile {
    flex-direction: column;
    align-items: stretch;
    gap: 18px;
  }

  .abteilungen-seite .feld.fest button {
    width: 100%;
  }

  .abteilungen-seite th,
  .abteilungen-seite td,
  .abteilungen-seite td.leer {
    padding: 12px 8px;
    font-size: 13px;
  }

  .abteilungen-seite .bearbeiten {
    flex-direction: column;
  }

  .abteilungen-seite .bearbeiten input {
    max-width: none;
  }
}

@media (prefers-reduced-motion: reduce) {
  .abteilungen-seite * {
    transition: none !important;
  }
}

.abteilungen-seite button:disabled,
.abteilungen-seite input:disabled,
.abteilungen-seite button:disabled:hover,
.abteilungen-seite input:disabled:hover {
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

.abteilungen-seite .bearbeiten .speichern:disabled,
.abteilungen-seite .bearbeiten .speichern:disabled:hover {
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

@keyframes slide-bg {
  from {
    background-position: 0 0;
  }

  to {
    background-position: 300px 300px;
  }
}
</style>
