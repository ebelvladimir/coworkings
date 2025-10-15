<template>
    <div class="flex flex-col gap-2">
        <span class="text-xs ml-0.5 text-neutral-500 font-medium" v-if="label">{{ label }}</span>
        <button
               @click="showModal = true"
               :class="{'border border-rose-500': error, 'border-transparent focus:border-transparent': !error}"
               class="cw-input min-w-[14rem] flex flex-row w-max font-semibold gap-2 items-center"
               @change="$emit('change', $event)"
               @focusin="$emit('focusin', $event)">
            <span v-if="modelValue !== {} && modelValue.color_hex" class="rounded-full h-2 w-2"
                  :style="'background:#' + modelValue.color_hex"></span>
            {{modelValue != {} && modelValue.name ? modelValue.name : 'Станция метро'}}
        </button>
        <span class="text-xs ml-0.5 text-rose-500" v-if="error">{{ error }}</span>
        <ListModal closeable :show="showModal">
            <div class="p-6 flex flex-col gap-3">
                <CWInput placeholder="Поиск станции" @input="onSearchInput"></CWInput>
                <ScrollPanel style="width: 100%; height: 200px">
                    <div class="flex flex-col gap-1 w-full">
                        <button
                            @click="updateValue(option)"
                            class="rounded-xl w-full flex flex-row items-center text-sm bg-neutral-100 hover:bg-neutral-200 duration-300 font-semibold px-5 py-4 gap-3"
                                v-for="(option, ind) in filteredOptions"
                                :key="ind">
                            <span v-if="option.color_hex" class="rounded-full h-2 w-2"
                                  :style="'background:#' + option.color_hex"></span>
                            {{ option.name }}
                        </button>
                    </div>
                </ScrollPanel>
            </div>
        </ListModal>
    </div>
</template>

<script>
import ListModal from "@/Components/ListModal.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import ScrollPanel from "primevue/scrollpanel";

export default {
    name: 'CWModalSelect',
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
            default: ''
        },
        error: {
            type: String,
            default: ''
        },
        modelValue: {
            type: Object,
            default: ''
        },
        options: {
            type: Array,
            default: () => []
        }
    },
    emits: ['change', 'focusin', 'input'],
    data() {
        return {
            searchTerm: '',
            showModal:false,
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
        }
    },
    methods: {
        updateValue(newValue) {
            this.showModal = false;
            this.$emit('update:modelValue', newValue);
        },
        onSearchInput(event) {
            this.searchTerm = event; // Обновляем searchTerm при вводе
        }
    }
}
</script>

<style>
/* Ваши стили */
</style>
