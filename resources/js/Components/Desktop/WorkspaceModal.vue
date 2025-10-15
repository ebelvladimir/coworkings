<script>
import Modal from "@/Components/Modal.vue";
import Galleria from "primevue/galleria";
import ScrollPanel from "primevue/scrollpanel";

export default {
    name: "WorkspaceModal",
    components: {Modal, Galleria, ScrollPanel},
    emits: ['close'],
    props: {
        workspaceId: {
            required: true,
            type: Number
        },
        show: {
            required: true,
            type: Boolean,
            default: false
        }
    },
    watch: {
        show(newVal) {
            if (newVal != null) this.getWorkspace();
        }
    },
    data() {
        return {
            workspace: {},
            tariffsOpen: false,
            detailsOpen: true,
            responsiveOptions: [
                {
                    breakpoint: '991px',
                    numVisible: 4
                },
                {
                    breakpoint: '767px',
                    numVisible: 3
                },
                {
                    breakpoint: '575px',
                    numVisible: 1
                }
            ]
        }
    },
    methods: {
        getWorkspace() {
            axios.get(route('workspaces.get', {workspace: this.workspaceId}))
                .then((data) => {
                    this.workspace = data.data;
                })
        }
    }
}
</script>

<template>
    <Modal closeable :show="show" @close="this.$emit('close')" max-width="3xl">
        <div class="flex flex-col">
            <div class="w-full h-[45vh] bg-gray-50 overflow-hidden">
                <Galleria :value="workspace.files" :responsiveOptions="responsiveOptions" :circular="true"
                          containerStyle="height: 100%;"
                          :showItemNavigators="true" :showThumbnails="false">
                    <template #item="slotProps">
                        <img :src="slotProps.item.url" :alt="slotProps.item.alt"
                             style="width: 100%; object-fit: cover; height: 100%; display: block;"/>
                    </template>
                </Galleria>
            </div>
            <div class="p-6 flex flex-col gap-3 min-h-[35vh]">
                <div v-if="workspace.description" class="text-sm text-gray-600 shrink-0">{{ workspace.description }}
                </div>
                <div v-if="!workspace.description || workspace.description.length === 0"
                     class="text-sm text-gray-600 shrink-0">Скоро тут появится описание
                </div>
                <div class="flex flex-row gap-2 shrink-0">
                    <button @click="detailsOpen = true; tariffsOpen = false" class="border-b-2 px-3 py-2"
                            :class="detailsOpen ? 'border-b-cw-rose text-cw-rose' : 'border-b-gray-300 text-gray-300'">
                        Характеристики
                    </button>
                    <button @click="tariffsOpen = true; detailsOpen = false" class="border-b-2 px-3 py-2"
                            :class="tariffsOpen ? 'border-b-cw-rose text-cw-rose' : 'border-b-gray-300 text-gray-300'">
                        Тарифы
                    </button>
                </div>
                <div v-if="tariffsOpen && (!workspace.tariffs || workspace.tariffs.length === 0)">
                    Тут появятся тарифы, когда они будут указаны
                </div>
                <ScrollPanel style="height: 22vh;"
                             v-if="tariffsOpen && workspace.tariffs && workspace.tariffs.length > 0">
                    <div class="flex flex-col gap-4">
                        <div v-for="tariff in workspace.tariffs" :key="tariff.id"
                             class="p-4 border rounded-lg">
                            <div class="font-semibold">{{ tariff.name }}</div>
                            <div class="text-gray-600">{{ tariff.price }} ₽</div>
                            <div class="text-sm text-gray-500">{{ tariff.description }}</div>
                            <div class="text-sm">
                                {{ tariff.minutes_count }} минут
                                <span v-if="tariff.min_minutes || tariff.max_minutes">
                    ({{ tariff.min_minutes }} - {{ tariff.max_minutes }} мин.)
                </span>
                            </div>
                        </div>
                    </div>
                </ScrollPanel>
                <div v-if="detailsOpen && (!workspace.properties || workspace.properties.length === 0)">
                    Тут появятся характеристики, когда о них будет известна информация
                </div>
                <ScrollPanel style="height: 28vh;" v-if="detailsOpen">
                    <div class="grid grid-cols-2 gap-6 mr-2">
                        <div class="w-full flex flex-col gap-3">
                            <template v-for="n in 10">
                                <div class="flex flex-row gap-2 items-center text-sm font-semibold"
                                     v-for="property in workspace.properties">
                                    <div class="max-w-[1/2]">{{ property.property.name }}</div>
                                    <div class="flex-grow border-b-2 mt-[2px] border-dotted border-gray-400"></div>
                                    <div class="">{{ property.value }}</div>
                                </div>
                            </template>
                        </div>
                        <div class="w-full flex flex-col gap-3">
                            <template v-for="n in 10">
                                <div class="flex flex-row gap-2 items-center text-sm font-semibold"
                                     v-for="property in workspace.properties">
                                    <div class="">{{ property.property.name }}</div>
                                    <div class="flex-grow border-b-2 mt-[2px] border-dotted border-gray-400"></div>
                                    <div class="">{{ property.value }}</div>
                                </div>
                            </template>
                        </div>
                    </div>
                </ScrollPanel>
            </div>
            <button class="cw-button !rounded-none mb-1" @click="this.$emit('close')">Закрыть</button>
        </div>
    </Modal>
</template>

<style scoped>

</style>
