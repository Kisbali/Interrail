<script setup>
import PassCard from '@components/PassCard.vue';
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
    <main>
        <h1 class="text-6xl my-10">Hello!</h1>
        <div v-for="pass in passes">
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