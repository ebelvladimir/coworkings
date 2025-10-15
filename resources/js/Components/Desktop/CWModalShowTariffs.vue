<template>
    <Modal :show="show" closeable max-width="3xl" @close="this.$emit('close')">
        <div class="p-8 grid gap-4">
            <h2 class="font-medium text-xl">Все тарифы коворкинга</h2>
            <ScrollPanel class="h-[56vh]">
                <div class="grid  gap-3 ">
                    <div v-for="tariff in tariffs"
                         class="bg-gray-100 rounded-2xl mb-2 px-6 py-4 font-medium text-sm flex items-center justify-between ">
                        <div class="flex flex-col gap-3">
                            <p class="text-gray-700 font-semibold">{{ tariff.name }}</p>
                            <p class="text-xs text-gray-500">Таймслот {{ tariff.minutes_formated }} </p>
                        </div>
                        <p class="text-gray-700 font-bold text-lg">{{ this.$parent.formatePrice(tariff.price) }}₽</p>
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
    name: 'CWModalShowTariffs',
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
            tariffs: []
        };
    },
    mounted() {
        console.log(this.partner)
        console.log(this.coworking)
        axios.get(route('coworking.allTariffs', {
            partner: this.partner ?? this.coworking.partner_id,
            coworking: this.coworking.id
        }))
            .then((data) => {
                this.tariffs = data.data;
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
    methods: {}

}
</script>

<style scoped>

</style>
