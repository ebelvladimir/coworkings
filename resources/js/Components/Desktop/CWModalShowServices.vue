<template>
    <Modal :show="show" closeable max-width="3xl" @close="this.$emit('close')">
        <div class="p-8 grid gap-4">
            <h2 class="font-medium text-xl">Все дополнительные услуги коворкинга</h2>
            <ScrollPanel class="h-[56vh]">
                <div class="grid  gap-3 ">
                    <div v-for="service in services"
                         class="bg-gray-100 rounded-2xl px-6 py-4 font-medium text-sm flex items-center justify-between ">
                        <div class="flex flex-col">
                            <p class="text-gray-700 font-semibold">{{ service.name }}</p>
                            <p class="text-xs text-gray-500">{{ service.description }}</p>
                        </div>
                        <p class="text-rose-500 font-bold text-lg">{{ this.$parent.formatePrice(service.price) }}₽</p>
                    </div>
                </div>
            </ScrollPanel>
        </div>
    </Modal>
</template>

<script>

import Modal from "@/Components/Modal.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import Select from "primevue/select";
import ScrollPanel from "primevue/scrollpanel";

export default {
    name: 'CWModalShowServices',
    components: {
        CWInput,
        Modal,
        Select,
        ScrollPanel
    },
    props: {
        show: {
            type: Boolean,
            default: false
        },
        coworking: {
            type: Object,
            default: null
        },
        partner: {
            type: Object,
        }

    },
    emits: ['close'],
    data() {
        return {
            services: []
        };
    },
    mounted() {
        console.log(this.partner)
        console.log(this.coworking)
        axios.get(route('coworking.allServices', {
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
    methods: {}

}
</script>

<style scoped>

</style>
