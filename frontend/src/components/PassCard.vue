<script setup>
    const {price} = defineProps({
        price : {
            type : Object,
            required : true,
        }
    });
</script>
<template>
    <div class="card border-2 border-gray-300 rounded-2xl p-2">
        <h2>{{ price?.price}}</h2>

    </div>
</template>
<style>

</style>