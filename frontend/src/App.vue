<script setup>
import { usePassStore } from '@stores/usePass';
import { onMounted } from 'vue';

const passStore = usePassStore();

onMounted(()=>{
  passStore.fetchPasses();
});
</script>

<template>
  <RouterView />
</template>
