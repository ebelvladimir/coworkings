<script>
import Mobile from "@/Layouts/Mobile.vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import BlockTariffs from "@/Components/Mobile/BlockTariffs.vue";
import BlockAdditionalServices from "@/Components/Mobile/BlockAdditionalServices.vue";
export default {
    name: "Coworking",
    components:{BlockAdditionalServices, ApplicationLogo, Mobile, BlockTariffs},
    props: {
        coworking: Object,
        workspacesCount: Number,
    },
    mounted() {
        this.nextWorkspaces = route('workspaces.index', {coworking: this.coworking.id});
        this.getWorkspaces();
    },
    data() {
        return {
            workspaces: [],
            nextWorkspaces: '',
            openedWorkspace: null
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
    },
}
</script>

<template>
    <Mobile>
        <div class="w-11/12 mx-auto px-2">
            <div class="flex flex-col gap-6 justify-between items-start">
                <h1 class="text-4xl font-medium">{{ coworking.name }}</h1>
                <div class="flex flex-row gap-1">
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
                    <div class="flex text-sm flex-row items-center gap-1 font-semibold">
                        <div class="w-7 flex items-center justify-center">
                            <div class="w-3 h-3 rounded-full"
                                 :style="'background:#' + coworking.metro_station.color_hex"></div>
                        </div>
                        {{ coworking.metro_station.name }}
                    </div>
                </div>
                <div class="flex">
                    <button class=" px-4 text-black rounded-full font-semibold w-full bg-white hover:bg-neutral-800 duration-300 py-3 text-sm">
                        Забронировать место
                    </button>
                </div>
            </div>
        </div>
        <div class="flex flex-col gap-4 bg-white rounded-3xl p-6">
            <button
                class="w-full px-2 py-1.5 bg-gray-200 hover:bg-gray-100 rounded-lg duration-300 flex flex-row gap-2 justify-between items-center">
                <div class="flex flex-row gap-2 items-center">
                    <div class="text-sm pi pi-bolt text-cw-rose"></div>
                    <!-- <div class="text-xs font-medium text-gray-600">- 15% на первое посещение</div> -->
                </div>
                <div class="text-sm pi pi-angle-right text-cw-rose"></div>
            </button>
            <div class="mx-auto w-full h-48">
                <img class="rounded-xl w-full h-full object-cover" src="/img2.png" alt="coworking">
            </div>

            <div class="w-full">
                <h2 class="text-sm font-medium">Характеристики</h2>
                <div class="flex flex-col gap-3 font-semibold mt-4">
                    <div class="flex flex-row gap-2 items-center text-sm font-semibold"
                         v-for="property in coworking.properties">
                        <div class="">{{ property.property.name }}</div>
                        <div class="flex-grow border-b-2 mt-[2px] border-dotted border-gray-400"></div>
                        <div class="">{{ property.value }}</div>
                    </div>
                </div>
            </div>
            <BlockTariffs :partner="partner" :coworking="coworking"/>
            <BlockAdditionalServices :coworking="coworking"/>
            <div>
                <div class="flex flex-row items-center justify-between mb-4">
                    <h2 class="text-sm font-medium">Рабочие места</h2>
                    <button class="text-sm pi pi-sliders-h text-cw-rose"></button>
                </div>
                <div class="flex flex-col gap-3">
                    <div v-for="workspace in workspaces"
                         class="relative rounded-2xl overflow-hidden w-full h-48"> <!-- Уменьшил высоту до h-48 -->
                        <img src="/img2.png"
                             class="absolute inset-0 w-full h-full object-cover"
                             alt="workspace">
                        <div class="absolute top-0 right-0 w-1/2 h-full bg-black/30 backdrop-blur-md"></div>
                        <!-- Контент -->
                        <div class="absolute inset-0 flex flex-col justify-between p-4">
                            <div class="flex flex-col items-end gap-2">
                                <h3 class="text-white text-xl font-semibold">Место #{{ workspace.id }}</h3>
                                <div class="flex flex-col gap-1.5 items-end">
                                    <div class="flex flex-row flex-wrap gap-2 items-center">
                                        <div v-for="label in workspace.labels"
                                             class="flex flex-row gap-2 px-3 py-1 text-white text-xs items-center rounded-lg font-medium">
                                            <div v-if="label.icon" class="h-4" v-html="label.icon"></div>
                                            <span class="">{{ label.label }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-full">
                                <button class="w-full bg-white text-gray-600 rounded-full py-2 text-sm font-semibold">
                                    Забронировать
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Кнопка "Посмотреть еще" -->
                    <div v-if="nextWorkspaces" class="text-center">
                        <button @click="getWorkspaces"
                                class="text-cw-rose text-sm font-medium">
                            Посмотреть еще {{ workspacesCount - workspaces.length }} варианта
                        </button>
                    </div>
                </div>
            </div>
            <div class="flex flex-col text-sm">
                <h3 class="mb-4 font-medium">График работы</h3>
                <div class="text-gray-500">{{ coworking.working_hours }}</div>
            </div>
            <div>
                <h2 class="mb-4 font-medium">Контакты</h2>
                <a :href="'tel:'+coworking.phone" class="flex flex-row gap-3 items-center">
                    <div
                        class="px-3 py-1 flex items-center justify-between rounded-full text-white texl-lg bg-cw-rose aspect-square h-min">
                        <div class="pi pi-phone"></div>
                    </div>
                    <div class="flex flex-col font-semibold">
                        <div class="text-xl">{{ coworking.phone }}</div>
                        <div class="text-xs">позвонить в коворкинг</div>
                    </div>
                </a>
            </div>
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
            <!-- ToDo тут должна быть еще карта, когда она будет работать -->
        </div>
    </Mobile>
</template>

<style scoped>

</style>
