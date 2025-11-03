<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import CWTextarea from "@/Components/Desktop/CWTextarea.vue";
import Select from "primevue/select";
import {Link, router} from "@inertiajs/vue3";
import Toast from "primevue/toast";
import CWModalSelect from "@/Components/Desktop/CWModalSelect.vue";
import Modal from "@/Components/Modal.vue";
import AdminRole from "@/Components/Desktop/AdminRole.vue";
import AddAdminRole from "@/Components/Desktop/AddAdminRole.vue";

export default {
    name: "Settings",
    components: {AddAdminRole, AdminRole, Modal, CWModalSelect, Link, CWTextarea, CWInput, AdminLayout, Select, Toast},
    props: {
        properties: Object,
        propertiesWorkspace: Object,
    },
    mounted() {

    },
    data() {
        return {
            activeTab: 0,
            tabs: [
                'Константы',
                'Свойства коворкингов',
                'Свойства рабочих мест',
                'Администраторы системы',
            ],
            editProperty: false,
            editPropertyWorkspace: false,
            showAddAdminRole: false,
            editedProperty: {
                key: '',
                name: '',
                description: '',
                type: '',
                variants: {
                    boolean: {
                        true: '',
                        false: ''
                    },
                    select: [
                        '',
                    ]
                },
            },
            editedPropertyWorkspace: {
                key: '',
                name: '',
                description: '',
                type: '',
                variants: {
                    boolean: {
                        true: '',
                        false: ''
                    },
                    select: [
                        '',
                    ]
                },
            },
            propertyFieldTypes: [
                {name: 'Переключатель', value: 'boolean'},
                {name: 'Выпадающий список', value: 'select'},
                {name: 'Короткий текст', value: 'text'}
            ],
            errors: {}
        }
    },
    methods:{
        refreshAdminList() {
            if (this.$refs.adminRoleComponent) {
                this.$refs.adminRoleComponent.loadUsers();
            }
        },
        createProperty(){
            this.editedProperty = {
                key: '',
                name: '',
                description: '',
                type: '',
                variants: {
                    boolean: {
                        true: '',
                        false: ''
                    },
                    select: [
                        '',
                    ]
                },
            };
            this.editProperty = true;
        },
        createPropertyWorkspace() {
            this.editedPropertyWorkspace = {
                key: '',
                name: '',
                description: '',
                type: '',
                variants: {
                    boolean: {
                        true: '',
                        false: ''
                    },
                    select: [
                        '',
                    ]
                },
            };
            this.editPropertyWorkspace = true;
        },
        editPropertyFunc(property) {
            this.editedProperty = property;
            this.editedProperty.variants = JSON.parse(property.variants)
            this.editProperty = true;
        },
        editPropertyWorkspaceFunc(property) {
            this.editedPropertyWorkspace = property;
            this.editedPropertyWorkspace.variants = JSON.parse(property.variants)
            this.editPropertyWorkspace = true;
        },
        saveProperty() {
            if (this.editedProperty.id) {
                this.editedProperty._method = 'PUT';
                axios.post(route('lk.admin.coworkingProperties.update', {coworkingProperty: this.editedProperty.id}), this.editedProperty)
                    .then(() => {
                        router.reload({only: ['properties']});
                        this.editProperty = false;
                        this.errors = [];
                    })
                    .catch((data) => {
                        this.errors = data.response.data.errors;
                    });
            } else {
                axios.post(route('lk.admin.coworkingProperties.store'), this.editedProperty)
                    .then(() => {
                        router.reload({only: ['properties']});
                        this.editProperty = false;
                        this.errors = [];
                    })
                    .catch((data) => {
                        this.errors = data.response.data.errors;
                    });
            }
        },
        savePropertyWorkspace() {
            if (this.editedPropertyWorkspace.id) {
                this.editedPropertyWorkspace._method = 'PUT';
                axios.post(route('lk.admin.workspaceProperties.update', {workspaceProperty: this.editedPropertyWorkspace.id}), this.editedPropertyWorkspace)
                    .then(() => {
                        router.reload({only: ['properties']});
                        this.editPropertyWorkspace = false;
                        this.errors = [];
                    })
                    .catch((data) => {
                        this.errors = data.response.data.errors;
                    });
            } else {
                axios.post(route('lk.admin.workspaceProperties.store'), this.editedPropertyWorkspace)
                    .then(() => {
                        router.reload({only: ['propertiesWorkspace']});
                        this.editPropertyWorkspace = false;
                        this.errors = [];
                    })
                    .catch((data) => {
                        this.errors = data.response.data.errors;
                    });
            }
        }
    }
}
</script>

