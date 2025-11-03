<script>
import CWInput from "@/Components/Desktop/CWInput.vue";
import CWDatePicker from "@/Components/Desktop/CWDatePicker.vue";
import CWTimePicker from "@/Components/Desktop/CWTimePicker.vue";
import CWCitySelect from "@/Components/Desktop/CWCitySelect.vue";
import CWModalSelect from "@/Components/Desktop/CWModalSelect.vue";
import Footer from "@/Components/Desktop/Footer.vue";
import CoworkingCard from "@/Pages/Site/Desktop/CoworkingCard.vue";
import Card from "@/Pages/Admin/Card.vue";

export default {
    components: {
        CoworkingCard,
        Footer,
        CWCitySelect,
        CWDatePicker,
        CWInput,
        CWTimePicker,
        CWModalSelect,
        Card
    },
    props: {
        cities: Array,
        metro: Array,
    },
    mounted() {
        if (this.cities && this.cities.length > 0) {
            this.selectedCity = this.cities[0];
        }
        
        this.setDefaultTimeRange();
        
        // Инициализация мини-карты
        this.$nextTick(() => {
            setTimeout(() => {
                this.initSimpleMiniMap();
            }, 500);
        });
    },
    data() {
        return {
            date: '',
            timeStart: '',
            timeEnd: '',
            selectedStation: {},
            selectedCity: {},
            searchValue: '',
            prompts: [],
            coworkings: [],
            showFullscreenMap: false,
            // Управление состоянием карт
            maps: {
                mini: {
                    instance: null,
                    initialized: false,
                    container: null
                },
                fullscreen: {
                    instance: null,
                    initialized: false,
                    container: null
                }
            },
            filters: {
                rozetka: false,
                convenient_for_business_meetings: false,
                has_wifi: false,
                has_printer: false,
                coffee_included: false,
                has_children_room: false
            },
            timeOptions: this.generateTimeOptions(),
            showTimeStartDropdown: false,
            showTimeEndDropdown: false
        }
    },
    watch: {
        coworkings(newCoworkings) {
            console.log('Coworkings updated:', newCoworkings.length);
        },
        selectedCity(newCity) {
            this.$nextTick(() => {
                this.updateMapsLocation();
            });
        },
        timeStart(newStartTime) {
            // Автоматически устанавливаем время окончания через 2 часа от начала
            if (newStartTime) {
                const [hours, minutes] = newStartTime.split(':').map(Number);
                let endHours = hours + 2;
                if (endHours > 22) {
                    endHours = 22;
                }
                this.timeEnd = `${endHours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
                
                // Проверяем, что время окончания не раньше времени начала
                this.validateTimeRange();
            }
        }
    },
    methods: {
        generateTimeOptions() {
            const options = [];
            for (let hour = 8; hour <= 22; hour++) {
                for (let minute = 0; minute < 60; minute += 30) {
                    const timeString = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
                    options.push({
                        label: timeString,
                        value: timeString
                    });
                }
            }
            return options;
        },

        setDefaultTimeRange() {
            const now = new Date();
            let startHours = now.getHours();
            let startMinutes = now.getMinutes();
            
            // Округляем время начала до ближайших 30 минут
            startMinutes = Math.ceil(startMinutes / 30) * 30;
            if (startMinutes === 60) {
                startMinutes = 0;
                startHours += 1;
            }
            
            // Если текущее время после 22:00, устанавливаем на завтра
            if (startHours >= 22) {
                startHours = 8;
                startMinutes = 0;
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                this.date = tomorrow.toISOString().split('T')[0];
            }
            
            this.timeStart = `${startHours.toString().padStart(2, '0')}:${startMinutes.toString().padStart(2, '0')}`;
            
            // Устанавливаем время окончания на 2 часа позже
            let endHours = startHours + 2;
            let endMinutes = startMinutes;
            
            if (endHours > 22) {
                endHours = 22;
                endMinutes = 0;
            }
            
            this.timeEnd = `${endHours.toString().padStart(2, '0')}:${endMinutes.toString().padStart(2, '0')}`;
        },

        toggleTimeDropdown(type) {
            if (type === 'start') {
                this.showTimeStartDropdown = !this.showTimeStartDropdown;
                this.showTimeEndDropdown = false;
            } else {
                this.showTimeEndDropdown = !this.showTimeEndDropdown;
                this.showTimeStartDropdown = false;
            }
        },

        selectTime(timeOption, type) {
            if (type === 'start') {
                this.timeStart = timeOption.value;
                this.showTimeStartDropdown = false;
            } else {
                this.timeEnd = timeOption.value;
                this.showTimeEndDropdown = false;
            }
            this.validateTimeRange();
        },

        selectQuickTime(hours, minutes = 0, type) {
            const timeValue = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
            if (type === 'start') {
                this.timeStart = timeValue;
            } else {
                this.timeEnd = timeValue;
            }
            this.validateTimeRange();
        },

        validateTimeRange() {
            if (this.timeStart && this.timeEnd) {
                const start = this.timeToMinutes(this.timeStart);
                const end = this.timeToMinutes(this.timeEnd);
                
                if (end <= start) {
                    // Если время окончания раньше или равно времени начала, добавляем 1 час
                    const [hours, minutes] = this.timeStart.split(':').map(Number);
                    let newEndHours = hours + 1;
                    if (newEndHours > 22) {
                        newEndHours = 22;
                    }
                    this.timeEnd = `${newEndHours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
                }
            }
        },

        timeToMinutes(timeString) {
            const [hours, minutes] = timeString.split(':').map(Number);
            return hours * 60 + minutes;
        },

        getFilteredEndTimeOptions() {
            if (!this.timeStart) return this.timeOptions;
            
            const startMinutes = this.timeToMinutes(this.timeStart);
            return this.timeOptions.filter(option => {
                const optionMinutes = this.timeToMinutes(option.value);
                return optionMinutes > startMinutes;
            });
        },

        getDuration() {
            if (this.timeStart && this.timeEnd) {
                const start = this.timeToMinutes(this.timeStart);
                const end = this.timeToMinutes(this.timeEnd);
                const durationMinutes = end - start;
                
                const hours = Math.floor(durationMinutes / 60);
                const minutes = durationMinutes % 60;
                
                if (hours > 0 && minutes > 0) {
                    return `${hours} ч ${minutes} мин`;
                } else if (hours > 0) {
                    return `${hours} ч`;
                } else {
                    return `${minutes} мин`;
                }
            }
            return '';
        },

        // Остальные методы остаются без изменений
        safeDestroyMap(mapType) {
            try {
                if (this.maps[mapType].instance) {
                    this.maps[mapType].instance.destroy();
                    this.maps[mapType].instance = null;
                    this.maps[mapType].initialized = false;
                    console.log(`${mapType} map destroyed safely`);
                }
            } catch (error) {
                console.warn(`Error destroying ${mapType} map:`, error);
                this.maps[mapType].instance = null;
                this.maps[mapType].initialized = false;
            }
        },

        getCityCoordinates() {
            try {
                return [55.751244, 37.618423]
            } catch (e) {
                console.error('Error parsing coordinates:', e);
            }
            return [55.751244, 37.618423];
        },

        updateMapsLocation() {
            const coordinates = this.getCityCoordinates();
            
            if (this.maps.mini.instance && this.maps.mini.initialized) {
                try {
                    this.maps.mini.instance.setLocation({
                        center: [coordinates[1], coordinates[0]],
                        zoom: 10
                    });
                } catch (error) {
                    console.warn('Error updating mini map location:', error);
                }
            }

            if (this.maps.fullscreen.instance && this.maps.fullscreen.initialized) {
                try {
                    this.maps.fullscreen.instance.setLocation({
                        center: [coordinates[1], coordinates[0]],
                        zoom: 12
                    });
                } catch (error) {
                    console.warn('Error updating fullscreen map location:', error);
                }
            }
        },

        async initSimpleMiniMap() {
            this.safeDestroyMap('mini');

            try {
                console.log('Initializing mini map...');

                const mapElement = this.$refs.miniMap;
                if (!mapElement) {
                    console.error('Mini map element not found in DOM');
                    return;
                }

                mapElement.innerHTML = '';

                if (mapElement.offsetWidth === 0 || mapElement.offsetHeight === 0) {
                    console.warn('Map element has zero dimensions, retrying...');
                    setTimeout(() => {
                        this.initSimpleMiniMap();
                    }, 1000);
                    return;
                }

                if (typeof ymaps3 === 'undefined') {
                    console.error('YMap API not loaded');
                    return;
                }

                await ymaps3.ready;
                console.log('YMap API ready for mini map');

                const {YMap, YMapDefaultSchemeLayer, YMapDefaultFeaturesLayer} = ymaps3;

                const coordinates = this.getCityCoordinates();

                this.maps.mini.instance = new YMap(
                    mapElement,
                    {
                        location: {
                            center: [coordinates[1], coordinates[0]],
                            zoom: 10
                        }
                    }
                );

                this.maps.mini.instance.addChild(new YMapDefaultSchemeLayer());
                this.maps.mini.instance.addChild(new YMapDefaultFeaturesLayer());

                this.maps.mini.initialized = true;
                this.maps.mini.container = mapElement;

                console.log('Mini map created successfully');

            } catch (error) {
                console.error('Error creating mini map:', error);
                this.safeDestroyMap('mini');
            }
        },

        async initSimpleFullscreenMap() {
            this.safeDestroyMap('fullscreen');

            try {
                console.log('Initializing fullscreen map...');

                if (typeof ymaps3 === 'undefined') {
                    console.error('YMap API not loaded');
                    return;
                }

                await ymaps3.ready;
                console.log('YMap API ready for fullscreen map');

                const {YMap, YMapDefaultSchemeLayer, YMapDefaultFeaturesLayer} = ymaps3;

                const coordinates = this.getCityCoordinates();

                const mapElement = this.$refs.fullscreenMap;
                if (!mapElement) {
                    console.error('Fullscreen map element not found');
                    return;
                }

                mapElement.innerHTML = '';

                if (mapElement.offsetWidth === 0 || mapElement.offsetHeight === 0) {
                    console.warn('Fullscreen map element has zero dimensions, retrying...');
                    setTimeout(() => {
                        this.initSimpleFullscreenMap();
                    }, 500);
                    return;
                }

                this.maps.fullscreen.instance = new YMap(
                    mapElement,
                    {
                        location: {
                            center: [coordinates[1], coordinates[0]],
                            zoom: 12
                        },
                        behaviors: ['drag', 'scrollZoom', 'pinchZoom']
                    }
                );

                this.maps.fullscreen.instance.addChild(new YMapDefaultSchemeLayer());
                this.maps.fullscreen.instance.addChild(new YMapDefaultFeaturesLayer());

                this.maps.fullscreen.initialized = true;
                this.maps.fullscreen.container = mapElement;

                console.log('Fullscreen map created successfully');

            } catch (error) {
                console.error('Error creating fullscreen map:', error);
                this.safeDestroyMap('fullscreen');
            }
        },

        async search(event) {
            this.searchValue = event;
            
            try {
                const response = await axios.post(route('search_coworking'), {
                    name: event, 
                    city_id: this.selectedCity.id || '',
                    filters: this.getActiveFilters()
                });
                
                this.prompts = response.data;
                
            } catch (error) {
                console.error('Search error:', error);
            }
        },

        toggleFilter(filterName) {
            this.filters[filterName] = !this.filters[filterName];
        },

        getActiveFilters() {
            return Object.keys(this.filters).filter(key => this.filters[key]);
        },

        async query() {
            try {
                const params = {
                    city_id: this.selectedCity.id,
                    name: this.searchValue || '',
                    filters: this.getActiveFilters()
                };
                
                if (this.selectedStation && this.selectedStation.id) {
                    params.metro_station_id = this.selectedStation.id;
                }
                
                if (this.date) {
                    params.date = this.date;
                }
                
                // Отправляем оба времени
                if (this.timeStart) {
                    params.time_start = this.timeStart;
                }
                
                if (this.timeEnd) {
                    params.time_end = this.timeEnd;
                }

                console.log('Searching with params:', params);

                const response = await axios.get(route('coworkings.get'), {
                    params: params
                });
                
                this.coworkings = response.data;
                console.log('Found coworkings:', this.coworkings.length);
                
            } catch (error) {
                console.error('Query error:', error);
                
                this.$toast?.add({
                    severity: 'error',
                    summary: 'Ошибка поиска',
                    detail: 'Не удалось загрузить коворкинги',
                    life: 3000
                });
            }
        },

        scrollToWorkPlace() {
            if (this.$refs.workPlaceSection) {
                this.$refs.workPlaceSection.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        },

        toggleFullscreenMap() {
            this.showFullscreenMap = !this.showFullscreenMap;
            
            if (this.showFullscreenMap) {
                this.$nextTick(() => {
                    setTimeout(() => {
                        this.initSimpleFullscreenMap();
                    }, 300);
                });
            } else {
                this.safeDestroyMap('fullscreen');
            }
        }
    },
    
    beforeUnmount() {
        this.safeDestroyMap('mini');
        this.safeDestroyMap('fullscreen');
    }
}
</script>

<template>
    <div class="bg-neutral-100 py-12 min-h-screen flex flex-col gap-12">
        <div class="max-w-[1400px] flex flex-col gap-12 mx-auto">
            <div class="w-11/12 rounded-4xl bg-white p-16 h-[70vh] mx-auto relative overflow-hidden">
                <div class="flex flex-col gap-3 justify-between h-full">
                    <div class="flex flex-row gap-3 justify-between items-center">
                        <img src="/logo.svg" class="h-8">
                        <div class="flex flex-row gap-10 items-center font-semibold text-sm">
                            <a href="#">Тарифы</a>
                            <a :href="route('resourceShow',{route:'rules'})">Правила сервиса</a>
                            <a href="#">Техническая поддержка</a>
                            <a href="#">Партнёрам</a>
                            <a href="/register" class="bg-[#CF435D] text-white px-3 py-1 rounded-xl">Зарегистрироваться</a>
                        </div>
                    </div>
                    <h1 class="text-8xl font-semibold ml-auto w-2/3 text-right text-neutral-600">Сервис аренды рабочих
                        мест</h1>
                    <button
                        @click="scrollToWorkPlace"
                        class="w-max flex flex-row gap-2 font-semibold text-rose-500 hover:text-rose-700 duration-300 items-center text-lg ml-auto">
                        Подобрать рабочее место
                        <svg class="h-2 stroke-current" viewBox="0 0 26 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 1L13.0182 11.6829L25.0364 1" stroke-width="2.67071"/>
                        </svg>
                    </button>
                </div>
                <img src="/map.png" class="absolute -left-5 bottom-0 h-full w-auto z-0">
            </div>
            <div ref="workPlaceSection" class="w-11/12 rounded-4xl bg-white p-12 mx-auto grid grid-cols-7 gap-20">
                <div class="flex flex-col gap-5 col-span-5 justify-between">
                    <div class="flex flex-col gap-5 w-full">
                        <div class="flex flex-row items-center gap-2">
                            <h2 class="text-lg font-semibold text-neutral-800">Подобрать рабочее место в </h2>
                            <CWCitySelect @change="updateMap" v-model="selectedCity" :options="cities"/>
                        </div>
                        <CWInput @input="search($event)" :prompts="this.prompts" :model-value='this.searchValue'
                                placeholder="Искать по названию"/>
                        <div class="flex flex-row gap-3">
                            <CWModalSelect v-model="selectedStation" label="Станция метро"
                                         :options="metro[selectedCity.id]"></CWModalSelect>

                            <div class="flex flex-col gap-2">
                                <label class="text-xs ml-0.5 text-neutral-500 font-medium">Дата</label>
                                <CWDatePicker v-model="date" @update:modelValue="console.log($event)"/>
                            </div>

                            <!-- Время начала -->
                            <div class="flex flex-col gap-2 relative">
                                <label class="text-xs ml-0.5 text-neutral-500 font-medium">Время начала</label>
                                <div class="relative">
                                    <input 
                                        v-model="timeStart"
                                        @click="toggleTimeDropdown('start')"
                                        placeholder="HH:MM"
                                        class="cw-input w-full pr-8 cursor-pointer"
                                        readonly
                                    />
                                    <div class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400">
                                        <i class="pi pi-clock"></i>
                                    </div>
                                    
                                    <div 
                                        v-if="showTimeStartDropdown"
                                        class="absolute top-full left-0 right-0 bg-white border border-gray-200 rounded-lg shadow-lg z-20 max-h-48 overflow-y-auto mt-1"
                                    >
                                        <div class="p-2 border-b border-gray-100">
                                            <!-- <div class="text-xs text-gray-500 mb-1">Быстрый выбор:</div>
                                            <div class="flex flex-wrap gap-1">
                                                <button 
                                                    @click="selectQuickTime(9, 0, 'start')"
                                                    class="px-2 py-1 text-xs border border-gray-200 rounded hover:bg-rose-50 hover:border-rose-200"
                                                >
                                                    09:00
                                                </button>
                                                <button 
                                                    @click="selectQuickTime(12, 0, 'start')"
                                                    class="px-2 py-1 text-xs border border-gray-200 rounded hover:bg-rose-50 hover:border-rose-200"
                                                >
                                                    12:00
                                                </button>
                                                <button 
                                                    @click="selectQuickTime(15, 0, 'start')"
                                                    class="px-2 py-1 text-xs border border-gray-200 rounded hover:bg-rose-50 hover:border-rose-200"
                                                >
                                                    15:00
                                                </button>
                                                <button 
                                                    @click="selectQuickTime(18, 0, 'start')"
                                                    class="px-2 py-1 text-xs border border-gray-200 rounded hover:bg-rose-50 hover:border-rose-200"
                                                >
                                                    18:00
                                                </button>
                                            </div> -->
                                        </div>
                                        
                                        <div class="max-h-32 overflow-y-auto">
                                            <button 
                                                v-for="timeOption in timeOptions"
                                                :key="'start-' + timeOption.value"
                                                @click="selectTime(timeOption, 'start')"
                                                :class="{'bg-rose-50 text-rose-600': timeStart === timeOption.value}"
                                                class="w-full px-3 py-2 text-left text-sm hover:bg-gray-50 border-b border-gray-100 last:border-b-0"
                                            >
                                                {{ timeOption.label }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Время окончания -->
                            <div class="flex flex-col gap-2 relative">
                                <label class="text-xs ml-0.5 text-neutral-500 font-medium">Время окончания</label>
                                <div class="relative">
                                    <input 
                                        v-model="timeEnd"
                                        @click="toggleTimeDropdown('end')"
                                        placeholder="HH:MM"
                                        class="cw-input w-full pr-8 cursor-pointer"
                                        readonly
                                    />
                                    <div class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400">
                                        <i class="pi pi-clock"></i>
                                    </div>
                                    
                                    <div 
                                        v-if="showTimeEndDropdown"
                                        class="absolute top-full left-0 right-0 bg-white border border-gray-200 rounded-lg shadow-lg z-20 max-h-48 overflow-y-auto mt-1"
                                    >
                                        <div class="p-2 border-b border-gray-100">
                                            <!-- <div class="text-xs text-gray-500 mb-1">Быстрый выбор:</div>
                                            <div class="flex flex-wrap gap-1">
                                                <button 
                                                    @click="selectQuickTime(11, 0, 'end')"
                                                    class="px-2 py-1 text-xs border border-gray-200 rounded hover:bg-rose-50 hover:border-rose-200"
                                                >
                                                    11:00
                                                </button>
                                                <button 
                                                    @click="selectQuickTime(14, 0, 'end')"
                                                    class="px-2 py-1 text-xs border border-gray-200 rounded hover:bg-rose-50 hover:border-rose-200"
                                                >
                                                    14:00
                                                </button>
                                                <button 
                                                    @click="selectQuickTime(17, 0, 'end')"
                                                    class="px-2 py-1 text-xs border border-gray-200 rounded hover:bg-rose-50 hover:border-rose-200"
                                                >
                                                    17:00
                                                </button>
                                                <button 
                                                    @click="selectQuickTime(20, 0, 'end')"
                                                    class="px-2 py-1 text-xs border border-gray-200 rounded hover:bg-rose-50 hover:border-rose-200"
                                                >
                                                    20:00
                                                </button>
                                            </div> -->
                                        </div>
                                        
                                        <div class="max-h-32 overflow-y-auto">
                                            <button 
                                                v-for="timeOption in getFilteredEndTimeOptions()"
                                                :key="'end-' + timeOption.value"
                                                @click="selectTime(timeOption, 'end')"
                                                :class="{'bg-rose-50 text-rose-600': timeEnd === timeOption.value}"
                                                class="w-full px-3 py-2 text-left text-sm hover:bg-gray-50 border-b border-gray-100 last:border-b-0"
                                            >
                                                {{ timeOption.label }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Продолжительность -->
                            <div class="flex flex-col gap-2" v-if="timeStart && timeEnd">
                                <label class="text-xs ml-0.5 text-neutral-500 font-medium">Продолжительность</label>
                                <div class="cw-input bg-rose-50 text-rose-600 font-semibold text-center">
                                    {{ getDuration() }}
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-row gap-3 flex-wrap">
                            <!-- Кнопки фильтров (без изменений) -->
                            <button 
                                @click="toggleFilter('rozetka')"
                                :class="{'border-cw-rose bg-rose-50 text-rose-600': filters.rozetka, 'border-transparent': !filters.rozetka}"
                                class="flex flex-row gap-3 cw-input selector items-center border font-semibold !py-2 !px-6 text-xs duration-200">
                                <img src="/assets/icons/noto_electric-plug.svg">
                                Розетка
                            </button>
                            <button 
                                @click="toggleFilter('convenient_for_business_meetings')"
                                :class="{'border-cw-rose bg-rose-50 text-rose-600': filters.convenient_for_business_meetings, 'border-transparent': !filters.convenient_for_business_meetings}"
                                class="flex flex-row gap-3 cw-input selector items-center border font-semibold !py-2 !px-6 text-xs duration-200">
                                <img src="/assets/icons/noto_handshake.svg">
                                Удобно для деловых встреч
                            </button>
                            <button 
                                @click="toggleFilter('has_wifi')"
                                :class="{'border-cw-rose bg-rose-50 text-rose-600': filters.has_wifi, 'border-transparent': !filters.has_wifi}"
                                class="flex flex-row gap-3 cw-input selector items-center border font-semibold !py-2 !px-6 text-xs duration-200">
                                <img src="/assets/icons/noto_wireless.svg">
                                Wi-Fi
                            </button>
                            <button 
                                @click="toggleFilter('has_printer')"
                                :class="{'border-cw-rose bg-rose-50 text-rose-600': filters.has_printer, 'border-transparent': !filters.has_printer}"
                                class="flex flex-row gap-3 cw-input selector items-center border font-semibold !py-2 !px-6 text-xs duration-200">
                                <img src="/assets/icons/noto_printer.svg">
                                Принтер
                            </button>
                            <button 
                                @click="toggleFilter('coffee_included')"
                                :class="{'border-cw-rose bg-rose-50 text-rose-600': filters.coffee_included, 'border-transparent': !filters.coffee_included}"
                                class="flex flex-row gap-3 cw-input selector items-center border font-semibold !py-2 !px-6 text-xs duration-200">
                                <img src="/assets/icons/noto_hot-beverage.svg">
                                Включён кофе
                            </button>
                            <button 
                                @click="toggleFilter('has_children_room')"
                                :class="{'border-cw-rose bg-rose-50 text-rose-600': filters.has_children_room, 'border-transparent': !filters.has_children_room}"
                                class="flex flex-row gap-3 cw-input selector items-center border font-semibold !py-2 !px-6 text-xs duration-200">
                                <img src="/assets/icons/noto_rocket.svg">
                                Детская комната
                            </button>
                        </div>
                    </div>

                    <button @click="query" class="cw-button text-white flex flex-row gap-3 items-center justify-center">
                        <div class="pi pi-search"></div>
                        Искать
                    </button>
                </div>
                <div class="rounded-4xl overflow-hidden bg-gray-500 h-full min-h-[28rem] col-span-2 w-full relative">
                    <div 
                        ref="miniMap" 
                        class="w-full h-full absolute z-0 top-0 left-0"
                        :key="'mini-map-' + (selectedCity?.id || 'default')"
                    ></div>
                    
                    <div v-if="!maps.mini.initialized" class="w-full h-full flex items-center justify-center text-white bg-gray-400">
                        <div class="text-center">
                            <i class="pi pi-map text-4xl mb-2"></i>
                            <p class="text-sm">Карта загружается...</p>
                        </div>
                    </div>
                    
                    <div class="w-full absolute left-0 bottom-8 z-10 flex justify-center">
                        <button 
                            @click="toggleFullscreenMap"
                            class="cw-button w-11/12"
                        >
                            {{ showFullscreenMap ? 'Закрыть карту' : 'Смотреть на карте' }}
                        </button>
                    </div>
                </div>
            </div>
            <div class="w-11/12 mx-auto grid grid-cols-5 gap-4">
                <CoworkingCard :coworking="coworking" v-for="coworking in coworkings"/>
            </div>
            
            <!-- Остальная часть шаблона без изменений -->
            <div class="grid grid-cols-12 w-11/12 mx-auto gap-6">
                <!-- Первый блок (5/12) -->
                <div class="col-span-5 flex flex-col gap-6 w-full">
                    <div class="relative rounded-3xl overflow-hidden h-[30rem]">
                        <img class="rounded-3xl object-cover w-full h-full" src="/img1.png" alt="photo">
                        <div class="absolute top-0 left-0 w-full h-full inset-0 bg-gradient-to-br from-white to-neutral-500 opacity-60 rounded-3xl"></div>
                        <h2 class="p-6 text-3xl text-neutral-700 leading-8 font-bold max-w-14 absolute top-0 left-0 w-full h-full">
                            Собрали самые комфортные места Москвы</h2>
                    </div>
                    <div class="relative rounded-3xl overflow-hidden flex-1">
                        <img class="rounded-3xl object-cover w-full h-full" src="/man_printer.png" alt="photo2">
                        <div class="absolute top-0 left-0 w-full h-full inset-0 bg-gradient-to-br from-white to-neutral-400 opacity-60 rounded-3xl"></div>
                        <h2 class="p-6 text-3xl leading-8 text-neutral-700 font-bold max-w-32 absolute top-0 left-0 w-full h-full">
                            Некоторые места оснащены дополнительным оборудованием. Например, принтерами</h2>
                    </div>
                </div>
                
                <!-- Второй блок (7/12) -->
                <div class="col-span-7 flex flex-col gap-6 text-cw-rose font-bold h-full">
                    <div class="flex flex-row flex-wrap gap-x-5 gap-y-3">
                        <div class="flex flex-row flex-wrap gap-x-5 gap-y-2">
                            <div class="border-cw-rose border rounded-[16px] px-[19px] py-[12px] font-semibold text-[29px] text-center w-fit">
                                Рестораны
                            </div>
                            <div class="border-cw-rose border rounded-[16px] px-[19px] py-[12px] font-semibold text-[29px] text-center w-fit">
                                Кофейни
                            </div>
                        </div>
                        <div class="flex flex-row flex-wrap gap-x-5 gap-y-2">
                            <div class="border-cw-rose border rounded-[16px] px-[19px] py-[12px] font-semibold text-[29px] text-center w-fit">
                                Коворкинги
                            </div>
                            <div class="border-cw-rose border rounded-[16px] px-[19px] py-[12px] font-semibold text-[29px] text-center w-fit">
                                Арт-пространства
                            </div>
                        </div>
                    </div>

                    <div class="relative rounded-3xl overflow-hidden flex-1">
                        <img class="rounded-3xl object-cover w-full h-full" src="/random_people.jpg" alt="photo3">
                        <div class="absolute top-0 left-0 w-full h-full inset-0 bg-gradient-to-br from-white to-red-700 opacity-50 rounded-3xl"></div>
                        <h2 class="p-6 text-3xl text-neutral-700 leading-8 font-bold absolute top-0 left-0 w-full h-full">
                            Для аренды доступны места не только в коворкингах, но и в некоторых кафе и ресторанах, которые присоединились к программе</h2>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-5 w-11/12 mx-auto gap-4">
                <div class="col-span-2 w-full rounded-3xl bg-white p-8 -mr-6">
                    <h2 class="text-xl text-neutral-700 font-bold mb-4">Как это работает?</h2>
                    <h3 class="text-neutral-600 font-medium text-base">
                        Всё просто - бронируете место,
                        вносите оплату за нужное количество
                        времени и комфортное место
                        работы - ваше.
                    </h3>
                </div>
                <div class="col-span-3 w-full rounded-3xl bg-white p-8">
                    <h2 class="text-xl text-neutral-700 font-bold mb-4"> Чем рабочее место "Где поработать" в
                        ресторане отличается от обычного столика?</h2>
                    <h3 class="text-neutral-600 font-medium text-base">
                        В нашем сервисе не обязательно делать заказ блюд и
                        напитков, Вы оплачиваете только время
                    </h3>
                </div>
            </div>
            <Footer/>
        </div>
    </div>
    
    <!-- Модальное окно с полноэкранной картой -->
    <div 
        v-if="showFullscreenMap"
        class="fixed inset-0 bg-white z-50 flex flex-col"
    >
        <div class="p-4 bg-white shadow-sm flex justify-between items-center border-b">
            <h3 class="text-lg font-semibold">Карта рабочих мест</h3>
            <button 
                @click="toggleFullscreenMap"
                class="text-rose-500 hover:text-rose-700 p-2 rounded-full hover:bg-rose-50"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div class="flex-1 relative">
            <div 
                ref="fullscreenMap" 
                class="w-full h-full"
            ></div>
        </div>
    </div>
</template>

<style scoped>
    .selector {
        @apply font-semibold !py-2 !px-6 text-xs cursor-pointer;
    }

    .selector img {
        @apply h-4;
    }
    .hidden {
        display: none;
    }
</style>

<style>
.coworking-marker {
    position: relative;
}

.marker-tooltip {
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    border: 1px solid #e5e7eb;
    z-index: 1000;
}

.marker-tooltip::before {
    content: '';
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    border: 8px solid transparent;
    border-top-color: white;
}
</style>