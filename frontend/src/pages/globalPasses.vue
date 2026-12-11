<script setup>
import { usePassStore } from '@stores/usePass';
import PassCard from '@components/PassCard.vue';
import BaseLayout from '@layouts/BaseLayout.vue'

const passStore = usePassStore();

</script>

<template>
  <BaseLayout>
    <main>
        <h1 class="text-6xl my-10">Globális jegyek</h1>
        <div v-for="pass in passStore.globalPasses">
            <PassCard :pass="pass"></PassCard>
        </div>
    </main>
  </BaseLayout>
</template>

<route lang="yaml">
name: globalPasses
meta:
  title: Globális bérletek
</route>