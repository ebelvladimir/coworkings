<script>
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import CWMenu from "@/Components/Desktop/CWMenu.vue";
import Footer from "@/Components/Desktop/Footer.vue";
import mapConfig from '@/Scripts/customization.json'
import BlockAdditionalServices from "@/Components/Desktop/BlockAdditionalServices.vue";
import BlockTariffs from "@/Components/Desktop/BlockTariffs.vue";
import BlockAdditionalServicesMobile from "@/Components/Mobile/BlockAdditionalServices.vue";
import BlockTariffsMobile from "@/Components/Mobile/BlockTariffs.vue";
import WorkspaceModal from "@/Components/Desktop/WorkspaceModal.vue";
import BookingModal from "@/Pages/Site/Desktop/BookingModal.vue";
import CWModalShowServices from "@/Components/Desktop/CWModalShowServices.vue";
import CWModalAddService from "@/Components/Desktop/CWModalAddService.vue";

export default {
    name: "Coworking",
    components: {
        CWModalAddService,
        CWModalShowServices,
        BookingModal,
        WorkspaceModal,
        BlockTariffsMobile,
        BlockAdditionalServicesMobile, BlockTariffs, BlockAdditionalServices, Footer, CWMenu, ApplicationLogo
    },
    props: {
        coworking: Object,
        workspacesCount: Number,
    },
    mounted() {
        this.initMap();
        this.nextWorkspaces = route('workspaces.index', {coworking: this.coworking.id});
        this.getWorkspaces();
        this.getTariffs(); // Загружаем тарифы при монтировании
    },
    data() {
        return {
            workspaces: [],
            nextWorkspaces: '',
            openedWorkspace: null,
            showBookingModal: false,
            tariffs: [], // Добавляем массив для тарифов
            selectedWorkspaceForBooking: null // Добавляем для хранения выбранного workspace для бронирования
        }
    },
    methods: {
        getWorkspaces() {
            axios.get(this.nextWorkspaces)
                .then((data) => {
                    this.nextWorkspaces = data.data.next_page_url;
                    this.workspaces = Array.prototype.concat(this.workspaces, data.data.data);
                })
        },
        // Метод для получения тарифов
        async getTariffs() {
            try {
                const response = await axios.get(route('coworking.allTariffs', {
                    partner: this.coworking.partner_id,
                    coworking: this.coworking.id
                }));
                this.tariffs = response.data;
            } catch (error) {
                console.error('Ошибка при загрузке тарифов:', error);
                // Можно установить тарифы по умолчанию или показать сообщение об ошибке
            }
        },
        // Метод для открытия модального окна бронирования с выбранным workspace
        openBookingModal(workspace) {
            this.selectedWorkspaceForBooking = workspace;
            this.showBookingModal = true;
        },
        async initMap() {
            const customConfig = mapConfig;
            // Промис `ymaps3.ready` будет зарезолвлен, когда загрузятся все компоненты основного модуля API
            await ymaps3.ready;

            const {YMap, YMapDefaultSchemeLayer, YMapFeatureDataSource, YMapLayer, YMapMarker} = ymaps3;

            // Иницилиазируем карту
            const map = new YMap(
                // Передаём ссылку на HTMLElement контейнера
                this.$refs.map,

                // Передаём параметры инициализации карты
                {
                    location: {
                        // Координаты центра карты
                        center: [JSON.parse(this.coworking.coordinates)[0] + 0.005, JSON.parse(this.coworking.coordinates)[1]],

                        // Уровень масштабирования
                        zoom: 16
                    }
                }
            );

            // Добавляем слой для отображения схематической карты
            map.addChild(new YMapDefaultSchemeLayer({
                customization: customConfig
            }));


            // Создание и добавление источника данных для маркеров
            const markerSource = new YMapFeatureDataSource({
                id: 'markerSource'
            });
            map.addChild(markerSource);

            // Создание нового слоя для маркеров
            map.addChild(
                new YMapLayer({
                    source: 'markerSource',
                    type: 'markers',
                    zIndex: 2020
                })
            );

            const markerElement = this.$refs.marker;

            const marker = new YMapMarker(
                {
                    source: 'markerSource',
                    coordinates: JSON.parse(this.coworking.coordinates),
                    draggable: true,
                    mapFollowsOnDrag: true
                },
                markerElement
            );

            map.addChild(marker);
        }
    }
}
</script>

