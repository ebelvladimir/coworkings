<template>
    <Modal @close="handleClose" :show="show" closeable max-width="3xl">
        <div class="p-8 grid gap-4">
            <div class="flex flex-row justify-between items-center">
                <h2 class="text-lg font-semibold">Добавление тарифа</h2>
                <button 
                    @click="handleClose" 
                    class="p-2 rounded-full hover:bg-gray-100 duration-200"
                    v-tooltip.bottom="'Закрыть'"
                >
                    <i class="pi pi-times text-gray-500"></i>
                </button>
            </div>
            <div class="grid grid-cols-2 gap-8 ">
                <CWInput label="Название тарифа" v-model="name"></CWInput>
                <CWInput label="Описание тарифа(необязательно)" v-model="description"></CWInput>
                <CWInput label="Цена" v-model="price" type="number"></CWInput>
                <CWInput label="Количество минут в тарифе" v-model="minutes_count" pattern="[0-9]" type="number"
                         step="15"></CWInput>
                <CWInput label="Мин. количество минут" v-model="min_minutes" pattern="[0-9]" type="number"
                         step="15"></CWInput>
                <CWInput label="Макс. количество минут" v-model="max_minutes" pattern="[0-9]" type="number"
                         step="15"></CWInput>
            </div>
            <button class="cw-button shrink-0" @click="create">Добавить</button>
        </div>
    </Modal>
</template>

<script>
import Modal from "@/Components/Modal.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";

export default {
    name: 'CWModalAddTariff',
    components: {
        CWInput,
        Modal
    },
    props: {
        show: {
            type: Boolean,
            default: false
        },
        coworking_id: {
            type: String,
            default: null
        },
        partner: {
            type: Object,
            default: null
        }
    },
    emits: ['update:show', 'close'], // Добавляем правильные emits
    data() {
        return {
            name: '',
            description: '',
            price: '0',
            minutes_count: '15',
            min_minutes: null,
            max_minutes: null,
        };
    },
    watch: {
        show(newVal) {
            if (!newVal) {
                this.resetForm();
            }
        }
    },
    methods: {
        handleClose() {
            this.$emit('update:show', false);
            this.$emit('close');
        },
        
        resetForm() {
            this.name = '';
            this.description = '';
            this.price = '0';
            this.minutes_count = '15';
            this.min_minutes = null;
            this.max_minutes = null;
        },
        
        create() {
            axios.post(route('lk.admin.tariffs.store', {
                name: this.name,
                description: this.description,
                price: this.price,
                coworking_id: this.coworking_id,
                minutes_count: this.minutes_count,
                partner: this.partner,
                min_minutes: this.min_minutes,
                max_minutes: this.max_minutes
            }))
            .then(() => {
                this.$toast.add({
                    severity: 'contrast',
                    group: 'br',
                    summary: 'Успешно сохранено',
                    detail: 'Новый тариф создан',
                    life: 3000
                });
                
                // Закрываем модальное окно
                this.handleClose();
                
                // Можно добавить событие для обновления списка тарифов
                this.$emit('tariff-created');
            })
            .catch(error => {
                console.error('Error creating tariff:', error);
                this.$toast.add({
                    severity: 'error',
                    group: 'br',
                    summary: 'Ошибка',
                    detail: 'Не удалось создать тариф',
                    life: 3000
                });
            });
        }
    }
}
</script>