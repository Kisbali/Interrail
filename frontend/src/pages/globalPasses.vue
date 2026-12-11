<script setup>
import { usePassStore } from '@stores/usePass';
import PassCard from '@components/PassCard.vue';
import BaseLayout from '@layouts/BaseLayout.vue'
import { usePriceStore } from '@stores/usePrice';

const priceStore = usePriceStore();

</script>

<template>
  <BaseLayout>
    <main>
        <h1 class="text-6xl my-10">Globális jegyek</h1>
        <div v-for="price in priceStore.prices">
            <PassCard pass="price"></PassCard>
          </div>
    </main>
  </BaseLayout>
</template>

<route lang="yaml">
name: globalPasses
meta:
  title: Globális bérletek
</route>