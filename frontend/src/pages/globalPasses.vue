<script setup>
import BaseLayout from '@layouts/BaseLayout.vue'
import { api } from '@utils/http.mjs';
import { ref } from 'vue';

const passes = ref([]);

async function loadGlobalPasses(){
    const response = await api.get("api/passes");
    const allpasses = response.data.data;
    passes.value = allpasses.filter(pass => {
        return pass.category == "global";
    });
    console.log(passes);
}
loadGlobalPasses();
</script>

<template>
  <BaseLayout>
    <h1 class="text-6xl my-10">Hello!</h1>
  </BaseLayout>
</template>

<route lang="yaml">
name: globalPasses
meta:
  title: Globális bérletek
</route>