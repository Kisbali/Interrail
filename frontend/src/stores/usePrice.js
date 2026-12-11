import { api } from '@utils/http.mjs';
import { defineStore } from 'pinia';
import { ref } from 'vue';


export const usePriceStore = defineStore("prices", () => {
    const prices = ref([]);
    const globalPrices = ref([]);
    const oneCountryPrices = ref([]);

    async function fetchPrices(){
        const response = await api.get("api/prices/");

        prices.value = response.data.data;
                console.log(prices)

        globalPrices.value = prices.value.filter(price => {
            return price.is_global == 1;
        });
        
        oneCountryPrices.value = prices.value.filter(price => {
            return price.is_global == 0;
        });
        console.log(globalPrices)
    }

    return {prices, globalPrices,
        oneCountryPrices, fetchPrices};
});





        