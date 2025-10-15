<template>
    <Modal :show="show" closeable max-width="3xl">
        <div class="p-8 grid gap-4">
            <h2>Добавление дополнительной услуги</h2>
            <div class="grid grid-cols-2 gap-8 ">
                <CWInput label="Название" v-model="name"></CWInput>
                <CWInput label="Описание(необязательно)" v-model="description"></CWInput>
                <CWInput label="Название в чеке" v-model="name_in_receipt"></CWInput>
                <CWInput label="Цена" v-model="price" type="number"></CWInput>
                <div class="flex flex-col gap-2">
                    <span class="text-xs ml-0.5 text-neutral-500 font-medium">Тип услуги</span>
                    <Select v-model="type"
                            :options="types" placeholder="Выберите тип" class="w-full"/>
                </div>

            </div>
            <button class="cw-button shrink-0" @click="create">Добавить</button>
        </div>
    </Modal>
</template>

<script>

import Modal from "@/Components/Modal.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import Select from "primevue/select";

export default {
    name: 'CWModalAddService',
    components: {
        CWInput,
        Modal,
        Select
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
        }

    },
    emits: ['change', 'focusin', 'input'],
    data() {
        return {
            name: '',
            name_in_receipt:'',
            description: '',
            price: '0',
            types:['товар','услуга'],
            type:'',
        };
    },
    mounted() {
        console.log(this.partner)
        console.log(this.coworking_id)
    },
    methods: {
        create() {
            axios.post(route('lk.admin.services.store', {
                name: this.name,
                name_in_receipt:this.name_in_receipt,
                description: this.description,
                price: this.price,
                type:this.type,
                coworking_id: this.coworking_id,
                partner: this.partner,
            }))
                .then(() => {
                    this.$toast.add({
                        severity: 'contrast',
                        group: 'br',
                        summary: 'Успешно сохранено',
                        detail: 'Новая услуга создана',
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

<style  scoped>

</style>
