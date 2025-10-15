<template>
    <div class="bg-neutral-100 pt-6 min-h-screen flex flex-col">
        <Header/>

        <div class=" mx-0 mt-8">
            <div class="px-6 flex flex-col gap-3 pb-8 text-sm">
                <div class="font-medium text-xl">{{ article.title }}</div>
                <div class="flex flex-row gap-2 text-neutral-500 font-medium" style="color:#DE3452;">
                    <p>2 мин</p>
                    <p>·</p>
                    <p>18 октября. 2024 г. 16:30</p>
                </div>
            </div>
            <div class="bg-white rounded-t-4xl rounded-b-0 px-8 pt-6 pb-24 flex flex-col">
                <img class="rounded-3xl" src="/5214-zona-open-space-083e233e8e64.jpg" alt="">
                <div class="px-2 mt-6">{{ article.content }}</div>

            </div>
        </div>

       <Footer/>
    </div>
</template>

<script>
import Header from "@/Components/Mobile/Header.vue";
import Footer from "@/Components/Mobile/Footer.vue";

export default {
    components: {Header,Footer},
    props: {
        article: Array,
    },

}
</script>

<style lang="scss" scoped>

</style>
