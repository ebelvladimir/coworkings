<template>
    <Toast/>
    <CWModalAddService :show="showModalAddService" :partner="this.partner??this.coworking.partner_id"/>
    <Modal :show="showModalEditService" closeable max-width="3xl">
        <div class="p-8 grid gap-4">
            <h2>Изменение доп. услуги</h2>
            <div class="grid grid-cols-2 gap-8 ">
                <CWInput label="Название" v-model="editedService.name"></CWInput>
                <CWInput label="Описание(необязательно)" v-model="editedService.description"></CWInput>
                <CWInput label="Название в чеке" v-model="editedService.name_in_receipt"></CWInput>
                <CWInput label="Цена" v-model="editedService.price" type="number"></CWInput>
                <div class="flex flex-col gap-2">
                    <span class="text-xs ml-0.5 text-neutral-500 font-medium">Тип услуги</span>
                    <Select v-model="editedService.type"
                            :options="servicesTypes" placeholder="Выберите тип" class="w-full"/>
                </div>
            </div>
            <button class="cw-button shrink-0" @click="updateService">Изменить</button>
        </div>
    </Modal>
    <div v-if="services.length > 0" class="">
        <div class="flex flex-row gap-3 items-center py-2.5 border-b">
            <span class="text-gray-500 uppercase text-xs w-4/12">Название</span>
            <span class="text-gray-500 uppercase text-xs w-4/12">Тип</span>
            <span class="text-gray-500 uppercase text-xs w-4/12">Цена</span>
        </div>
        <button @click="editService(service)" v-for="service in services"
                class="flex flex-row gap-3 items-center py-2.5 hover:bg-gray-100 duration-200 text-left w-full">
            <span class="text-sm font-medium w-4/12">{{ service.name }}</span>
            <span class="text-sm w-4/12">{{ service.type }}</span>
            <span class="text-sm w-4/12">{{ service.price }}</span>
        </button>
    </div>
    <div v-if="isLoading" class="grid grid-cols-2 auto-rows-fr gap-2">
        Загрузка...
    </div>
    <div v-else-if="services.length === 0"
         class="flex justify-center items-center flex-col gap-3 text-gray-500 text-center w-full">
        Дополнительные услуги ещё не добавлены, поэтому тут ничего нет
        <button @click="showAddModal" class="cw-button shrink-0">Добавить
            услугу
        </button>
    </div>
</template>

<script>
import Button from "primevue/button";
import Toast from "primevue/toast";
import CWInput from "@/Components/Desktop/CWInput.vue";
import Modal from "@/Components/Modal.vue";
import CWModalAddService from "@/Components/Desktop/CWModalAddService.vue";
import Select from "primevue/select";

export default {
    name: "Services",
    components: {
        CWModalAddService,
        Select,
        Modal, CWInput,
        Button,
        Toast,
    },
    props: {
        partner: {
            type: Object,
            default: null,
        },
        coworking: {
            type: Object,
            default: null,
        }
    },
    data() {
        return {
            services: [],
            editedService: {},
            isLoading: false,
            showModalEditService: false,
            showModalAddService:false,
            error: null,
            servicesTypes: ['товар', 'услуга'],
        }
    },
    mounted() {
        this.loadServices();
    },
    methods: {
        loadServices() {
            this.isLoading = true;
            axios.get(route('lk.admin.services.index', {
                partner: this.partner ?? this.coworking.partner_id,
                coworking: this.coworking.id
            }))
                .then((data) => {
                    this.services = data.data;
                    console.log(this.services)

                    this.isLoading = false;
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
        updateService() {
            this.editedService._method = 'PUT';
            axios.post(route('lk.admin.services.update', {
                service: this.editedService.id, partner: this.editedService.partner_id
            }), this.editedService)
                .then(() => {
                    this.$toast.add({
                        severity: 'contrast',
                        group: 'br',
                        summary: 'Успешно сохранено',
                        detail: 'Услуга изменена',
                        life: 3000
                    });
                    this.loadServices();
                    this.showModalEditService = false;
                })
        },
        editService(service) {

            this.editedService = service
            this.showModalEditService = true;
        },
        showAddModal(){
            this.showModalAddService=true
        }
    },
}
</script>

<style scoped>

</style>
