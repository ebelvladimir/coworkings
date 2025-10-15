<template>
    <div>
        <div class="flex justify-between mb-3 font-medium">
            <h2 class="text-sm mb-1 ">Дополнительные услуги</h2>
            <!-- ToDo линк и отображение всех услуг -->
            <a href="" class="text-rose-500 text-xs ">все услуги</a>
        </div>

        <div class="flex flex-row gap-1">
            <div v-for="service in services" class="bg-gray-200 rounded-lg p-3 flex flex-col justify-between w-1/2 gap-2">
                <div>
                    <p class="text-gray-700 text-[10px] font-medium w-1/2">{{ service.name }}</p>
                    <img src="" alt="">
                </div>
                <div class="flex gap-2 justify-between items-center">
                    <p class="text-2xl font-bold text-gray-700 ">{{ formatePrice(service.price) }}₽</p>
                    <p class="text-gray-500 text-[10px]">{{ service.description }}</p>
                </div>
            </div>

        </div>
    </div>
</template>

<script>
export default {
    name: 'BlockAdditionalServicesMobile',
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
        }
    },
    mounted() {
        this.loadServices();
    },
    methods: {
        loadServices() {
            axios.get(route('lk.admin.services.index', {
                partner: this.partner ?? this.coworking.partner_id,
                coworking: this.coworking
            }))
                .then((data) => {
                    this.services = data.data.slice(0, 2);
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

<style scoped>

</style>
