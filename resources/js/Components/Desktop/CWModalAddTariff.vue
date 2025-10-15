<template>
    <Modal :show="show" closeable max-width="3xl">
        <div class="p-8 grid gap-4">
            <h2>Добавление тарифа</h2>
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
    emits: ['change', 'focusin', 'input'],
    data() {
        return {
            name: '',
            description: '',
            price: '0',
            minutes_count: '15',
            min_minutes: null,
            max_minutes: null,
            showMin: false,
            showMax: false,
        };
    },
    mounted() {
        console.log(this.partner)
        console.log(this.coworking_id)
    },
    methods: {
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
                    setTimeout(() => {
                        window.location.reload()
                    }, 3000);
                })
        }
    }

}
</script>

<style lang="scss" scoped>

</style>
