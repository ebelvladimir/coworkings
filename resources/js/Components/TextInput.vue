<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="bg-neutral-100  rounded-xl border-0 shadow-sm focus:border-indigo-500 focus:ring-rose-600"
        v-model="model"
        ref="input"
    />
</template>
