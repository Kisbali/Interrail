import { api } from '@utils/http.mjs';
import { defineStore } from 'pinia';
import { ref } from 'vue';

export const usePassStore = defineStore("pass", () => {
    const passes = ref([]);

    async function fetchPasses(){
        const response = await api.get("api/passes");

        passes.value = response.data.data;
    }

    return {passes, fetchPasses};
});