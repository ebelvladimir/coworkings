<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Head } from '@inertiajs/vue3'

export default {
    name: "Card",
    components: {AdminLayout},
}
</script>

<template>
        <div class="relative h-[27rem] w-[20rem] rounded-2xl overflow-hidden shadow-lg">
            <img src="/random-coworking.jpg" alt="Coworking" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black opacity-50 rounded-2xl"></div>
            <!-- Верхний контент -->
            <div class="relative z-10 p-4 text-base font-semibold text-white">
                <div class="flex items-center">
                    <i class="pi pi-map-marker mr-2"></i>
                    <span>3-я Тверская-Ямская, 11</span>
                </div>
                <div class="flex gap-2 mt-2 w-full">
                    <div class="border-white border rounded-lg p-1 text-center w-24">
                        Розетка
                    </div>
                    <div class="border-white border rounded-lg p-1 text-center w-40 whitespace-nowrap">
                        Детская комната
                    </div>
                </div>
            </div>
            <!-- Нижний контент -->
            <div class="absolute bottom-4 left-4 gap-1 right-4 z-10 flex justify-between items-center text-base font-semibold">
                <div class="text-black bg-white border-white border rounded-lg p-2 text-center w-28 whitespace-nowrap">
                    240 ₽/ч
                </div>
                <button class="bg-rose-600 hover:bg-rose-800 text-white rounded-lg p-2 text-center w-40 whitespace-nowrap">
                    Забронировать
                </button>
            </div>
        </div>
</template>


<style scoped>

</style>
