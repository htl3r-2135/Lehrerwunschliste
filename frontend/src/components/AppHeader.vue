<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { ladeSchuljahr } from '@/services/schuljahrService';

const schuljahr = ref('')

defineProps({
  titel: String
})
defineEmits(['logout'])

onMounted(async () => {
  const schulJahrRes = await ladeSchuljahr();
  if (schulJahrRes.length > 1) {
    schuljahr.value = schulJahrRes[0].bezeichnung;
  } else {
    schuljahr.value = schulJahrRes.bezeichnung;
  }
})
</script>

<template>
  <header>
    <h2>{{ titel }} | {{ schuljahr }}</h2>
    <button @click="$emit('logout')" :disabled="true">Logout</button>
  </header>
</template>

<style scoped>
header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  min-height: 88px;
  padding: 20px max(28px, calc((100vw - 1100px) / 2));
  background: #fffefa;
  border-bottom: 1px solid #ede9dd;
}

h2 {
  margin: 0;
  font-size: 21px;
  font-weight: 750;
}

button {
  padding: 11px 22px;
  background: #fffefa;
  border: 1px solid #ede9dd;
  border-radius: 9px;
  font-weight: 700;
  cursor: pointer;
}

button:disabled {
  background-color: #efefef;
  background-image: repeating-linear-gradient(
    135deg,
    rgba(255, 255, 255, 0.2) 0 12px,
    transparent 12px 24px
    repeat
  );
  background-size: 34px 34px;
  border-color: #afafaf;
  color: #afafaf;
  cursor: not-allowed;
  animation: slide-bg 10s linear infinite;
}

button:hover {
  border-color: #e2b444;
}

@keyframes slide-bg {
  from { background-position: 0 0; }
  to { background-position: 30px 30px; }
}
</style>
