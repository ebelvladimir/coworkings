<template>
    <div class="flex flex-col gap-2">
        <span class="text-xs ml-0.5 text-neutral-500 font-medium" v-if="label">{{ label }}</span>
        <input ref="inp" :pattern="pattern ?? '.*'" :value="modelValue" :type="type" :step="step"
               @input="updateValue($event.target.value)"
               :class="{'border border-rose-500': error, 'border-transparent focus:border-transparent': !error, 'uppercase':uppercase}"
               :placeholder="placeholder" class="cw-input" @change="$emit('change', $event)"
               @focusin="$emit('focusin', $event)"
        >
        <div class="flex flex-row gap-3 flex-wrap" v-for="prompt in prompts">
            <CWPromptCoworking :prompt="prompt"/>
        </div>
        <span class="text-xs ml-0.5 text-rose-500" v-if="error">{{ error }}</span>
    </div>
</template>
<script>
import CWPromptCoworking from "@/Components/Desktop/CWPromptCoworking.vue";

export default {
    name: 'CWInput',
    components: {CWPromptCoworking},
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
        pattern: {
            type: String,
            default: null
        },
        modelValue: {
            type: String,
            default: ''
        },
        prompts: {
            type: Array,
            default: []
        },
        uppercase: {
            type: Boolean,
            default: false
        },
        disabled: {
            type: Boolean,
            default: false
        },
        type: {
            type: String,
            default: 'text'
        },
        step: {
            type: String,
            default: '1'
        }
    },
    emits: ['change', 'focusin', 'input', 'update:modelValue'],
    mounted() {
        if (this.disabled) this.$refs.inp.setAttribute('disabled', 'disabled');
    },
    methods: {
        updateValue(newValue) {
            this.$emit('input', newValue);
            this.$emit('update:modelValue', newValue);
        }
    }
}
</script>

<style>

</style>

