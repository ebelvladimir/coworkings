<template>
    <div>
        <button class="w-max flex flex-row gap-2 font-semibold text-rose-500 hover:text-rose-700 duration-300 items-center text-lg" @click="toggle">{{ modelValue ? (modelValue.in_prepositional ? modelValue.in_prepositional : modelValue.name) : label }} <svg class="h-2 stroke-current" viewBox="0 0 26 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1 1L13.0182 11.6829L25.0364 1" stroke-width="2.67071"/>
        </svg>
        </button>
        <input type="hidden" class="cw-popover">
        <Popover ref="op" unstyled :pt="{root:'cw-popover', content: {
            class:['cw-popover-content']
        }}">
            <div class="flex flex-col gap-2">
                <div>
                    <ul class="list-none p-0 m-0 flex flex-col">
                        <li v-for="option in options" :key="option.name"
                            class="flex items-center gap-2 px-2 py-1.5 hover:bg-emphasis cursor-pointer rounded-border"
                            @click="selectOption(option)">
                            <div>
                                <span class="font-medium text-sm">{{ option.name }}</span>
                                <div class="text-xs text-surface-500 dark:text-surface-400" v-if="option.description">{{ option.description }}</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </Popover>
    </div>

</template>

<script>
import Button from "primevue/button";
import Popover from "primevue/popover";

export default {
    name: 'CWCitySelect',
    components: { Button, Popover },
    props: {
        options: {
            required: true,
            type: Array,
        },
        modelValue: {
            type: Object,
            default: {},
        },
        label: {
            type: String,
            default: 'Выберите',
        },
    },
    methods: {
        toggle(event) {
            this.$refs.op.toggle(event);
        },
        selectOption(option) {
            this.$emit('update:modelValue', option); // Эмитируем новое значение
            this.$emit('change');
            this.$refs.op.hide();
        },
    },
};
</script>

<style>
     .cw-popover {
        @apply mt-[10px] bg-surface-0 border dark:bg-surface-900 text-surface-700 dark:text-surface-0
        rounded-lg shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-2px_rgba(0,0,0,0.1)]
        before:bottom-full before:left-5 before:h-0 before:w-0 before:absolute before:pointer-events-none
        before:border-[10px] before:-ml-[10px] before:border-transparent before:border-b-surface-200 dark:before:border-b-surface-700
        after:bottom-full after:left-5 after:h-0 after:w-0 after:absolute after:pointer-events-none
        after:border-[8px] after:-ml-[8px] after:border-transparent after:border-b-surface-0 dark:after:border-b-surface-900
    }

    .cw-popover-content {
        @apply p-2
    }
</style>
