<script setup>
    const {pass} = defineProps({
        pass : {
            type : Object,
            required : true,
        }
    });
</script>
<template>
    <div class="card border-2 border-gray-300 rounded-2xl p-2">
        <h2>{{ pass?.name }}</h2>
        <p>{{ pass?.age_group }}</p>
    </div>
</template>
<style>

</style>