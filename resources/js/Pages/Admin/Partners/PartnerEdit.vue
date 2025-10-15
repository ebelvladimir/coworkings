<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminRole from "@/Components/Desktop/AdminRole.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import CWTextarea from "@/Components/Desktop/CWTextarea.vue";
import {Link, router} from "@inertiajs/vue3";
import Toast from "primevue/toast";
import Modal from "@/Components/Modal.vue";
import CWModalAddTariff from "@/Components/Desktop/CWModalAddTariff.vue";
import AddAdminRole from "@/Components/Desktop/AddAdminRole.vue";
import CWModalAddService from "@/Components/Desktop/CWModalAddService.vue";
import Tariffs from "@/Components/Desktop/Tariffs.vue";
import Services from "@/Components/Desktop/Services.vue";
import Select from "primevue/select";

export default {
    name: "Edit",
    components: {
        Services,
        Tariffs,
        CWModalAddService,
        CWModalAddTariff,
        Modal,
        AddAdminRole,
        Link,
        CWTextarea,
        CWInput,
        AdminLayout,
        Toast,
        AdminRole,
        Select
    },
    props: {
        partner: {
            type: Object,
            default: {
                name: '',
                org_name: '',
                inn: '',
                description: '',
                requisites: {
                    type: '',
                }
            }
        }
    },
    mounted() {
        if (typeof this.partner.requisites !== 'object') {
            this.partner.requisites = JSON.parse(this.partner.requisites);
        }
        if (this.partner.id) this.isCreate = false;
        this.editedPartner = this.partner;
    },
    data() {
        return {
            editedPartner: {},
            activeTab: 0,
            editedService: {},
            showModalAddService: false,
            showModalAddTariff: false,
            showAddAdminRole: false,
            isCreate: true,
            isLoading: false,
            coworkings: {},

            tabs: [
                {
                    label: 'Основные сведения',
                },
                {
                    label: 'Администраторы',
                },
                {
                    label: 'Коворкинги',
                    onClick: () => {
                        this.isLoading = true;
                        axios.get(route('lk.admin.coworkings.index', {partner: this.partner.id}))
                            .then((data) => {
                                this.coworkings = data.data;
                                this.isLoading = false;
                            })
                    }
                },
                {
                    label: 'Тарифы',
                },
                {
                    label: 'Дополнительные услуги',
                },
            ],
            partnerTypes: [
                'ИП',
                'ООО',
                'ПАО',
                'АО',
                'Другое'
            ]
        }
    },
    methods: {
        refreshAdminList() {
            if (this.$refs.adminRoleComponent) {
                this.$refs.adminRoleComponent.loadUsers();
            }
        },
        save() {
            if (this.isCreate) {
                axios.post(route('lk.admin.partners.store'), this.editedPartner)
                    .then((response) => {
                        this.$toast.add({
                            severity: 'contrast',
                            group: 'br',
                            summary: 'Успешно сохранено',
                            detail: 'Новый партнёр создан',
                            life: 3000
                        });
                        
                        // Редирект на страницу редактирования созданного партнера
                        setTimeout(() => {
                            window.location.href = `/lk/partners/${response.data.partner_id}/edit`;
                        }, 1000); // Редирект через 1 секунду после сообщения
                    })
                    .catch((error) => {
                        console.error('Ошибка при создании партнера:', error);
                    });
            } else {
                this.editedPartner._method = 'PUT';
                axios.post(route('lk.admin.partners.update',), this.editedPartner)
                    .then(() => {
                        this.$toast.add({
                            severity: 'contrast',
                            group: 'br',
                            summary: 'Успешно сохранено',
                            detail: 'Сохранили все изменения',
                            life: 3000
                        });
                    })
            }
        },
    }
}
</script>

