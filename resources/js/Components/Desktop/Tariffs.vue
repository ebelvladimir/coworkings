<template>
    <Toast/>
    <CWModalAddTariff 
        :show="showModalAddTariff" 
        @update:show="showModalAddTariff = $event"
        @close="showModalAddTariff = false"
        :partner="partner ?? coworking?.partner_id"
        @tariff-created="loadTariffs"
    />
    <!-- <CWModalAddTariff :show="this.showModalAddTariff" @close="this.showAddTariffModal == false" :partner="this.partner??this.coworking.partner_id"/> -->
    <Modal :show="showModalEditTariff" closeable max-width="3xl">
        <div class="p-8 grid gap-4">
            <div class="flex flex-row justify-between items-center">
                <h2 class="text-lg font-semibold">Изменение тарифа</h2>
                <button 
                    @click="handleCloseEdit" 
                    class="p-2 rounded-full hover:bg-gray-100 duration-200"
                    v-tooltip.bottom="'Закрыть'"
                >
                    <i class="pi pi-times text-gray-500"></i>
                </button>
            </div>
            <div class="grid grid-cols-2 gap-8 ">
                <CWInput label="Название тарифа" v-model="editedTariff.name"></CWInput>
                <CWInput label="Описание тарифа(необязательно)"
                         v-model="editedTariff.description"></CWInput>
                <CWInput label="Цена" v-model="editedTariff.price" type="number"></CWInput>
                <CWInput label="Количество минут в тарифе" v-model="editedTariff.minutes_count"
                         pattern="[0-9]"
                         type="number"
                         step="15"></CWInput>
                <CWInput label="Мин. количество минут"
                         v-model="editedTariff.min_minutes" pattern="[0-9]" type="number"
                         step="15">
                </CWInput>
                <CWInput label="Макс. количество минут" v-model="editedTariff.max_minutes" pattern="[0-9]"
                         type="number"
                         step="15">
                </CWInput>
            </div>
            <button class="cw-button shrink-0" @click="updateTariff">Сохранить</button>
        </div>
    </Modal>
    <div v-if="tariffs.length > 0" class="grid grid-cols-2 auto-rows-fr gap-2">
        <div v-for="tariff in tariffs" class="bg-gray-100 rounded-2xl flex flex-row overflow-hidden h-full">
            <div class="flex flex-col gap-3 justify-between p-4">
                <h3 class="text-lg font-semibold flex flex-row gap-2 items-center">{{ tariff.name }} </h3>
                <div class="flex flex-col gap-2 ">
                    <div class="text-cw-rose text-sm">{{ tariff.price.slice(0, -3) }} ₽ /
                        {{ tariff.minutes_formated }}
                    </div>
                </div>
                <button @click="editTariff(tariff)" class="cw-button !py-1.5 w-max">Изменить</button>
            </div>
        </div>
    </div>
    <div v-if="isLoading" class="grid grid-cols-2 auto-rows-fr gap-2">
        <div class="bg-gray-100 rounded-2xl flex flex-row overflow-hidden h-full animate-pulse">
            <div class="flex flex-col gap-3 justify-between p-4 w-full">
                <div class="h-6 w-1/2 bg-gray-200 rounded-md"></div>
                <div class="flex flex-row gap-2 items-center">
                    <div class="h-4 w-1/4 bg-gray-200 rounded-md"></div>
                    <div class="h-4 w-1/3 bg-gray-200 rounded-md"></div>
                </div>
                <div class="h-8 w-1/3 bg-gray-200 rounded-md"></div>
            </div>
        </div>
    </div>
    <div v-else-if="tariffs.length === 0"
         class="flex justify-center items-center flex-col gap-3 text-gray-500 text-center w-full">
        Тарифы ещё не добавлены, поэтому тут ничего нет
        <button @click="showAddModal" class="cw-button shrink-0">
            Добавить тариф
        </button>
    </div>
</template>

<script>
import Button from "primevue/button";
import Toast from "primevue/toast";
import CWInput from "@/Components/Desktop/CWInput.vue";
import Modal from "@/Components/Modal.vue";
import {router} from "@inertiajs/vue3";
import CWModalAddTariff from "@/Components/Desktop/CWModalAddTariff.vue";

export default {
    name: "Tariffs",
    components: {
        CWModalAddTariff,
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
        },
    },
    data() {
        return {
            tariffs: [],
            editedTariff: {},
            isLoading: false,
            showModalEditTariff: false,
            showModalAddTariff:false,
            error: null
        }
    },
    mounted() {
        this.loadTariffs();
    },
    methods: {
        handleCloseEdit() {
            this.showModalEditTariff = false;
            this.editedTariff = {}; // Сброс формы
        },
        loadTariffs() {
            this.isLoading = true;

            axios.get(route('lk.admin.tariffs.index', {partner: this.partner ?? this.coworking.partner_id}))
                .then(response => {
                    this.tariffs = response.data;
                    this.isLoading = false;
                })
                .catch(error => {
                    this.$toast.add({
                        severity: 'error',
                        summary: 'Ошибка',
                        detail: 'Не удалось загрузить тарифы',
                        life: 3000
                    });
                    this.isLoading = false;
                });
        },
        updateTariff() {
            this.editedTariff._method = 'PUT';
            axios.post(route('lk.admin.tariffs.update', {
                tariff: this.editedTariff.id, partner: this.editedTariff.partner_id
            }), this.editedTariff)
                .then(() => {
                    this.$toast.add({
                        severity: 'contrast',
                        group: 'br',
                        summary: 'Успешно сохранено',
                        detail: 'Тариф изменен',
                        life: 3000
                    });
                    this.loadTariffs()
                    // router.reload({only: ['tariffs']});
                    this.showModalEditTariff = false;
                })
        },
        editTariff(tariff) {
            this.editedTariff = tariff
            this.showModalEditTariff = true;
        },
        showAddModal(){
            this.showModalAddTariff=true
        }
    },
}
</script>

<style scoped>

</style>
