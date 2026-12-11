<script setup>
import BaseLayout from '@layouts/BaseLayout.vue'

</script>

<template>
  <BaseLayout>
    <main class="w-[70%] mx-auto bg-green-500 flex justify-center items-center">
      <h1 class="text-6xl my-10 text-center">
          Welcome, to Interrail!
      </h1>
    </main>
  </BaseLayout>
</template>

<route lang="yaml">
name: index
meta:
  title: Főoldal 
</route>
