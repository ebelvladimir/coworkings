<script>
import CWInput from "@/Components/Desktop/CWInput.vue";
import CWDatePicker from "@/Components/Desktop/CWDatePicker.vue";
import CWTimePicker from "@/Components/Desktop/CWTimePicker.vue";
import CWCitySelect from "@/Components/Desktop/CWCitySelect.vue";
import CWModalSelect from "@/Components/Desktop/CWModalSelect.vue";
import Header from "@/Components/Mobile/Header.vue";
import Footer from "@/Components/Mobile/Footer.vue";

export default {
    components: {
        Footer,
        Header,
        CWCitySelect,
        CWDatePicker,
        CWInput,
        CWTimePicker,
        CWModalSelect
    },
    props: {
        cities: Array,
        metro: Array,
    },
    mounted() {
        this.selectedCity = this.cities[0];
    },
    data() {
        return {
            date: '',
            time: '',
            selectedStation: {},
            selectedCity: {},
        }
    },
    methods: {
        scrollToWorkPlace() {
            this.$refs.workPlaceSection.scrollIntoView({
                behavior: 'smooth'
            });
        }
    }
}
</script>

<template>
    <div class="bg-neutral-100 py-12 min-h-screen flex flex-col gap-12">
        <Header/>
        <div class="w-11/12 rounded-4xl bg-white p-16 h-[70vh] mx-auto relative overflow-hidden">
            <div class="flex flex-col gap-3 justify-between h-full">

                <h1 class="text-8xl font-semibold ml-auto w-2/3 text-right text-neutral-600">Сервис аренды рабочих мест</h1>
                <button 
                    @click="scrollToWorkPlace"
                    class="w-max flex flex-row gap-2 font-semibold text-rose-500 hover:text-rose-700 duration-300 items-center text-lg ml-auto"
                    >
                    Подобрать рабочее место 
                    <svg class="h-2 stroke-current" viewBox="0 0 26 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 1L13.0182 11.6829L25.0364 1" stroke-width="2.67071"/>
                    </svg>
                </button>
            </div>
            <img src="/map.png" class="absolute -left-5 bottom-0 h-full w-auto z-0">
        </div>
        <div ref="workPlaceSection" id="find_work_place" class="w-11/12 rounded-4xl bg-white p-12 mx-auto grid grid-cols-7 gap-20">
            <div class="flex flex-col gap-5 col-span-5">
                <div class="flex flex-row items-center gap-2">
                    <h2 class="text-lg font-semibold text-neutral-800">Подобрать рабочее место в </h2>
                    <CWCitySelect v-model="selectedCity" :options="cities"/>
                </div>
                <CWInput :prompts="['Подсказка']" placeholder="Искать по названию"/>
                <div class="flex flex-row gap-3">
                    <CWModalSelect v-model="selectedStation" label="Станция метро" :options="metro[selectedCity.id]"></CWModalSelect>

                    <div class="flex flex-col gap-2">
                        <label class="text-xs ml-0.5 text-neutral-500 font-medium">Дата</label>
                        <CWDatePicker v-model="date" @update:modelValue="console.log($event)" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-xs ml-0.5 text-neutral-500 font-medium">Время</label>
                        <CWTimePicker  v-model="time" />
                    </div>
                </div>
                <div class="flex flex-row gap-3 flex-wrap">
                    <div class="cw-input selector">Розетка</div>
                    <div class="cw-input selector">Удобно для деловых встреч</div>
                    <div class="cw-input selector">Wi-Fi</div>
                    <div class="cw-input selector">Принтер</div>
                    <div class="cw-input selector">Включён кофе</div>
                    <div class="cw-input selector">Детская комната</div>
                </div>
            </div>
            <div class="rounded-2xl bg-gray-500 h-full min-h-[28rem] col-span-2 w-full"></div>
        </div>
        <Footer/>
    </div>
</template>

<style scoped>
.selector {
    @apply border-transparent font-semibold !py-2 !px-6 text-xs;
}
</style>
