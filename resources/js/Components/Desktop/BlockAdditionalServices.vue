<template>

    <div class="bg-white rounded-4xl px-12 py-20 w-3/5">
        <div class="flex justify-between">
            <h2 class="text-4xl font-medium mb-4">Дополнительные услуги</h2>
            <button v-if="services.length>4" @click="this.showModalServices = true" class="cw-button shrink-0 h-min">
                Все услуги
            </button>
        </div>
        <div v-for="service in services.slice(0, 4)"
             class="bg-gray-100 rounded-2xl mb-2 px-6 py-4 font-medium text-sm flex items-center justify-between ">
            <div class="flex flex-col">
                <p class="text-gray-700 font-semibold">{{ service.name }}</p>
                <p class="text-xs text-gray-500">{{ service.description }}</p>
            </div>
            <p class="text-rose-500 font-bold text-lg">{{ formatePrice(service.price) }}₽</p>
        </div>
    </div>
    <CWModalShowServices :show="showModalServices" :partner="this.partner??this.coworking.partner_id"
                         :coworking="this.coworking" @close="showModalServices=false"/>

</template>

<script>
import CWModalShowServices from "@/Components/Desktop/CWModalShowServices.vue";

export default {
    name: 'BlockAdditionalServices',
    components: {CWModalShowServices},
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
            services: [],
            showModalServices: false,
        }
    },
    mounted() {
        this.loadServices();
    },
    methods: {
        loadServices() {
            axios.get(route('coworking.services', {
                partner: this.partner ?? this.coworking.partner_id,
                coworking: this.coworking.id
            }))
                .then((data) => {
                    this.services = data.data;
                    console.log(this.services)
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