<template>
    <div class="bg-gray-100 py-6 min-h-screen flex flex-col gap-12">
        <div class="w-11/12 mx-auto rounded-4xl overflow-hidden h-[60vh] bg-gray-100 relative">
            <div class="absolute h-full w-full top-0 left-0 flex flex-row items-center justify-between p-10 gap-3 z-10">
                <div class="flex flex-col p-7 bg-white h-full w-1/4 rounded-4xl overflow-hidden gap-4 justify-between">
                    <div class="w-min">
                        <ApplicationLogo></ApplicationLogo>
                    </div>
                    <div class="flex flex-col gap-10 justify-between">
                        <h1 class="text-4xl font-medium">{{ coworking.name }}</h1>
                        <div class="flex flex-col gap-1">
                            <div class="flex text-sm flex-row items-center gap-1.5 font-semibold">
                                <svg class="w-3 h-auto mx-2" viewBox="0 0 16 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_260_1102)">
                                        <path
                                            d="M7.95389 13.9465C10.1514 13.9465 11.9385 12.1594 11.9385 9.96182C11.9385 7.76429 10.1514 5.97717 7.95389 5.97717C5.75635 5.97717 3.96924 7.76429 3.96924 9.96182C3.96924 12.1594 5.75635 13.9465 7.95389 13.9465ZM7.95389 7.9695C9.05266 7.9695 9.94622 8.86306 9.94622 9.96182C9.94622 11.0606 9.05266 11.9542 7.95389 11.9542C6.85512 11.9542 5.96156 11.0606 5.96156 9.96182C5.96156 8.86306 6.85512 7.9695 7.95389 7.9695Z"
                                            fill="black"/>
                                        <path
                                            d="M7.3755 21.7308C7.54422 21.8509 7.74617 21.9154 7.95328 21.9154C8.16038 21.9154 8.36234 21.8509 8.53105 21.7308C8.83389 21.5166 15.9515 16.3774 15.9226 9.9621C15.9226 5.56803 12.3474 1.9928 7.95328 1.9928C3.5592 1.9928 -0.0160256 5.56803 -0.0160256 9.95712C-0.0449143 16.3774 7.07267 21.5166 7.3755 21.7308ZM7.95328 3.98512C11.2496 3.98512 13.9303 6.6658 13.9303 9.96708C13.9512 14.3881 9.55909 18.3578 7.95328 19.6597C6.34846 18.3568 1.95538 14.3861 1.9763 9.9621C1.9763 6.6658 4.65698 3.98512 7.95328 3.98512Z"
                                            fill="black"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_260_1102">
                                            <rect width="16" height="24" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                                {{ coworking.address }}
                            </div>
                            <div class="flex text-sm flex-row items-center gap-1.5 font-semibold">
                                <div class="w-7 flex items-center justify-center">
                                    <div class="w-3 h-3 rounded-full"
                                         :style="'background:#' + coworking.metro_station.color_hex"></div>
                                </div>
                                {{ coworking.metro_station.name }}
                            </div>
                        </div>
                        <div class="flex flex-col gap-4">
                            <button
                                class="w-full px-2 py-1.5 bg-transparent hover:bg-gray-100 rounded-lg duration-300 flex flex-row gap-2 justify-between items-center">
                                <div class="flex flex-row gap-2 items-center">
                                    <div class="text-sm pi pi-bolt text-cw-rose"></div>
                                    <!-- <div class="text-xs font-medium text-gray-600">- 15% на первое посещение</div> -->
                                </div>
                                <div class="text-sm pi pi-angle-right text-cw-rose"></div>
                            </button>
                            <button @click="showBookingModal = true"
                                    class="text-white rounded-full w-full bg-neutral-700 hover:bg-neutral-800 duration-300 py-3 text-sm font-light">
                                Забронировать
                            </button>
                        </div>
                    </div>
                </div>
                <CWMenu classes="right-0 top-0 absolute rounded-bl-3xl"></CWMenu>
            </div>
            <img v-if="coworking.cover" :src="coworking.cover.url"
                 class="absolute object-cover z-0 h-full w-full top-0 left-0">
        </div>
        <div class="w-11/12 mx-auto rounded-4xl bg-white px-12 py-20 flex flex-row gap-3">
            <div class="w-1/2">
                <h2 class="text-4xl font-medium">Характеристики</h2>
            </div>
            <div class="w-1/2 flex flex-col gap-2">
                <div class="flex flex-row gap-2 items-center text-sm font-semibold"
                     v-for="property in coworking.properties">
                    <div class="">{{ property.property.name }}</div>
                    <div class="flex-grow border-b-2 mt-[2px] border-dotted border-gray-400"></div>
                    <div class="">{{ property.value }}</div>
                </div>
            </div>
        </div>
        <div class="w-11/12 mx-auto grid grid-cols-3 gap-6 relative">
            <div class="w-full flex flex-row items-center gap-4 justify-between col-span-3 mb-6 px-12">
                <h2 class="text-4xl font-medium">Рабочие места</h2>
                <span class="text-lg">Всего мест: {{ workspacesCount }}</span>
            </div>
            <div class="w-full aspect-[6/4] relative rounded-4xl overflow-hidden"
                 v-for="workspace in workspaces">
                <!-- {{ workspace }} -->
                <div class="absolute top-0 left-0 w-full h-full z-10 p-6 flex flex-col justify-between">
                    <div class="flex flex-col gap-1">
                        <div class="flex flex-row flex-wrap gap-2 items-center">
                            <div v-for="label in workspace.labels"
                                 class="flex flex-row gap-2 px-3 py-1 bg-cw-rose text-white text-xs items-center rounded-lg font-medium">
                                <div v-if="label.icon" class="h-4" v-html="label.icon"></div>
                                <span class="">{{ label.label }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-row gap-2 items-center">
                        <button 
                            @click="openBookingModal(workspace)"
                            class="cw-button !rounded-full grow !text-xs"
                        >
                            Забронировать
                        </button>
                        <button @click="openedWorkspace = workspace.id"
                                class="rounded-full w-max shrink-0 bg-white text-black font-semibold px-4 py-3 text-xs hover:bg-rose-100 duration-200">
                            Подробнее
                        </button>
                    </div>
                </div>
                <img v-if="workspace.cover[0] && workspace.cover[0].url" :src="workspace.cover[0].url"
                     class="absolute top-0 left-0 w-full h-full z-0 object-cover">
            </div>
            <div v-if="nextWorkspaces"
                 class="absolute fade-white-gradient h-1/3 w-full bottom-0 flex items-center justify-center z-30">
                <button @click="getWorkspaces"
                        class="w-max text-cw-rose font-medium mt-8 hover:text-rose-700 duration-300">Показать ещё
                </button>
            </div>
        </div>
        <div class="w-11/12 mx-auto flex gap-8 ">
            <BlockAdditionalServices :coworking="coworking"/>
            <BlockTariffs :coworking="coworking"/>
        </div>
        <!--        <div class="w-11/12 mx-auto flex flex-col gap-8 ">-->
        <!--            <BlockAdditionalServicesMobile :coworking="coworking"/>-->
        <!--            <BlockTariffsMobile :coworking="coworking"/>-->
        <!--        </div>-->

        <div class="w-11/12 mx-auto h-[60vh] rounded-4xl overflow-hidden relative">
            <div class="h-full w-1/3 absolute top-0 right-0 p-10 z-10">
                <div class="w-full h-full bg-white rounded-4xl p-12 gap-6 flex flex-col">
                    <h2 class="text-4xl font-medium">Контакты</h2>
                    <a :href="'tel:'+coworking.phone" class="flex flex-row gap-3 items-center">
                        <div
                            class="px-3 py-1 flex items-center justify-between rounded-full text-white texl-lg bg-cw-rose aspect-square h-min">
                            <div class="pi pi-phone"></div>
                        </div>
                        <div class="flex flex-col font-semibold">
                            <div class="text-xl">{{ coworking.phone }}</div>
                            <div class="text-sm">позвонить в коворкинг</div>
                        </div>
                    </a>
                    <div class="flex text-sm flex-row items-center gap-1.5 font-semibold">
                        <svg class="w-3 h-auto mx-2" viewBox="0 0 16 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_260_1102)">
                                <path
                                    d="M7.95389 13.9465C10.1514 13.9465 11.9385 12.1594 11.9385 9.96182C11.9385 7.76429 10.1514 5.97717 7.95389 5.97717C5.75635 5.97717 3.96924 7.76429 3.96924 9.96182C3.96924 12.1594 5.75635 13.9465 7.95389 13.9465ZM7.95389 7.9695C9.05266 7.9695 9.94622 8.86306 9.94622 9.96182C9.94622 11.0606 9.05266 11.9542 7.95389 11.9542C6.85512 11.9542 5.96156 11.0606 5.96156 9.96182C5.96156 8.86306 6.85512 7.9695 7.95389 7.9695Z"
                                    fill="black"/>
                                <path
                                    d="M7.3755 21.7308C7.54422 21.8509 7.74617 21.9154 7.95328 21.9154C8.16038 21.9154 8.36234 21.8509 8.53105 21.7308C8.83389 21.5166 15.9515 16.3774 15.9226 9.9621C15.9226 5.56803 12.3474 1.9928 7.95328 1.9928C3.5592 1.9928 -0.0160256 5.56803 -0.0160256 9.95712C-0.0449143 16.3774 7.07267 21.5166 7.3755 21.7308ZM7.95328 3.98512C11.2496 3.98512 13.9303 6.6658 13.9303 9.96708C13.9512 14.3881 9.55909 18.3578 7.95328 19.6597C6.34846 18.3568 1.95538 14.3861 1.9763 9.9621C1.9763 6.6658 4.65698 3.98512 7.95328 3.98512Z"
                                    fill="black"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_260_1102">
                                    <rect width="16" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                        3-я Тверская-Ямская, 11
                    </div>
                    <div class="flex flex-col text-sm">
                        <h3 class="mb-2 font-medium">График работы</h3>
                        <div class="text-gray-500">{{ coworking.working_hours }}</div>
                    </div>
                </div>
            </div>
            <div ref="map" class="absolute w-full h-full top-0 left-0 z-0"></div>
        </div>
        <Footer></Footer>
    </div>
    <div ref="marker"
         class="px-2 py-1 rounded-t-full rounded-br-full bg-cw-rose text-xs text-white border-2 border-white">
        {{ coworking.name }}
    </div>
    <WorkspaceModal @close="openedWorkspace = null" :show="openedWorkspace" :workspace-id="openedWorkspace"></WorkspaceModal>
    <BookingModal 
        :show="showBookingModal" 
        :coworking-original="coworking" 
        :tariffs="tariffs" 
        :workspace-original="selectedWorkspaceForBooking"
        :closeable="true"
        @close="showBookingModal = false"
    />

</template>

<style scoped>
.fade-white-gradient {
    background: linear-gradient(
        to bottom,
        rgba(243, 244, 246, 0) 0%,
        rgba(243, 244, 246, 0.6) 20%,
        rgba(243, 244, 246, 0.9) 50%,
        rgba(243, 244, 246, 1) 80%
    );
}
</style>