<template>
    <Toast position="bottom-right" group="br">
        <template v-slot:icon></template>
    </Toast>
    <AdminLayout>
        <template v-slot:title>
            {{ editedPartner.name && editedPartner.name != '' ? editedPartner.name : 'Новый партнёр' }}
        </template>
        <template v-slot:after-header>
            <div class="flex flex-row justify-between w-full gap-5 items-center">
                <div class="flex flex-row gap-3 mt-8">
                    <button :disabled="isCreate"
                            v-tooltip.bottom="isCreate && index !== activeTab ? 'Станет доступным после сохранения' : ''"
                            @click="activeTab = index; tab.onClick()" v-for="(tab, index) in tabs"
                            :class="{'text-white bg-cw-rose':index === activeTab, 'text-gray-800 bg-gray-200 hover:bg-gray-300 disabled:opacity-30':index !== activeTab}"
                            class="px-3 py-1 text-sm rounded-full font-semibold duration-200">{{ tab.label }}
                    </button>
                </div>
                <button v-if="activeTab === 0" class="cw-button" @click="save">Сохранить</button>
                <button v-if="activeTab === 3" @click="this.$refs.tariffs.showAddModal()" class="cw-button shrink-0">
                    Добавить
                    тариф
                </button>
                <button v-if="activeTab === 4" @click="this.$refs.services.showAddModal()" class="cw-button shrink-0">
                    Добавить
                    услугу
                </button>
                <button v-if="activeTab === 1" class="cw-button" @click="showAddAdminRole = true">Добавить
                    администратора
                </button>
                <Link v-if="activeTab === 2" :href="route('lk.admin.coworkings.create', {partner: this.partner.id})"
                      class="cw-button shrink-0">Добавить коворкинг
                </Link>
            </div>
        </template>
        <template v-slot:withBackground>
            <div class="flex flex-col gap-3" v-if="activeTab === 0">
                <h2 class="text-lg font-semibold">Отображение на сайте</h2>
                <CWInput v-model="editedPartner.name" label="Торговое название партнёра"></CWInput>
                <CWTextarea v-model="editedPartner.description" label="Описание"/>
                <h2 class="text-lg font-semibold mt-8">Информация об организации</h2>
                <div class="grid grid-cols-2 gap-3">
                    <CWInput v-model="editedPartner.org_name" label="Наименование организации"></CWInput>
                    <CWInput v-model="editedPartner.inn" label="ИНН"></CWInput>
                </div>
                <h2 class="text-lg font-semibold mt-8">Реквизиты организации</h2>
                <div class="flex flex-col xl:w-1/2 gap-3" v-if="editedPartner.requisites">
                    <Select v-if="editedPartner.requisites" v-model="editedPartner.requisites.type"
                            :options="partnerTypes" placeholder="Тип партнёра" class="w-full"/>
                    <CWInput v-model="editedPartner.requisites.ogrn"
                             :label="editedPartner.requisites && editedPartner.requisites.type == 'ИП' ? 'ОГРНИП' : 'ОГРН'"></CWInput>
                    <CWInput v-if="editedPartner.requisites && editedPartner.requisites.type != 'ИП'"
                             v-model="editedPartner.requisites.kpp" label="КПП"></CWInput>
                    <CWInput v-model="editedPartner.requisites.rs" label="Расчётный счёт"></CWInput>
                    <CWInput v-model="editedPartner.requisites.bank" label="Банк"></CWInput>
                    <CWInput v-model="editedPartner.requisites.bik" label="БИК"></CWInput>
                    <CWInput v-model="editedPartner.requisites.ks" label="Корр.счёт"></CWInput>
                </div>
            </div>
            <div v-if="activeTab === 1">
                <AdminRole ref="adminRoleComponent" :partnerId="this.partner.id"/>
            </div>
            <!-- Модальное окно -->
            <div v-if="showAddAdminRole" class="fixed inset-0 flex items-center justify-center">
                <AddAdminRole :show="showAddAdminRole" @close="showAddAdminRole = false" @admin-added="refreshAdminList"
                              :partnerId="this.partner.id"/>
            </div>
            <div v-if="activeTab === 2">
                <div v-if="coworkings.length > 0 " class="grid grid-cols-2 auto-rows-fr gap-5">
                    <div v-for="coworking in coworkings"
                         class="bg-gray-100 rounded-2xl flex flex-row overflow-hidden h-full">
                        <div class="w-1/3 bg-gray-200 flex justify-center items-center"
                             :class="{'animate-pulse':!coworking.card}">
                            <div v-if="!coworking.card" class="text-3xl text-gray-500 pi pi-image"></div>
                            <img v-else :src="coworking.card.url" class="object-cover w-full h-full">
                        </div>
                        <div class="flex flex-col gap-3 justify-between p-4">
                            <h3 class="text-lg font-semibold flex flex-row gap-2 items-center">{{ coworking.name }}
                                <div v-if="coworking.verified_at" class="pi pi-verified text-blue-500"></div>
                            </h3>
                            <div class="flex flex-row gap-2 items-center">
                                <div class="text-cw-rose text-sm">{{ coworking.city.name }}</div>
                                <div class="text-gray-500 text-sm">{{ coworking.address }}</div>
                            </div>
                            <Link
                                :href="route('lk.admin.coworkings.edit', {partner:partner.id, coworking: coworking.id})"
                                class="cw-button !py-1.5 w-max">Изменить
                            </Link>
                        </div>
                    </div>
                </div>
                <div v-else-if="isLoading" class="grid grid-cols-2 auto-rows-fr gap-5">
                    <div v-for="n in 2"
                         class="bg-gray-100 rounded-2xl flex flex-row overflow-hidden h-full animate-pulse">
                        <div class="w-1/3 bg-gray-200 flex justify-center items-center">
                            <div class="text-3xl text-gray-500 pi pi-image"></div>
                        </div>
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
                <div v-else-if="coworkings.length === 0"
                     class="flex justify-center items-center flex-col gap-3 text-gray-500 text-center w-full">
                    Коворкинги ещё не добавлены, поэтому тут ничего нет
                    <Link :href="route('lk.admin.coworkings.create', { partner: this.partner.id })"
                          class="cw-button shrink-0">Добавить коворкинг
                    </Link>
                </div>
            </div>
            <div v-if="activeTab === 3">
                <Tariffs :partner="this.partner" ref="tariffs"/>
            </div>
            <div v-if="activeTab === 4">
                <Services :partner="this.partner" ref="services"/>
            </div>

        </template>
    </AdminLayout>
</template>

