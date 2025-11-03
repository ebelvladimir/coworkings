<template>
    <div class="flex flex-col gap-2">
        <span class="text-xs ml-0.5 text-neutral-500 font-medium" v-if="label">{{ label }}</span>
        <button
            @click="showModal = true"
            :class="{'border border-rose-500': error, 'border-transparent focus:border-transparent': !error}"
            class="cw-input min-w-[14rem] flex flex-row w-max font-semibold gap-2 items-center"
            @change="$emit('change', $event)"
            @focusin="$emit('focusin', $event)">
            
            <!-- Отображение выбранных станций -->
            <div class="flex flex-wrap gap-1 items-center">
                <span 
                    v-if="selectedStations.length === 0" 
                    class="text-neutral-400"
                >
                    {{ placeholder || 'Выберите станции метро' }}
                </span>
                <div 
                    v-else
                    class="flex flex-wrap gap-1"
                >
                    <div 
                        v-for="station in selectedStations" 
                        :key="getStationKey(station)"
                        class="flex items-center gap-1 bg-neutral-100 rounded-full px-2 py-1 text-xs"
                    >
                        <span 
                            class="rounded-full h-2 w-2"
                            :style="'background:#' + station.color_hex"
                        ></span>
                        {{ station.name }}
                        <button 
                            @click.stop="removeStation(station)"
                            class="text-neutral-500 hover:text-rose-500 text-xs"
                        >
                            ×
                        </button>
                    </div>
                </div>
            </div>
        </button>
        
        <span class="text-xs ml-0.5 text-rose-500" v-if="error">{{ error }}</span>
        
        <ListModal closeable :show="showModal" @close="showModal = false">
            <div class="p-6 flex flex-col gap-3">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Выберите станции метро</h3>
                    <button 
                        @click="showModal = false"
                        class="text-neutral-500 hover:text-neutral-700 duration-300 p-1 rounded-full hover:bg-neutral-100"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                
                <!-- Счетчик выбранных -->
                <div class="text-sm text-neutral-600">
                    Выбрано: {{ tempSelection.length }}
                </div>
                
                <CWInput placeholder="Поиск станции" @input="onSearchInput"></CWInput>
                
                <ScrollPanel style="width: 100%; height: 200px">
                    <div class="flex flex-col gap-1 w-full">
                        <button
                            @click="toggleStation(option)"
                            class="rounded-xl w-full flex flex-row items-center text-sm font-semibold px-5 py-4 gap-3 duration-300"
                            :class="isSelected(option) ? 
                                'bg-blue-100 hover:bg-blue-200 border border-blue-300' : 
                                'bg-neutral-100 hover:bg-neutral-200'"
                            v-for="(option, ind) in filteredOptions"
                            :key="getOptionKey(option, ind)">
                            
                            <!-- Чекбокс -->
                            <div class="flex items-center justify-center w-5 h-5 border border-neutral-300 rounded">
                                <svg 
                                    v-if="isSelected(option)"
                                    xmlns="http://www.w3.org/2000/svg" 
                                    class="h-4 w-4 text-blue-600" 
                                    viewBox="0 0 20 20" 
                                    fill="currentColor"
                                >
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            
                            <span 
                                v-if="option.color_hex" 
                                class="rounded-full h-2 w-2"
                                :style="'background:#' + option.color_hex"
                            ></span>
                            {{ option.name }}
                        </button>
                    </div>
                </ScrollPanel>
                
                <!-- Кнопки действий -->
                <div class="flex justify-between gap-2 pt-2">
                    <button
                        @click="clearSelection"
                        class="px-4 py-2 text-sm text-neutral-600 hover:text-neutral-800 hover:bg-neutral-100 rounded-lg duration-300"
                    >
                        Очистить
                    </button>
                    <button
                        @click="applySelection"
                        class="px-4 py-2 text-sm bg-blue-600 text-white hover:bg-blue-700 rounded-lg duration-300"
                    >
                        Применить
                    </button>
                </div>
            </div>
        </ListModal>
    </div>
