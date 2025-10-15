<script>
import Footer from "@/Components/Mobile/Footer.vue";
import Header from "@/Components/Mobile/Header.vue";

export default {
    name: "Mobile",
    components: {Footer, Header}
}
</script>

<template>
    <div class="bg-gray-100 pt-6 min-h-screen flex flex-col gap-12">
        <Header>
        </Header>
        <slot class="container"></slot>
        <Footer></Footer>
    </div>
</template>

<style scoped>

</style>
