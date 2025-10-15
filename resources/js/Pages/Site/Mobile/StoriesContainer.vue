<template>
    <div ref="container" class="absolute top-0 left-0 h-screen w-full overflow-hidden">
        <transition name="fade">
            <Story
                :key="currentStoryIndex"
                :title="stories[currentStoryIndex].title"
                :content="stories[currentStoryIndex].content"
                :image="stories[currentStoryIndex].story.url"
                :progressbar="progressbar"
                class="story"
                @pause="pauseRotation"
                @continue="startStoryRotation"
                @close="this.$emit('close', progressbar)"
                @next="nextStory"
            />
        </transition>
        <div class="absolute bottom-0 left-0 right-0 flex justify-center mb-4">
            <div
                v-for="(story, index) in stories"
                :key="index"
                class="h-1 w-1 rounded-full mx-1"
                :class="{ 'bg-white': currentStoryIndex === index, 'bg-gray-500': currentStoryIndex !== index }"
            ></div>
        </div>
    </div>
</template>

<script>
import Story from './Story.vue';

export default {
    name: 'StoriesContainer',
    components: {
        Story,
    },
    props:{
        stories:Array,
        active:Number,
    },
    emits:['close'],
    data() {
        return {
            currentStoryIndex: 0,
            rotationInterval: null, // Для хранения ссылки на интервал
            progressbar:[],
            percentInterval:null,
        };
    },
    mounted() {
        this.currentStoryIndex = this.active;
        for(let i in this.stories){
            this.progressbar.push({
                viewed:false,
                percent:0,
            })
        }
        this.startStoryRotation();
        // Добавляем обработчики наведения для приостановки вращения
        console.log('progressbar', this.progressbar);
        this.$refs.container.addEventListener('mouseenter', this.pauseRotation);
        this.$refs.container.addEventListener('mouseleave', this.startStoryRotation);
    },
    beforeDestroy() {
        // Чистим интервал при уничтожении компонента
        clearInterval(this.rotationInterval);
    },
    unmounted() {
        document.body.style.overflow = '';
        document.body.style.height = '';
    },
    methods: {
        nextStory(){
            this.progressbar[this.currentStoryIndex].percent = 1;
            this.currentStoryIndex = (this.currentStoryIndex + 1) % this.stories.length;
            this.pauseRotation();
            this.startStoryRotation();
        },
        startStoryRotation() {
            if (this.rotationInterval) return; // Избегаем множественных интервалов
            if(this.progressbar[this.currentStoryIndex].percent > 0){
                this.percentInterval = setInterval(() => {
                    this.progressbar[this.currentStoryIndex].percent += 0.0105;
                    if(this.progressbar[this.currentStoryIndex].percent >= 1) clearInterval(this.percentInterval);
                }, 50);
                setTimeout(() => {
                    if(this.progressbar[(this.currentStoryIndex + 1) % this.stories.length].percent >= 1){
                        this.$emit('close', this.progressbar);
                    }
                    this.currentStoryIndex = (this.currentStoryIndex + 1) % this.stories.length;
                    this.rotationInterval = setInterval(() => {
                        if(this.progressbar[(this.currentStoryIndex + 1) % this.stories.length].percent >= 1){
                            this.$emit('close', this.progressbar);
                        }
                        this.currentStoryIndex = (this.currentStoryIndex + 1) % this.stories.length;
                        clearInterval(this.percentInterval)
                        this.percentInterval = setInterval(() => {
                            this.progressbar[this.currentStoryIndex].percent += 0.0105;
                            if(this.progressbar[this.currentStoryIndex].percent >= 1) clearInterval(this.percentInterval);
                        }, 50);
                    }, 5000); // Переключение каждые 3 секунды
                }, (1-this.progressbar[this.currentStoryIndex].percent) * 5000);
            }else{
                this.percentInterval = setInterval(() => {
                    this.progressbar[this.currentStoryIndex].percent += 0.0105;
                    if(this.progressbar[this.currentStoryIndex].percent >= 1) clearInterval(this.percentInterval);
                }, 50);
                this.rotationInterval = setInterval(() => {
                    if(this.progressbar[(this.currentStoryIndex + 1) % this.stories.length].percent >= 1){
                        this.$emit('close', this.progressbar);
                    }
                    clearInterval(this.percentInterval)
                    this.currentStoryIndex = (this.currentStoryIndex + 1) % this.stories.length;
                    this.percentInterval = setInterval(() => {
                        this.progressbar[this.currentStoryIndex].percent += 0.0105;
                        if(this.progressbar[this.currentStoryIndex].percent >= 1) clearInterval(this.percentInterval);
                    }, 50);
                }, 5000); // Переключение каждые 3 секунды
            }
        },
        pauseRotation() {
            console.log('Пауза');
            clearInterval(this.rotationInterval);
            clearInterval(this.percentInterval);
            this.rotationInterval = null;
            this.percentInterval = null;
        },
    },
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.5s ease, transform 0.5s ease;
}
.fade-enter, .fade-leave-to {
    opacity: 0;
    transform: translateY(20px);
}
.story {
    position: absolute; /* Позволяет элементам накладываться друг на друга */
    width: 100%; /* Занимает всю ширину родительского контейнера */
    height: 100%; /* Занимает всю высоту родительского контейнера */
}
</style>
