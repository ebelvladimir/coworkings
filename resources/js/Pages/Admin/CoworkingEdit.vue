<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import CWTextarea from "@/Components/Desktop/CWTextarea.vue";
import Select from "primevue/select";
import {router} from "@inertiajs/vue3";
import Toast from "primevue/toast";
import CWModalSelect from "@/Components/Desktop/CWModalSelect.vue";
import SelectButton from "primevue/selectbutton";
import CWModalAddTariff from "@/Components/Desktop/CWModalAddTariff.vue";
import Modal from "@/Components/Modal.vue";
import AdminRole from "@/Components/Desktop/AdminRole.vue";
import CoverUploader from "@/Components/CoverUploader.vue";
import CardUploader from "@/Components/CardUploader.vue";
import AddAdminRole from "@/Components/Desktop/AddAdminRole.vue";
import WorkspaceModal from "@/Pages/Admin/WorkspaceModal.vue";
import WorkspacesIndex from "@/Pages/Admin/WorkspacesIndex.vue";
import CWModalAddService from "@/Components/Desktop/CWModalAddService.vue";
import Services from "@/Components/Desktop/Services.vue";
import Tariffs from "@/Components/Desktop/Tariffs.vue";

export default {
    name: "CoworkingEdit",
    components: {
        Tariffs,
        Services,
        CWModalAddService,
        WorkspacesIndex,
        WorkspaceModal,
        CardUploader,
        CoverUploader,
        AddAdminRole,
        AdminRole, CWTextarea, CWInput, AdminLayout, Select, Toast, SelectButton, Modal, CWModalAddTariff, CWModalSelect
    },
    props: {
        partnerId: Number,
        cities: Object,
        metro: Object,
        coworking: {
            type: Object,
            default: {
                name: '',
                address: '',
                description: '',
                partner_id: 0,
                city_id: 0,
                metro_station_id: 0,
                is_available: false,
                metro_station: {}
            }
        },
        servProperties: Object
    },
    mounted() {
        if (this.coworking.city_id !== 0) {
            this.isCreate = false;
        } else {
            this.coworking.partner_id = this.partnerId;
        }
        this.editedCoworking = this.coworking;
        
        // Инициализируем свойства с правильной структурой
        this.initializeProperties();
        
        this.parameters = {partner: this.partnerId, coworking: this.editedCoworking.id}
        console.log('Properties:', this.properties);
    },
    data() {
        return {
            editedCoworking: {},
            activeTab: 0,
            isCreate: true,

            showAddAdminRole: false,
            showModalAddTariff: false,
            showModalAddService: false,

            editedTariff: {},
            tariffs: {},

            tabs: [
                {
                    label: 'Основные сведения',
                },
                {
                    label: 'Дополнительные сведения',
                },
                {
                    label: 'Администраторы',
                },
                {
                    label: 'Рабочие места',
                    onClick: () => {
                        this.$nextTick(() => {
                            this.$refs.workspaces.getWorkspaces();
                        });
                    }
                },
                {
                    label: 'Тарифы',
                },
                {
                    label: 'Дополнительные услуги',
                },
            ],
            properties: [],
            propertyValues: {},
            parameters: {},
            savingProperties: false,
        }
    },
    methods: {
        // Инициализация свойств
        initializeProperties() {
            if (this.servProperties && Array.isArray(this.servProperties)) {
                this.properties = this.servProperties;
                
                // Создаем объект для быстрого доступа к значениям свойств
                this.properties.forEach(property => {
                    let value = property.value || '';
                    
                    console.log("Initializing property:", property.property?.name, "Value:", value, "Type:", this.getPropertyType(property));
                    
                    // Для boolean полей получаем правильное boolean значение
                    if (this.getPropertyType(property) === 'boolean') {
                        value = this.getBooleanValue(property);
                        console.log("Converted boolean value:", value);
                    }
                    console.log(property)
                    // Используем уникальный ключ на основе ID свойства
                    const uniqueKey = `prop_${property.property.id}`;
                    // Заменяем this.$set на прямое присваивание
                    this.propertyValues[uniqueKey] = value;
                });
                
                console.log("Final propertyValues:", this.propertyValues);
            }
        },

        // Получение boolean значения из variants
        getBooleanValue(property) {
            if (!property.property?.variants) return null;
            
            try {
                const variants = JSON.parse(property.property.variants);
                const booleanVariants = variants['boolean'];
                
                if (!booleanVariants || typeof booleanVariants !== 'object') {
                    return null;
                }
                
                // Получаем текущее значение свойства
                const currentValue = property.value;
                console.log("Current property value:", currentValue);
                
                // Если значение уже boolean или строка 'true'/'false'
                if (currentValue === true || currentValue === 'true' || currentValue === '1') {
                    return true;
                } else if (currentValue === false || currentValue === 'false' || currentValue === '0') {
                    return false;
                }
                
                // Если значение равно одному из label, находим соответствующий boolean
                if (typeof currentValue === 'string') {
                    for (const [key, label] of Object.entries(booleanVariants)) {
                        const decodedLabel = this.decodeUnicode(label);
                        if (currentValue === decodedLabel) {
                            return key === 'true' || key === '1';
                        }
                    }
                }
                
                return null;
                
            } catch (error) {
                console.error('Ошибка парсинга boolean значения:', error);
                return null;
            }
        },

        // Альтернативный метод - получить boolean по ключу
        getBooleanByKey(property, key) {
            if (!property.property?.variants) return null;
            
            try {
                const variants = JSON.parse(property.property.variants);
                const booleanVariants = variants['boolean'];
                
                if (!booleanVariants || typeof booleanVariants !== 'object') {
                    return null;
                }
                
                // Возвращаем boolean значение для ключа
                if (key === 'true' || key === '1') {
                    return true;
                } else if (key === 'false' || key === '0') {
                    return false;
                }
                
                return null;
                
            } catch (error) {
                console.error('Ошибка парсинга boolean по ключу:', error);
                return null;
            }
        },

        // Метод для получения всех boolean вариантов в формате {label, value}
        getBooleanVariants(property) {
            if (!property.property?.variants) return [];
            
            try {
                const variants = JSON.parse(property.property.variants);
                const booleanVariants = variants['boolean'];
                
                if (!booleanVariants || typeof booleanVariants !== 'object') {
                    return [];
                }
                
                const result = [];
                for (const [key, label] of Object.entries(booleanVariants)) {
                    const decodedLabel = this.decodeUnicode(label);
                    const booleanValue = this.getBooleanByKey(property, key);
                    
                    if (booleanValue !== null) {
                        result.push({
                            label: decodedLabel,
                            value: booleanValue
                        });
                    }
                }
                
                return result;
                
            } catch (error) {
                console.error('Ошибка парсинга boolean вариантов:', error);
                return [];
            }
        },

        // Генерация ключа для свойства
        generatePropertyKey(property) {
            if (property.property?.name) {
                return property.property.name.toLowerCase().replace(/\s+/g, '_');
            }
            return `property_${property.property.id}`;
        },

        // Получение ключа свойства
        getPropertyKey(property) {
            return `prop_${property.property.id}`;
        },

        refreshAdminList() {
            if (this.$refs.adminRoleComponent) {
                this.$refs.adminRoleComponent.loadUsers();
            }
        },

        // Сохранение основных данных
        async save() {
            if (this.isCreate) {
                axios.post(route('lk.admin.coworkings.store', {partner: this.partnerId}), this.editedCoworking)
                    .then((data) => {
                        this.$toast.add({
                            severity: 'contrast',
                            group: 'br',
                            summary: 'Успешно сохранено',
                            detail: 'Новый коворкинг создан',
                            life: 3000
                        });
                        setTimeout(window.location.replace(route('lk.admin.coworkings.edit', {
                            partner: this.partnerId,
                            coworking: data.data.id
                        })), 3000);
                    }).catch((error) => {
                        console.error('Ошибка при создании партнера:', error);
                    });
            } else {
                this.editedCoworking._method = 'PUT';
                axios.post(route('lk.admin.coworkings.update', {
                    partner: this.coworking.partner_id,
                    coworking: this.editedCoworking.id
                }), this.editedCoworking)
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

        // Сохранение дополнительных свойств
        async saveProperties() {
            if (this.isCreate) {
                this.$toast.add({
                    severity: 'warn',
                    group: 'br',
                    summary: 'Внимание',
                    detail: 'Сначала сохраните основные данные коворкинга',
                    life: 3000
                });
                return;
            }

            this.savingProperties = true;

            try {
                // Подготавливаем данные для массового обновления
                const propertiesData = this.properties.map(property => ({
                    coworking_property_id: property.property.id,
                    key: this.getPropertyKey(property), // Используем правильный ключ
                    value: this.propertyValues[property.property.id] || ''
                }));

                console.log('Sending properties data:', propertiesData);
                console.log('propertyValues:', propertyValues);
                console.log('Presaving property:', property);
                console.log('Saving property:', propertyData);
                const response = await axios.post(route('lk.admin.coworking-property-values.bulk-update'), {
                    coworking_id: this.coworking.id,
                    properties: propertiesData
                });

                if (response.data.success) {
                    this.$toast.add({
                        severity: 'contrast',
                        group: 'br',
                        summary: 'Успешно сохранено',
                        detail: 'Дополнительные свойства обновлены',
                        life: 3000
                    });
                    
                    // Обновляем локальные данные
                    this.properties = response.data.data;
                    this.initializeProperties();
                }

            } catch (error) {
                console.error('Ошибка сохранения свойств:', error);
                let errorMessage = 'Не удалось сохранить дополнительные свойства';
                
                if (error.response && error.response.data && error.response.data.errors) {
                    const errors = error.response.data.errors;
                    errorMessage = Object.values(errors).flat().join(', ');
                }
                
                this.$toast.add({
                    severity: 'error',
                    group: 'br',
                    summary: 'Ошибка',
                    detail: errorMessage,
                    life: 5000
                });
            } finally {
                this.savingProperties = false;
            }
        },

        // Сохранение одного свойства
        async saveProperty(property) {
            if (this.isCreate) {
                this.$toast.add({
                    severity: 'warn',
                    group: 'br',
                    summary: 'Внимание',
                    detail: 'Сначала сохраните основные данные коворкинга',
                    life: 3000
                });
                return;
            }

            try {
                const propertyKey = this.getPropertyKey(property);
                let value = this.propertyValues[propertyKey] || '';
                
                // Для boolean полей преобразуем boolean в строку для сервера
                if (this.getPropertyType(property) === 'boolean') {
                    value = value ? 'true' : 'false';
                }

                const propertyData = {
                    key: property.property.key, // Используем правильный ключ
                    coworking_property_id: property.property.id,
                    coworking_id: this.coworking.id,
                    value: value
                };

                console.log('propertyValues:', this.propertyValues);
                console.log('Presaving property:', property);
                console.log('Saving property:', propertyData);

                let response;
                
                // if (property.property.id) {
                    // Обновление существующего свойства
                response = await axios.put(route('lk.admin.coworking-property-values.update', { id: property.property.id }), propertyData);
                // } else {
                //     // Создание нового свойства
                //     response = await axios.post(route('lk.admin.coworking-property-values.store'), propertyData);
                // }

                if (response.data.success) {
                    this.$toast.add({
                        severity: 'success',
                        group: 'br',
                        summary: 'Успешно',
                        detail: 'Свойство сохранено',
                        life: 2000
                    });
                    
                    // Обновляем локальные данные
                    // const updatedProperty = response.data.data;
                    // const index = this.properties.findIndex(p => p.property.id === property.property.id);
                    // if (index !== -1) {
                    //     this.properties[index] = property;
                    //     // Обновляем значение в propertyValues
                    //     this.propertyValues[propertyKey] = updatedProperty.value;
                    // } else {
                    //     this.properties.push(updatedProperty);
                    // }
                }

            } catch (error) {
                console.error('Ошибка сохранения свойства:', error);
                let errorMessage = 'Не удалось сохранить свойство';
                
                if (error.response && error.response.data && error.response.data.errors) {
                    const errors = error.response.data.errors;
                    errorMessage = Object.values(errors).flat().join(', ');
                }
                
                this.$toast.add({
                    severity: 'error',
                    group: 'br',
                    summary: 'Ошибка',
                    detail: errorMessage,
                    life: 5000
                });
            }
        },

        // Удаление свойства
        async deleteProperty(propertyId) {
            if (!confirm('Вы уверены, что хотите удалить это свойство?')) {
                return;
            }

            try {
                const response = await axios.delete(route('lk.admin.coworking-property-values.destroy', { id: propertyId }));
                
                if (response.data.success) {
                    this.$toast.add({
                        severity: 'success',
                        group: 'br',
                        summary: 'Успешно',
                        detail: 'Свойство удалено',
                        life: 3000
                    });
                    
                    // Удаляем из локального массива и propertyValues
                    const propertyToDelete = this.properties.find(p => p.id === propertyId);
                    if (propertyToDelete) {
                        this.properties = this.properties.filter(p => p.id !== propertyId);
                        const propertyKey = this.getPropertyKey(propertyToDelete);
                        delete this.propertyValues[propertyKey];
                    }
                }

            } catch (error) {
                console.error('Ошибка удаления свойства:', error);
                this.$toast.add({
                    severity: 'error',
                    group: 'br',
                    summary: 'Ошибка',
                    detail: 'Не удалось удалить свойство',
                    life: 3000
                });
            }
        },

        // Получение типа свойства для отображения правильного компонента
        getPropertyType(property) {
            return property.property?.type || 'text';
        },

        // Получение вариантов для select/boolean свойств
        getPropertyVariants(property) {
            // console.log("Property variants string:", property.property?.variants);
            
            if (!property.property?.variants) return [];
            
            try {
                const variants = JSON.parse(property.property.variants);
                const variantData = variants[property.property.type] || [];
                
                // console.log("Parsed variants:", variants);
                // console.log("Variant data for type", property.property.type, ":", variantData);
                
                // Для boolean типа преобразуем объект в массив
                if (property.property.type === 'boolean' && typeof variantData === 'object' && !Array.isArray(variantData)) {
                    const booleanOptions = [];
                    
                    // Обрабатываем каждый ключ в объекте
                    for (const [key, label] of Object.entries(variantData)) {
                        // Декодируем Unicode символы в label
                        const decodedLabel = this.decodeUnicode(label);
                        
                        // Преобразуем строковый ключ в boolean значение
                        let booleanValue;
                        if (key === 'true' || key === '1') {
                            booleanValue = true;
                        } else if (key === 'false' || key === '0') {
                            booleanValue = false;
                        } else {
                            // Если ключ не распознан, используем исходное значение
                            booleanValue = key;
                        }
                        
                        booleanOptions.push({
                            label: decodedLabel,
                            value: booleanValue
                        });
                    }
                    
                    console.log("Processed boolean options:", booleanOptions);
                    return booleanOptions;
                }
                
                // Для select типа, если это массив
                if (property.property.type === 'select' && Array.isArray(variantData)) {
                    // Фильтруем null значения и преобразуем в правильный формат
                    return variantData
                        .filter(item => item !== null)
                        .map(item => ({
                            label: item,
                            value: item
                        }));
                }
                
                return variantData;
            } catch (error) {
                console.error('Ошибка парсинга вариантов свойства:', error);
                return [];
            }
        },

        // Метод для декодирования Unicode символов
        decodeUnicode(str) {
            if (typeof str !== 'string') return str;
            
            // Заменяем Unicode escape последовательности
            return str.replace(/\\u([\dA-F]{4})/gi, function(match, grp) {
                return String.fromCharCode(parseInt(grp, 16));
            });
        },

        // Метод для получения типа свойства
        getPropertyType(property) {
            return property.property?.type || 'text';
        },
        // Получение label для выбранного значения
        getSelectedLabel(property, value) {
            const variants = this.getPropertyVariants(property);
            const found = variants.find(v => v.value === value);
            return found ? found.label : value;
        }
    }
}
</script>

<template>
    <Toast position="bottom-right" group="br">
        <template v-slot:icon></template>
    </Toast>
    <AdminLayout>
        <template v-slot:title>
            {{ editedCoworking.name && editedCoworking.name !== '' ? editedCoworking.name : 'Новый коворкинг' }}
        </template>
        <template v-slot:after-header>
            <div class="flex flex-row justify-between w-full gap-5 items-center">
                <div class="flex flex-row flex-wrap gap-3 mt-8">
                    <button :disabled="isCreate"
                            v-tooltip.bottom="isCreate && index !== activeTab ? 'Станет доступным после сохранения' : ''"
                            @click="() => {activeTab = index; if(tab.onClick) {tab.onClick()}}"
                            v-for="(tab, index) in tabs"
                            :class="{'text-white bg-cw-rose':index === activeTab, 'text-gray-800 bg-gray-200 hover:bg-gray-300 disabled:opacity-30':index !== activeTab}"
                            class="px-3 py-1 text-sm rounded-full font-semibold duration-200 w-max">{{ tab.label }}
                    </button>
                </div>
                <button v-if="activeTab===4" @click="this.$refs.tariffs.showAddModal()" class="cw-button shrink-0">Добавить
                    тариф
                </button>
                <button v-if="activeTab===5" @click="this.$refs.services.showAddModal()" class="cw-button shrink-0">
                    Добавить доп. услугу
                </button>
                <button class="cw-button" @click="save">Сохранить</button>
                <!-- <button v-if="activeTab === 0" class="cw-button" @click="save">Сохранить</button>
                <button v-if="activeTab === 1" class="cw-button" @click="saveProperties" :disabled="savingProperties">
                    {{ savingProperties ? 'Сохранение...' : 'Сохранить свойства' }}
                </button> -->
            </div>
        </template>
        <template v-slot:withBackground>
            <div class="flex flex-col gap-3" v-if="activeTab === 0">
                <h2 class="text-lg font-semibold">Основные сведения</h2>
                <CWInput v-model="editedCoworking.name" label="Название заведения"></CWInput>
                <CWTextarea v-model="editedCoworking.description" label="Описание"/>
                <h2 class="text-lg font-semibold mt-8">Местоположение</h2>
                <div class="grid grid-cols-2 gap-3">
                    <Select v-model="editedCoworking.city_id" @change="editedCoworking.metro_station = {}"
                            :options="cities" optionLabel="name" optionValue="id" placeholder="Город"
                            class="w-full h-min self-end"/>
                    <CWModalSelect v-if="editedCoworking.city_id !== 0" v-model="editedCoworking.metro_station"
                                   label="Станция метро" :options="metro[editedCoworking.city_id]"></CWModalSelect>
                    <CWInput v-model="editedCoworking.address" label="Адрес"></CWInput>
                    <CWInput v-model="editedCoworking.phone" label="Телефон"></CWInput>
                    <CWTextarea v-model="editedCoworking.working_hours" label="График работы"></CWTextarea>
                    <CWInput v-model="editedCoworking.coordinates" label="Координаты"></CWInput>
                </div>
                <h2 class="text-lg font-semibold mt-8">Оформление</h2>
                <CoverUploader :files="[coworking.cover ?? null]" autoupload route-name="lk.admin.coworkings.addFile"
                               :route-parameters="parameters"/>
                <CardUploader :files="[coworking.card ?? null]" autoupload route-name="lk.admin.coworkings.addFile"
                              :route-parameters="parameters"/>
            </div>
            <div class="flex flex-col gap-3" v-if="activeTab === 1">
                <h2 class="text-lg font-semibold">Дополнительные сведения</h2>
                
                <div v-if="properties.length === 0" class="text-center py-8 text-gray-500">
                    Нет дополнительных свойств для отображения
                </div>
                
                <div class="flex flex-col gap-3 divide-y" v-else>
                    <div class="flex flex-row gap-4 py-5" v-for="property in properties" :key="property.id || property.property.id">
                        <div class="w-1/2 flex flex-col gap-2">
                            <h3 class="font-semibold text-md">{{ property.property?.name || property.name }}</h3>
                            <p class="text-sm text-gray-500" v-if="property.property?.description">
                                {{ property.property.description }}
                            </p>
                            <!-- <p class="text-xs text-gray-400" v-if="property.key">
                                Ключ: {{ property.key }}
                            </p> -->
                        </div>
                        <div class="w-1/2 flex items-center gap-3">
                            <!-- Select поле -->
                            <Select v-if="getPropertyType(property) === 'select'" 
                                    v-model="propertyValues[getPropertyKey(property)]"
                                    :options="getPropertyVariants(property)" 
                                    optionLabel="label"
                                    optionValue="value"
                                    placeholder="Выберите значение"
                                    class="w-full h-min"
                                    @change="saveProperty(property)"/>
                            
                            <!-- Boolean поле -->
                            <SelectButton v-if="getPropertyType(property) === 'boolean'" 
                                        v-model="propertyValues[getPropertyKey(property)]"
                                        :options="getPropertyVariants(property)"
                                        optionLabel="label"
                                        optionValue="value"
                                        @change="saveProperty(property)"/>
                            
                            <!-- Text поле -->
                            <div class="flex-1 flex gap-2" v-if="getPropertyType(property) === 'text'">
                                <CWInput v-model="propertyValues[getPropertyKey(property)]" 
                                        class="flex-1"
                                        @blur="saveProperty(property)"/>
                            </div>
                            
                            <!-- Отладочная информация -->
                            <!-- Включите для отладки boolean полей -->
                            <!-- <div class="text-xs text-gray-500" v-if="getPropertyType(property) === 'boolean'">
                                Type: {{ getPropertyType(property) }}<br>
                                Current: {{ propertyValues[getPropertyKey(property)] }}<br>
                                Options: {{ getPropertyVariants(property) }}<br>
                                Variants: {{ property.property?.variants }}
                            </div> -->
                            
                            <!-- Кнопка удаления -->
                            <button v-if="property.id" 
                                    @click="deleteProperty(property.id)"
                                    class="text-red-500 hover:text-red-700 p-1"
                                    title="Удалить свойство">
                                🗑️
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-between items-center mt-4">
                    <span class="text-sm text-gray-500">
                        Изменения сохраняются автоматически при изменении значения
                    </span>
                    <!-- <button class="cw-button" @click="saveProperties" :disabled="savingProperties">
                        {{ savingProperties ? 'Сохранение...' : 'Сохранить все' }}
                    </button> -->
                </div>
            </div>
            <div v-if="activeTab === 2">
                <button v-if="activeTab === 2" class="cw-button mb-4 mx-auto block" @click="showAddAdminRole = true">
                    Добавить администратора
                </button>
                <AdminRole ref="adminRoleComponent" :coworkingId="coworking.id"/>
            </div>
            <div v-if="showAddAdminRole" class="fixed inset-0 flex items-center justify-center">
                <AddAdminRole :show="showAddAdminRole" @close="showAddAdminRole = false" @admin-added="refreshAdminList"
                              :coworkingId="coworking.id"/>
            </div>
            <div v-if="activeTab === 3">
                <WorkspacesIndex ref="workspaces" v-if="coworking.id" :coworkingId="coworking.id"
                                 :partnerId="partnerId"/>
            </div>
            <div v-if="activeTab === 4">
                <Tariffs :coworking="this.coworking" ref="tariffs"/>
            </div>
            <div v-if="activeTab === 5">
                <Services :coworking="this.coworking" ref="services"/>
            </div>
            <div v-if="showAddAdminRole" class="fixed inset-0 flex items-center justify-center">
                <AddAdminRole :show="showAddAdminRole" @close="showAddAdminRole = false"/>
            </div>
        </template>
    </AdminLayout>
</template>