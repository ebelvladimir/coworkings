<template>
    <div class="bg-white rounded-4xl px-12 py-20 w-2/5">
        <div class="flex justify-between">
            <h2 class="text-4xl font-medium mb-4">Тарифы</h2>
            <button v-if="tariffs.length > 3" @click="this.showModalTariffs = true" class="cw-button shrink-0 h-min">
                Все тарифы
            </button>
        </div>
        <button
            class="w-full px-2 py-1.5 mb-4 bg-transparent hover:bg-gray-100 rounded-lg duration-300 flex flex-row gap-2 justify-between items-center">
            <div class="flex flex-row gap-2 items-center">
                <div class="text-sm pi pi-bolt text-cw-rose"></div>
                <!-- <div class="text-xs font-medium text-gray-600">- 15% на первое посещение</div> -->
            </div>
            <div class="text-sm pi pi-angle-right text-cw-rose"></div>
        </button>
        <div v-for="tariff in tariffs.slice(0,3)"
             class="bg-gray-100 rounded-2xl mb-2 px-6 py-4 font-medium text-sm flex items-center justify-between ">
            <div class="flex flex-col gap-3">
                <p class="text-gray-700 font-semibold">{{ tariff.name }}</p>
                <p class="text-xs text-gray-500">Таймслот {{ tariff.minutes_formated }} </p>
            </div>
            <p class="text-gray-700 font-bold text-lg">{{ formatePrice(tariff.price) }}₽</p>
        </div>

    </div>
    <CWModalShowTariffs :show="showModalTariffs" :partner="this.partner??this.coworking.partner_id"
                        :coworking="this.coworking" @close="showModalTariffs=false"/>
</template>

<script>
import CWModalShowTariffs from "@/Components/Desktop/CWModalShowTariffs.vue";

export default {
    name: 'BlockTariffs',
    components: {CWModalShowTariffs,},
    props: {
        partner: {
            type: Object,
            default: null,
        },
        coworking: {
            type: Object,
            default: null,
        },
    },

    data() {
        return {
            tariffs: [],
            showModalTariffs: false,
        }
    },
    mounted() {
        this.loadTariffs();
    },
    methods: {
        loadTariffs() {
            axios.get(route('coworking.tariffs', {
                partner: this.partner ?? this.coworking.partner_id,
                coworking: this.coworking.id
            }))
                .then((data) => {
                    this.tariffs = data.data;
                    console.log(data.data)
                })
                .catch(error => {
                    this.$toast.add({
                        severity: 'error',
                        summary: 'Ошибка',
                        detail: 'Не удалось загрузить услуги',
                        life: 3000
                    });
                    this.isLoading = false;
                });
        },
        formatePrice(price) {
            return parseFloat(price).toString();
        }
    }
}
</script>

<style lang="scss" scoped>

</style>
