<script setup>
import { usePassStore } from '@stores/usePass';
import { usePriceStore } from '@stores/usePrice';
import { onMounted } from 'vue';

const passStore = usePassStore();
const priceStore = usePriceStore();

onMounted(()=>{
  passStore.fetchPasses();
  priceStore.fetchPrices();

});
</script>

<template>
  <RouterView />
</template>
