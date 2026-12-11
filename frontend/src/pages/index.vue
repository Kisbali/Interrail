<script setup>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useRouter } from 'vue-router';

const router = useRouter();
</script>

<template>
  <BaseLayout>
    <main class="w-full py-10">

      <header
        class="relative mx-auto
        bg-[url('/images/promo/austria_hallstatt.jpg')]
        bg-cover bg-center bg-no-repeat
        w-[80%] h-[500px]
        rounded-xl overflow-visible
        flex justify-center items-center">

        <div class="absolute inset-0 bg-white/20 rounded-xl"></div>

        <div class="absolute z-20 -bottom-16 left-1/2 -translate-x-1/2
                    w-[70%] flex justify-between gap-8">

          <div class="flex-1 bg-white shadow-xl rounded-xl p-8 text-center">
            <h2 class="text-center font-bold text-2xl my-1">Fedezd fel egész Európát!</h2>  
            <p class="my-1">Utazz országokon át korlátok nélkül! Szerezd be globális Interrail bérletedet akár 25% kedvezménnyel!</p>
            <button class="inline-flex border font-medium font-sans text-center transition-all
            duration-300 ease-in disabled:opacity-50 disabled:shadow-none
            disabled:cursor-not-allowed data-[shape=pill]:rounded-full
            data-[width=full]:w-full focus:shadow-none
            text-sm rounded-md py-2 px-4 shadow-sm my-1
            hover:shadow-md bg-slate-800 border-slate-800
            text-slate-50 hover:bg-slate-700 hover:border-slate-700"
            v-on:click="router.push({name : 'globalPasses'})">
            Megnézem az ajánlatot</button>
          </div>

          <div class="flex-1 bg-white shadow-xl rounded-xl p-8 text-center">
            <h2 class="text-center font-bold text-2xl my-1">Egy ország, számtalan élmény!</h2>
            <p class="my-1">Fedezd fel kedvenc országodat vonattal, és éld át a legszebb európai útvonalakat!</p>
            <button class="inline-flex border font-medium font-sans text-center transition-all
            duration-300 ease-in disabled:opacity-50 disabled:shadow-none
            disabled:cursor-not-allowed data-[shape=pill]:rounded-full
            data-[width=full]:w-full focus:shadow-none
            text-sm rounded-md py-2 px-4 shadow-sm my-1
            hover:shadow-md bg-slate-800 border-slate-800
            text-slate-50 hover:bg-slate-700 hover:border-slate-700"
            v-on:click="router.push({name : 'oneCountryPasses'})">
            Bérletek felfedezése</button>
          </div>

        </div>

      </header>

    </main>


  </BaseLayout>
</template>

<route lang="yaml">
name: index
meta:
  title: Főoldal 
</route>
