<script setup lang="ts">
import AppHeader from '@/components/AppHeader.vue';
import { useRouter, RouterLink } from 'vue-router'

const router = useRouter();

function logout() {
  router.push('/anmeldung')
}
</script>

<template>
  <div class="admin-seite">
    <AppHeader titel="Admin" @logout="logout" />
    <nav class="admin-navigation" aria-label="Administration">
      <RouterLink to="/admin/Klassen">Klassen</RouterLink>
      <RouterLink to="/admin/lehrer">Lehrer</RouterLink>
      <RouterLink to="/admin/fach">Fächer</RouterLink>
      <RouterLink to="/admin/abteilungen">Abteilungen</RouterLink>
      <RouterLink to="/admin/fristen">Fristen</RouterLink>
    </nav>
  </div>
</template>

<style scoped>
.admin-seite {
  min-height: 100vh;
  background: #f8f7f2;
  color: #292a26;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Inter, Arial, sans-serif;
  font-size: 14px;
  line-height: 1.5;
}

.admin-seite *,
.admin-seite *::before,
.admin-seite *::after {
  box-sizing: border-box;
}

.admin-seite :deep(header) {
  gap: 20px;
  width: 100%;
  min-height: 88px;
  padding: 20px max(28px, calc((100vw - 1100px) / 2));
  background: #fffefa;
  border-bottom: 1px solid #ede9dd;
}

.admin-seite :deep(header h2) {
  margin: 0;
  font-size: 21px;
  font-weight: 750;
  letter-spacing: -0.5px;
  line-height: 1.3;
}

.admin-seite :deep(header button) {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 43px;
  padding: 11px 22px;
  font-family: inherit;
  font-size: 13px;
  font-weight: 700;
  color: #292a26;
  background: #fffefa;
  border: 1px solid #ede9dd;
  border-radius: 9px;
  cursor: pointer;
  transition:
    background-color 0.2s ease,
    border-color 0.2s ease,
    box-shadow 0.2s ease,
    transform 0.2s ease;
}

.admin-seite :deep(header button:hover) {
  background: #fffbeb;
  border-color: #e2b444;
}

.admin-seite :deep(header button:active) {
  transform: translateY(1px);
}

.admin-seite :deep(header button:focus-visible) {
  outline: 3px solid rgb(226 180 68 / 23%);
  outline-offset: 3px;
}

.admin-navigation {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  grid-auto-rows: 110px;
  align-items: stretch;
  gap: 18px;
  width: 100%;
  max-width: 1100px;
  margin: 55px auto 90px;
  padding: 0 28px;
}

.admin-navigation a {
  position: relative;
  display: flex;
  align-items: center;
  min-height: 110px;
  width: 100%;
  margin: 0;
  padding: 26px 32px;
  color: #292a26;
  background: #fffefa;
  border: 1px solid #ede9dd;
  border-radius: 14px;
  box-shadow: 0 5px 20px rgb(63 54 27 / 5%);
  text-decoration: none;
  overflow: hidden;
  font-size: 18px;
  font-weight: 700;
  letter-spacing: -0.3px;
  transition:
    background-color 0.2s ease,
    border-color 0.2s ease,
    box-shadow 0.2s ease,
    transform 0.2s ease;
}

.admin-navigation a::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 5px;
  background: #e2b444;
}

.admin-navigation a::after {
  content: '';
  position: absolute;
  right: 29px;
  top: 50%;
  width: 9px;
  height: 9px;
  border-right: 2px solid #816013;
  border-top: 2px solid #816013;
  transform: translateY(-50%) rotate(45deg);
  transition: right 0.2s ease;
}

.admin-navigation a:hover {
  background: #fffbeb;
  border-color: #e2b444;
  box-shadow: 0 8px 26px rgb(63 54 27 / 5%);
  transform: translateY(-2px);
}

.admin-navigation a:hover::after {
  right: 25px;
}

.admin-navigation a:active {
  transform: translateY(-1px);
}

.admin-navigation a:focus-visible {
  outline: 3px solid rgb(226 180 68 / 23%);
  outline-offset: 3px;
}

.admin-navigation a:last-child {
  grid-column: 1 / -1;
}

@media (max-width: 800px) {
  .admin-seite :deep(header) {
    padding: 20px 24px;
  }

  .admin-navigation {
    gap: 14px;
    margin: 40px auto 70px;
    padding: 0 24px;
  }

  .admin-navigation a {
    padding: 23px 22px;
  }
}

@media (max-width: 600px) {
  .admin-seite :deep(header) {
    min-height: 74px;
    padding: 16px 18px;
  }

  .admin-seite :deep(header h2) {
    font-size: 16px;
  }

  .admin-navigation {
    grid-template-columns: 1fr;
    grid-auto-rows: 84px;
    gap: 12px;
    margin: 32px auto 60px;
    padding: 0 18px;
  }

  .admin-navigation a {
    min-height: 84px;
    padding: 20px 24px;
    border-radius: 11px;
    font-size: 16px;
  }

  .admin-navigation a:last-child {
    grid-column: auto;
  }

  .admin-navigation a::after {
    right: 24px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .admin-navigation a,
  .admin-navigation a::after {
    transition: none;
  }
}
</style>
