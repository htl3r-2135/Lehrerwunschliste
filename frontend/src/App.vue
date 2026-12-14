<script setup lang="ts">
import { RouterLink, RouterView } from 'vue-router'

function logout() {
  console.log('logout')
}
</script>

<template>
  <div class="shell">
    <RouterView />
  </div>
</template>

<style scoped>
</style>