<template>
    <Toast position="bottom-right" group="br">
        <template v-slot:icon></template>
    </Toast>
    <Modal :show="editProperty" closeable max-width="3xl">
        <div class="p-8 grid grid-cols-2 gap-8">
            <div class="flex flex-col gap-5">
                <div class="flex flex-col gap-1">
                    <CWInput :disabled="editedProperty.id" pattern="[a-z-]+" uppercase v-model="editedProperty.key"
                             label="Ключ поля"></CWInput>
                    <span class="text-xs ml-1 text-gray-500" v-if="!editedProperty.id">Только латинские буквы, нижнее подчеркивание в качестве разделителя</span>
                    <span class="text-xs ml-1 text-gray-500" v-else>Нельзя изменить после создания</span>
                </div>
                <div class="flex flex-col gap-1">
                    <CWInput v-model="editedProperty.name" label="Название поля"></CWInput>
                    <span class="text-xs ml-1 text-gray-500">Именно так оно будет отображаться на сайте</span>
                </div>
                <div class="flex flex-col gap-1">
                    <CWTextarea v-model="editedProperty.description" label="Описание поля"></CWTextarea>
                    <span class="text-xs ml-1 text-gray-500">Будет видно только партнёрам</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="text-xs ml-0.5 text-neutral-500 font-medium">Тип</span>
                    <Select v-model="editedProperty.type" :options="propertyFieldTypes" optionLabel="name"
                            optionValue="value" placeholder="Тип поля" class="w-full"/>
                </div>
                <button class="cw-button" @click="saveProperty">Сохранить</button>
            </div>
            <div class="flex flex-col gap-2">
                <h3 class="font-semibold">Варианты</h3>
                <div class="grow flex flex-col justify-between gap-2">
                    <div class="flex flex-col gap-2" v-if="editedProperty.type === 'boolean'">
                        <CWInput v-model="editedProperty.variants.boolean.true" label="Надпись если включено"></CWInput>
                        <CWInput v-model="editedProperty.variants.boolean.false"
                                 label="Надпись если отключено"></CWInput>
                    </div>
                    <div class="flex flex-col gap-2" v-else-if="editedProperty.type === 'select'">
                        <CWInput v-for="(field, key) in editedProperty.variants.select"
                                 v-model="editedProperty.variants.select[key]" :label="'Вариант '+(key+1)"></CWInput>
                        <button class="cw-button" @click="editedProperty.variants.select.push('')">Добавить вариант
                        </button>
                    </div>
                    <div class="" v-else></div>
                    <Transition
                        enter-from-class="opacity-0"
                        enter-active-class="duration-200"
                        enter-to-class="opacity-100"
                    >
                        <div class="flex flex-col gap-1 p-5 rounded-2xl bg-red-100"
                             v-if="Object.keys(errors).length > 0">
                            <h3 class="font-semibold flex flex-row gap-2 items-center mb-2">
                                <div class="pi pi-exclamation-triangle text-red-500"></div>
                                Ошибки
                            </h3>
                            <div class="flex flex-col gap-2 text-xs">
                                <div v-for="error in errors" class="flex flex-row flex-wrap gap-2"><span
                                    v-for="value in error">{{ value }}</span></div>
                            </div>
                        </div>
                    </Transition>

                </div>
            </div>
        </div>
    </Modal>
    <Modal :show="editPropertyWorkspace" closeable max-width="3xl">
        <div class="p-8 grid grid-cols-2 gap-8">
            <div class="flex flex-col gap-5">
                <div class="flex flex-col gap-1">
                    <CWInput :disabled="editedPropertyWorkspace.id" pattern="[a-z-]+" uppercase
                             v-model="editedPropertyWorkspace.key" label="Ключ поля"></CWInput>
                    <span class="text-xs ml-1 text-gray-500" v-if="!editedPropertyWorkspace.id">Только латинские буквы, нижнее подчеркивание в качестве разделителя</span>
                    <span class="text-xs ml-1 text-gray-500" v-else>Нельзя изменить после создания</span>
                </div>
                <div class="flex flex-col gap-1">
                    <CWInput v-model="editedPropertyWorkspace.name" label="Название поля"></CWInput>
                    <span class="text-xs ml-1 text-gray-500">Именно так оно будет отображаться на сайте</span>
                </div>
                <div class="flex flex-col gap-1">
                    <CWTextarea v-model="editedPropertyWorkspace.description" label="Описание поля"></CWTextarea>
                    <span class="text-xs ml-1 text-gray-500">Будет видно только партнёрам</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="text-xs ml-0.5 text-neutral-500 font-medium">Тип</span>
                    <Select v-model="editedPropertyWorkspace.type" :options="propertyFieldTypes" optionLabel="name"
                            optionValue="value" placeholder="Тип поля" class="w-full"/>
                </div>
                <button class="cw-button" @click="savePropertyWorkspace">Сохранить</button>
            </div>
            <div class="flex flex-col gap-2">
                <h3 class="font-semibold">Варианты</h3>
                <div class="grow flex flex-col justify-between gap-2">
                    <div class="flex flex-col gap-2" v-if="editedPropertyWorkspace.type === 'boolean'">
                        <CWInput v-model="editedPropertyWorkspace.variants.boolean.true"
                                 label="Надпись если включено"></CWInput>
                        <CWInput v-model="editedPropertyWorkspace.variants.boolean.false"
                                 label="Надпись если отключено"></CWInput>
                    </div>
                    <div class="flex flex-col gap-2" v-else-if="editedPropertyWorkspace.type === 'select'">
                        <CWInput v-for="(field, key) in editedPropertyWorkspace.variants.select"
                                 v-model="editedPropertyWorkspace.variants.select[key]"
                                 :label="'Вариант '+(key+1)"></CWInput>
                        <button class="cw-button" @click="editedPropertyWorkspace.variants.select.push('')">Добавить
                            вариант
                        </button>
                    </div>
                    <div class="" v-else></div>
                    <Transition
                        enter-from-class="opacity-0"
                        enter-active-class="duration-200"
                        enter-to-class="opacity-100"
                    >
                        <div class="flex flex-col gap-1 p-5 rounded-2xl bg-red-100"
                             v-if="Object.keys(errors).length > 0">
                            <h3 class="font-semibold flex flex-row gap-2 items-center mb-2">
                                <div class="pi pi-exclamation-triangle text-red-500"></div>
                                Ошибки
                            </h3>
                            <div class="flex flex-col gap-2 text-xs">
                                <div v-for="error in errors" class="flex flex-row flex-wrap gap-2"><span
                                    v-for="value in error">{{ value }}</span></div>
                            </div>
                        </div>
                    </Transition>

                </div>
            </div>
        </div>
    </Modal>
    <AdminLayout>
        <template v-slot:title>
            Настройки системы
        </template>
        <!-- Меню -->
        <template v-slot:after-header>
            <div class="flex flex-row justify-between w-full gap-5 items-center">
                <div class="flex flex-row gap-3 mt-8 flex-wrap">
                    <button @click="activeTab = index" v-for="(tab, index) in tabs"
                            :class="{'text-white bg-cw-rose':index === activeTab, 'text-gray-800 bg-gray-200 hover:bg-gray-300 disabled:opacity-30':index !== activeTab}"
                            class="px-3 py-1 text-sm rounded-full font-semibold duration-200">{{ tab }}
                    </button>
                </div>
                <button v-if="activeTab == 0" class="cw-button" @click="save">Сохранить</button>
                <button v-if="activeTab === 3" class="cw-button" @click="showAddAdminRole = true">Добавить
                    администратора
                </button>
            </div>
        </template>
        <template v-slot:withBackground>
            <div class="flex flex-col gap-3" v-if="activeTab === 1">
                <div v-if="properties.length > 0 ">
                    <h2 class="text-lg font-semibold">Свойства коворкинга</h2>
                    <span class="text-sm text-gray-500">Эти свойства будут доступны для заполнения партнёрами и отобразятся на странице коворкинга</span>
                    <div class="flex flex-col">
                        <div class="flex flex-row gap-3 items-center py-2.5 border-b">
                            <span class="text-gray-500 uppercase text-xs w-2/12">Ключ</span>
                            <span class="text-gray-500 uppercase text-xs w-4/12">Название</span>
                            <span class="text-gray-500 uppercase text-xs w-2/12">Тип</span>
                            <span class="text-gray-500 uppercase text-xs">Обязательный</span>
                        </div>
                        <button @click="editPropertyFunc(property)" v-for="property in properties"
                                class="flex flex-row gap-3 items-center py-2.5 hover:bg-gray-100 duration-200 text-left">
                            <span class="text-gray-500 uppercase text-xs w-2/12">{{ property.key }}</span>
                            <span class="text-sm font-medium w-4/12">{{ property.name }}</span>
                            <span class="text-sm w-2/12">{{ property.type }}</span>
                            <span class="pi pi-check"
                                  :class="{'text-green-600':property.is_required, 'text-gray-300':!property.is_required}"></span>
                        </button>
                        <button class="cw-button" @click="createProperty">Добавить параметр</button>
                    </div>

                </div>
                <div v-else-if="properties.length === 0"
                     class="flex justify-center items-center flex-col gap-3 text-gray-500 text-center w-full">
                    Свойства коворкинга ещё не добавлены, поэтому тут ничего нет
                    <button class="cw-button" @click="createProperty">Добавить параметр</button>
                </div>

            </div>
            <div v-if="activeTab === 2">
                <div v-if="propertiesWorkspace.length > 0 ">
                    <h2 class="text-lg font-semibold">Свойства рабочих мест</h2>
                    <span class="text-sm text-gray-500">Эти свойства будут доступны для заполнения партнёрами и отобразятся на странице коворкинга</span>
                    <div class="flex flex-col">
                        <div class="flex flex-row gap-3 items-center py-2.5 border-b">
                            <span class="text-gray-500 uppercase text-xs w-2/12">Ключ</span>
                            <span class="text-gray-500 uppercase text-xs w-4/12">Название</span>
                            <span class="text-gray-500 uppercase text-xs w-2/12">Тип</span>
                            <span class="text-gray-500 uppercase text-xs">Обязательный</span>
                        </div>
                        <button @click="editPropertyWorkspaceFunc(property)" v-for="property in propertiesWorkspace"
                                class="flex flex-row gap-3 items-center py-2.5 hover:bg-gray-100 duration-200 text-left">
                            <span class="text-gray-500 uppercase text-xs w-2/12">{{ property.key }}</span>
                            <span class="text-sm font-medium w-4/12">{{ property.name }}</span>
                            <span class="text-sm w-2/12">{{ property.type }}</span>
                            <span class="pi pi-check"
                                  :class="{'text-green-600':property.is_required, 'text-gray-300':!property.is_required}"></span>
                        </button>
                        <button class="cw-button" @click="createPropertyWorkspace">Добавить параметр</button>
                    </div>

                </div>
                <div v-else-if="propertiesWorkspace.length === 0"
                     class="flex justify-center items-center flex-col gap-3 text-gray-500 text-center w-full">
                    Свойства рабочих мест ещё не добавлены, поэтому тут ничего нет
                    <button class="cw-button" @click="createPropertyWorkspace">Добавить параметр</button>
                </div>

            </div>
            <div v-if="activeTab === 3">
                <AdminRole ref="adminRoleComponent" :partnerId="null" :coworkingId="null"/>
            </div>
            <div v-if="showAddAdminRole" class="fixed inset-0 flex items-center justify-center">
                <AddAdminRole :show="showAddAdminRole" @close="showAddAdminRole = false" @admin-added="refreshAdminList"/>
            </div>
        </template>
    </AdminLayout>
</template>

