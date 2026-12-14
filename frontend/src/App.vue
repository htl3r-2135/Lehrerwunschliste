<script setup lang="ts">
import { RouterLink, RouterView } from 'vue-router'

function logout() {
  console.log('logout')
}
</script>

<template>
  <div class="shell">
    <header class="topbar">
      <div class="admin-area"><span>Admin</span><button class="logout" type="button" @click="logout">Logout</button></div>
      <RouterLink to="/lehrer/neu">Lehrer erstellen</RouterLink>
    </header>
    <RouterView />
  </div>
</template>

<style scoped>
</style>
