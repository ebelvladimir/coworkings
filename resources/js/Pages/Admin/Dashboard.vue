<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";

export default {
    name: "Dashboard",
    components: {AdminLayout},
    //layout: AdminLayout,

}
</script>

<template>
    <AdminLayout>
        <template v-slot:header>
            Хедер страницы
        </template>
        <div>Инфа страницы</div>
    </AdminLayout>
</template>

<style scoped>

</style>