</template>

<script>
import ListModal from "@/Components/ListModal.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import ScrollPanel from "primevue/scrollpanel";

export default {
    name: 'CWModalSelectMultiple',
    components: {
        ListModal,
        CWInput,
        ScrollPanel
    },
    props: {
        label: {
            type: String,
            default: null
        },
        placeholder: {
            type: String,
            default: 'Выберите станции метро'
        },
        error: {
            type: String,
            default: ''
        },
        modelValue: {
            type: [Array, Object],
            default: () => []
        },
        options: {
            type: Array,
            default: () => []
        }
    },
    emits: ['change', 'focusin', 'update:modelValue'],
    data() {
        return {
            searchTerm: '',
            showModal: false,
            tempSelection: [] // Временное хранилище выбранных станций
        };
    },
    computed: {
        filteredOptions() {
            if (!this.searchTerm) {
                return this.options;
            }
            const lowerCaseSearchTerm = this.searchTerm.toLowerCase();
            return this.options.filter(option =>
                option.name.toLowerCase().includes(lowerCaseSearchTerm)
            );
        },
        selectedStations() {
            // Гарантируем, что всегда возвращаем массив
            if (Array.isArray(this.modelValue)) {
                return this.modelValue;
            }
            // Если пришел объект, оборачиваем в массив
            if (this.modelValue && typeof this.modelValue === 'object' && Object.keys(this.modelValue).length > 0) {
                return [this.modelValue];
            }
            return [];
        }
    },
    watch: {
        modelValue: {
            handler(newVal) {
                // Безопасная синхронизация временного хранилища
                if (Array.isArray(newVal)) {
                    this.tempSelection = [...newVal];
                } else if (newVal && typeof newVal === 'object' && Object.keys(newVal).length > 0) {
                    this.tempSelection = [newVal];
                } else {
                    this.tempSelection = [];
                }
            },
            immediate: true,
            deep: true
        }
    },
    methods: {
        // Безопасное получение ключа для станции
        getStationKey(station) {
            return station.id || station.name || Math.random().toString(36);
        },
        
        // Безопасное получение ключа для опции
        getOptionKey(option, index) {
            return option.id || option.name || index;
        },
        
        // Проверка, выбрана ли станция
        isSelected(option) {
            if (!option) return false;
            return this.tempSelection.some(station => {
                if (station.id && option.id) {
                    return station.id === option.id;
                }
                return station.name === option.name;
            });
        },
        
        // Переключение выбора станции
        toggleStation(option) {
            if (!option) return;
            
            const index = this.tempSelection.findIndex(station => {
                if (station.id && option.id) {
                    return station.id === option.id;
                }
                return station.name === option.name;
            });
            
            if (index > -1) {
                // Удаляем если уже выбрана
                this.tempSelection.splice(index, 1);
            } else {
                // Добавляем если не выбрана
                this.tempSelection.push({...option});
            }
        },
        
        // Удаление станции из выбранных (в основном поле)
        removeStation(stationToRemove) {
            if (!stationToRemove) return;
            
            const newSelection = this.selectedStations.filter(station => {
                if (station.id && stationToRemove.id) {
                    return station.id !== stationToRemove.id;
                }
                return station.name !== stationToRemove.name;
            });
            
            this.$emit('update:modelValue', newSelection);
        },
        
        // Очистка выбора
        clearSelection() {
            this.tempSelection = [];
        },
        
        // Применение выбора
        applySelection() {
            this.$emit('update:modelValue', [...this.tempSelection]);
            this.showModal = false;
        },
        
        onSearchInput(event) {
            this.searchTerm = event;
        }
    }
}
</script>

<style scoped>
/* .cw-input {
    @apply border border-neutral-300 rounded-xl px-5 py-4 bg-white text-neutral-700 duration-300 hover:border-neutral-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50;
} */
</style>