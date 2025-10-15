<script>
import Mobile from "@/Layouts/Mobile.vue";
import Story from "@/Pages/Site/Mobile/Story.vue";
import StoriesContainer from "@/Pages/Site/Mobile/StoriesContainer.vue";

export default {
    name: "MainPage",
    components: {StoriesContainer, Story},
    layout: Mobile,
    props:{
      stories:Object,
    },
    data(){
        return {
            showStories:false,
            activeStory:0,
            storiesProgressbar:null,
        }
    },
    methods:{
        showStory(ind){
            this.activeStory = ind;
            this.showStories = true;
        },
        closeStories(progressbar){
            this.storiesProgressbar = progressbar;
            this.showStories = false;
            console.log('Получили прогрессбар', progressbar);
        }
    }
}
</script>

<template>
    <div class="flex flex-col gap-6">
        <div class="w-11/12 px-2 mx-auto flex flex-col gap-6">
            <h1 class="w-5/6 ml-auto text-right text-3xl font-semibold text-gray-800">Сервис аренды рабочих мест</h1>
            <div class="flex flex-row gap-3 justify-end items-center">
                <div class="text-sm w-60 font-medium text-cw-rose text-right leading-tight">
                    Нашли самые удобные места для работы
                </div>
                <div class="bg-white rounded-full p-2 w-min">
                    <svg class="w-7 h-7" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.2837 17.2836L15.2837 12.2836L10.2837 7.28357" stroke="#DE3452" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-tl-3xl w-full p-5 flex flex-col gap-8 -mb-16 pb-12">
            <div class="flex flex-row gap-6 overflow-y-hidden overflow-x-scroll p-2">
                <button @click="showStory(ind)" v-for="(story, ind) in stories" :class="{'outline-cw-rose': !storiesProgressbar || storiesProgressbar[ind].percent < 0.5, 'outline-gray-300': storiesProgressbar && storiesProgressbar[ind].percent >= 0.5}" class="rounded-xl relative block overflow-hidden h-32 outline outline-4 outline-offset-2  shrink-0 w-[30%]">
                    <div class="w-full h-full top-0 left-0 absolute z-10 flex flex-col justify-end gap-2 text-white font-medium px-1 py-2.5 text-left text-[10px] stories-gradient">
                        {{story.title}}
                    </div>
                    <img class="w-full h-full object-cover absolute top-0 left-0 z-0" :src="story.story.url">
                </button>
            </div>
            <div class="flex flex-col gap-4">
                <div class="rounded-3xl w-full h-40 bg-gray-100 relative">
                    <div class="p-7 absolute top-0 left-0 w-full h-full z-10 flex flex-col justify-between">
                        <h2 class="font-semibold text-lg text-gray-800 leading-tight w-2/3">Подбор места по вашим параметрам</h2>
                        <a href="#" class="text-cw-rose font-medium">Подобрать рабочее место</a>
                    </div>
                    <img src="/pc.png" class="absolute z-0 w-1/2 object-contain right-0 top-0 h-full">
                </div>
                <div class="rounded-3xl w-full h-40 bg-gray-100 relative overflow-hidden">
                    <div class="p-7 absolute top-0 left-0 w-full h-full z-10 flex flex-col justify-between">
                        <h2 class="font-semibold text-lg text-gray-800 leading-tight w-2/3">Рабочее место в вашем районе</h2>
                        <a href="#" class="text-cw-rose font-medium">Смотреть на карте</a>
                    </div>
                    <img src="/card-map.png" class="absolute opacity-75 z-0 w-auto object-cover right-0 top-0 h-full">
                </div>
                <div class="rounded-3xl w-full h-40 bg-gray-100 relative">
                    <div class="p-7 absolute top-0 left-0 w-full h-full z-10 flex flex-col justify-between">
                        <h2 class="font-semibold text-lg text-gray-800 leading-tight w-2/3">Тарифы сервиса</h2>
                        <a href="#" class="text-cw-rose font-medium">Подробнее</a>
                    </div>
                    <img src="/pc.png" class="absolute z-0 w-1/2 object-contain right-0 top-0 h-full">
                </div>
            </div>
        </div>
    </div>
    <StoriesContainer :stories="stories" :active="activeStory" v-if="showStories" @close="closeStories($event)"></StoriesContainer>
</template>

<style scoped>
.stories-gradient {
    background: linear-gradient(
        to bottom,
        rgba(0, 0, 0, 0) 40%,
        rgba(0, 0, 0, 0.8) 100%
    );
}
</style>
