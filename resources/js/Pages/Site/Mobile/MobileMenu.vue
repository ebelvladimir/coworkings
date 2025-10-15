<script>
export default {
    name: "MobileMenu",
    emits: ['close'],
    props: {
        show: {
            type: Boolean,
            required: true
        }
    }
}
</script>

<template>
        <div class="bg-rose-600  w-full h-full rounded-3xl px-6 py-6">
            <div class="flex justify-between items-center mb-6">
                <a href="#">
                    <img src="/whitelogo.svg" alt="logo">
                </a>
                <button @click="$emit('close')">
                    <i class="pi pi-times text-white text-xl"></i>
                </button>
            </div>
            <div class="text-white ml-11 text-sm font-medium">
                <ul class="space-y-4">
                    <li>
                        <a href="#">Тарифы</a>
                    </li>
                    <li>
                        <a href="#">Правила сервиса</a>
                    </li>
                    <li>
                        <a href="#">Техническая поддержка</a>
                    </li>
                    <li>
                        <a href="#">Партнерам</a>
                    </li>
                </ul>
            </div>
            <div class="flex flex-row gap-3 mt-6 text-white">
                <a href="#">
                    <div class="relative">
                        <div class="bg-white opacity-40 rounded-full h-8 w-8"></div>
                        <i class="pi pi-phone absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-xs"></i>
                    </div>
                </a>
                <div>
                    <h2>8 800 000 00 01</h2>
                    <h3 class="text-xs -mt-2">техническая поддержка</h3>
                </div>
            </div>
        </div>
</template>

<style scoped>

</style>
