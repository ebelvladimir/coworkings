<template>
    <div class="bg-neutral-100 py-8 min-h-screen flex flex-col gap-28">
        <Header/>

        <div class="w-9/12 mx-auto">
            <div class="px-6 flex flex-col gap-4 pb-8">
                <div class="font-medium text-4xl">{{ article.title }}</div>
                <div class="flex flex-row gap-4 text-neutral-500 font-medium">
                    <p>~ 2 мин</p>
                    <p>{{formatDate(article.created_at)}}</p>
                </div>
            </div>
            <div class="bg-white rounded-4xl px-6 pt-12 pb-24 flex flex-col">
                <div class="html-content ck-content px-4" v-html="article.content"></div>
            </div>
        </div>

        <Footer/>
    </div>
</template>

<script>
import Header from "@/Components/Desktop/Header.vue";
import Footer from "@/Components/Desktop/Footer.vue";

export default {
    components: {Footer, Header},
    props: {
        article: Object,
    },
    methods:{
        formatDate(date) {
            date = new Date(date);

            // Определение параметров форматирования
            const options = {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: 'numeric',
                minute: 'numeric'
            };

            // Форматирование даты
            return new Intl.DateTimeFormat('ru-RU', options).format(date);
        },
    }

}
</script>

<style scoped>
.html-content :deep(img){
    @apply rounded-3xl ;
}
.html-content :deep(h1){
    @apply mb-2 text-2xl font-medium;
}
.html-content :deep(h2){
    @apply mb-2 text-xl;
}
.html-content :deep(h3){
    @apply mb-2 text-lg;
}
.html-content :deep(p){
    @apply mb-2;
}
 .html-content :deep(ul){
     @apply list-disc list-inside;
 }
.html-content :deep(ol){
    @apply list-decimal list-inside;
}
 .html-content :deep(blockquote){
     @apply border-l-4 border-l-cw-rose p-3 mt-2 ;
 }
.html-content {
    @apply font-sans;
}
</style>
