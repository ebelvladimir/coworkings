
<script>

export default {
    name: 'Story',
    mounted() {
        const adjustHeight = () => {
            const viewportHeight = window.innerHeight;
            const component = this.$refs.sectionWrapper;
            component.style.height = `${viewportHeight}px`;
            document.body.style.overflow = 'hidden';
            document.body.style.height = `${viewportHeight}px`;
            this.$refs.section.style.top = this.$refs.sectionWrapper.getBoundingClientRect().height - 120 + 'px';
        }

        window.addEventListener('resize', adjustHeight);

        adjustHeight();
        this.initSwipe();
        console.log('progressbar in story: ', this.progressbar)
    },
    emits:['pause', 'continue'],
    props:{
        title:String,
        key:Number,
        image:String,
        content:String,
        progressbar:Array,
    },
    data(){
      return {
          translate:0,
          visiblePosition:0,
      }
    },
    methods: {
        initSwipe() {
            let startY = 0;
            let currentY = 0;
            this.translate = 0;

            const section = this.$refs.section;
            const label = this.$refs.swipeLabel;
            label.style.background = '#FFF';
            this.visiblePosition = -this.$refs.sectionWrapper.getBoundingClientRect().height + 200;
            this.setOpacity(0);

            section.addEventListener('touchstart', (event) => {
                startY = event.touches[0].clientY;
                currentY = event.touches[0].clientY;
            });

            section.addEventListener('touchmove', (event) => {
                currentY = event.touches[0].clientY;
                const deltaY = (currentY - startY);
                if (deltaY > 0){
                    this.setOpacity((deltaY + this.translate) * 1.5 / this.translate);
                } else {
                    this.setOpacity((deltaY + this.translate) * 1.5 / this.visiblePosition);
                }
                // Перемещение элемента по вертикали
                this.setTranslate(deltaY + this.translate, false);
            });

            section.addEventListener('touchend', (event) => {
                const deltaY = currentY - startY;
                if(deltaY < 0){ // Секцию пытаются открыть
                    if (Math.abs(deltaY) < 80) { // если свайп вниз
                        console.log('Сброс');
                        section.style.transition = 'all 0.3s ease';
                        this.setOpacity(0);
                        this.setTranslate(0);
                        label.style.background = '#FFF';
                        label.style.marginTop = '0';
                        label.style.marginBottom = '0';
                    } else {
                        console.log('Выдвинули');
                        this.show();
                    }
                }else if(deltaY > 0){ // Секцию пытаются скрыть
                    if (Math.abs(deltaY) < 80) { // если свайп вниз
                        console.log('Сброс закрытия');
                        section.style.transition = 'transform 0.3s ease';
                        this.setOpacity(1);
                        this.setTranslate(this.visiblePosition);
                        label.style.background = '#DE3452FF';
                        label.style.marginTop = '-30px';
                        label.style.marginBottom = '30px';
                    } else {
                        console.log('Задвинули');
                        section.style.transition = 'all 0.3s ease';
                        this.setOpacity(0);
                        this.setTranslate(0);
                        label.style.background = '#FFF';
                        label.style.marginTop = '0';
                        label.style.marginBottom = '0';
                        this.$emit('continue');
                    }
                }


                // Сброс стилей после завершения анимации
                setTimeout(() => {
                    section.style.transition = '';
                }, 300);
            });
        },
        show(){
            this.$emit('pause');
            const section = this.$refs.section;
            const label = this.$refs.swipeLabel;

            section.style.transition = 'transform 0.3s ease';
            this.setOpacity(1);
            this.setTranslate(this.visiblePosition);
            label.style.background = '#DE3452FF';
            label.style.marginTop = '-30px';
            label.style.marginBottom = '30px';
        },
        setTranslate(value, editVar = true){
            const section = this.$refs.section;
            if(editVar) this.translate = value;
            section.style.transform = `translateY(${value}px)`;
        },
        setOpacity(value){
            const section = this.$refs.section;
            const content = this.$refs.content;
            section.style.background = `rgba(255, 255, 255,${value})`;
            content.style.opacity = value;
        }

    }
}
</script>

<template>
  <div @click="this.$emit('next')" ref="sectionWrapper" class="h-screen w-full bg-gray-300 overflow-hidden absolute left-0 top-0">
    <div ref="section" class="h-full w-full bg-gray-500 rounded-t-3xl overflow-hidden absolute left-0 z-[70] p-4">
      <div @click="show" class="flex flex-col gap-3">
        <div class="w-max text-lg mx-auto text-white font-medium">Читать подробнее</div>
        <div ref="swipeLabel" style="background: #fff;" class="w-1/2 h-1 rounded-full duration-300 mx-auto"></div>
      </div>
      <div ref="content" class="html-content ck-content flex flex-col gap-3 px-4 duration-300" v-html="content" style="opacity: 0;">

      </div>
    </div>
    <div class="flex flex-col gap-3 w-full h-full top-0 left-0 z-[60] absolute p-12 justify-between pb-44">
      <div class="flex flex-row justify-between gap-3 items-center -mt-8 -mx-6">
        <div></div>
        <div class="flex flex-row gap-1 w-2/3 items-center">
            <div ref="pbItem" class="h-1 rounded-full bg-white grow overflow-hidden relative" v-for="(item, key) in progressbar" :key="key">
                <div class="absolute bg-cw-rose left-0 top-0 h-full" :style="'width:' + (item.percent * 100) + '%;'"></div>
            </div>
        </div>
        <button @click="this.$emit('close');" class="pi pi-times text-white text-lg"></button>
      </div>
      <h2 class="text-4xl text-white font-semibold">{{title}}</h2>
    </div>
    <div class="w-full h-full top-0 left-0 z-50 absolute stories-gradient"></div>
    <img :src="image" class="h-full w-full object-cover absolute top-0 left-0 z-40">
  </div>
</template>
<style scoped>
.stories-gradient {
  background: linear-gradient(
      to bottom,
      rgba(217, 217, 217, 0) 0%,
      rgba(219, 134, 149, 0.3) 69%,
      rgb(222, 52, 82) 100%
  );
}
.html-content :deep(h1){
    @apply text-lg text-black font-semibold;
}
.html-content :deep(h2){
    @apply mb-2 text-xl;
}
.html-content :deep(h3){
    @apply mb-2 text-lg;
}
.html-content :deep(p){
    @apply text-gray-500;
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
