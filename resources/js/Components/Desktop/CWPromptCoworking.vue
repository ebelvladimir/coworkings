<template>
    <a :href="route('coworking.show',{coworking: prompt.id})"
        class="rounded-md ml-1 font-medium text-neutral-500 text-xs bg-neutral-100 px-2 py-1 hover:bg-neutral-200 duration-200  transition-opacity ease-in-out fade-in">
        {{ prompt.name }}
    </a>
</template>

<script>

export default {
    name: 'CWPromptCoworking',
    methods: {
    },
    props: {
        prompt: {
            type: Object,
        }
    }
}
</script>

<style  scoped>

</style>
