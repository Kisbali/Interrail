import { api } from '@utils/http.mjs';
import { defineStore } from 'pinia';
import { ref } from 'vue';

export const usePassStore = defineStore("pass", () => {
    const passes = ref([]);
    const globalPasses = ref([]);

    async function fetchPasses(){
        const response = await api.get("api/passes");

        passes.value = response.data.data;
        globalPasses.value = passes.value.filter(pass => {
        return pass.category == "global";
        });
    }

    return {passes, globalPasses ,fetchPasses};
});