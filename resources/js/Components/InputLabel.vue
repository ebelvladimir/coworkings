<script setup>
defineProps({
    value: {
        type: String,
    },
});
</script>

<template>
    <label class="ml-4  block text-xs font-semibold text-neutral-500">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>
