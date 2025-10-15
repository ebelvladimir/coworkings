<template>
    <div>
        <h2 class="text-sm mb-1 font-medium">Тарифы</h2>
        <div class="flex flex-row gap-1 overflow-y-hidden overflow-x-scroll">
            <div v-for="tariff in tariffs" class="relative shrink-0 h-24 w-[44%] sm:w-1/5 rounded-2xl overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full">
                    <div class="bg-gray-200 rounded-lg p-3 flex flex-col">
                        <p class="text-gray-700 text-[10px] font-medium ">{{ tariff.name }}</p>
                        <p class="text-2xl font-bold text-gray-700 ">{{ formatePrice(tariff.price) }}₽</p>
                        <p class="text-gray-500 text-[10px]">за таймслот {{ tariff.minutes_formated }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


</template>

<script>
export default {
    name: 'BlockTariffsMobile',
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
        }
    },
    mounted() {
        this.loadTariffs();
    },
    methods: {
        loadTariffs() {
            axios.get(route('lk.admin.tariffs.index', {
                partner: this.partner ?? this.coworking.partner_id,
                coworking: this.coworking
            }))
                .then((data) => {
                    this.tariffs = data.data.slice(0, 3);
                    console.log(this.tariffs)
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

<style scoped>

</style>
