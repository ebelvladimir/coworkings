<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import PartnerCard from "@/Components/Desktop/PartnerCard.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Partners",
    components: {PartnerCard, AdminLayout, Link},
    props:{
        partners:Object,
        is_admin: false,
    }
}
</script>

<template>
    <AdminLayout>
        <template v-slot:title>
            Партнёры
        </template>
        <div class="w-full xl:w-3/4 flex flex-row gap-4">
            <input type="text" class="cw-input !bg-white !border-0 grow" placeholder="Поиск">
            <Link :href="route('lk.admin.partners.create')" class="cw-button shrink-0" v-if="is_admin">Создать партнёра</Link>
        </div>
        <div class="grid grid-cols-3 auto-rows-fr gap-4 mt-4" v-if="partners.data.length > 0">
            <PartnerCard :partner="partner" v-for="partner in partners.data"/>
        </div>
        <div v-else class="p-10 flex justify-center items-center flex-col gap-3 text-gray-500 text-center w-full xl:w-3/4">
            Партнёры ещё не созданы, поэтому тут ничего нет
            <Link :href="route('lk.admin.partners.create')" class="cw-button shrink-0">Создать партнёра</Link>
        </div>
    </AdminLayout>
</template>

