<template>
    <Toast position="bottom-right" group="br">
        <template v-slot:icon></template>
    </Toast>
    <AdminLayout>
        <template v-slot:title>
            Истории
        </template>
        <template v-slot:after-header>
            <div class="w-full flex flex-row gap-4 justify-between">
                <Link :href="route('lk.admin.story.create',)"
                      class="cw-button shrink-0">Добавить историю
                </Link>
            </div>
        </template>
        <template v-slot:withBackground>
            <div v-if="stories.length>0" class="grid grid-cols-4 gap-5">
                <div v-for="story in stories" class="bg-gray-100 rounded-2xl flex flex-col overflow-hidden h-full">
                    <div class="w-full bg-gray-200 flex justify-center items-center"
                    >
                        <div v-if="!story.story" class="text-4xl text-gray-500 pi pi-image py-8 h-32"></div>
                        <img v-else :src="story.story.url" class="object-cover w-full h-32">
                    </div>
                    <div class="flex flex-col gap-3 justify-between p-4 ">
                        <h3 class="text-lg font-semibold flex flex-row gap-2 items-center ">{{ story.title }} </h3>
<!--                        <div class="flex flex-col gap-2 ">-->
<!--                            <div class="text-cw-rose text-sm overflow-hidden max-h-10">-->
<!--                                {{ story.content }}-->
<!--                            </div>-->
<!--                        </div>-->
                        <Link
                            :href="route('lk.admin.story.edit', { story: story.id})"
                            class="cw-button !py-1.5 w-max mt-auto">Изменить
                        </Link>
                    </div>
                </div>
            </div>
            <div v-else-if="stories.length===0"
                 class="flex justify-center items-center flex-col gap-3 text-gray-500 text-center w-full">
                Истории ещё не добавлены, поэтому тут ничего нет
                <Link :href="route('lk.admin.story.create',)"
                      class="cw-button shrink-0">Добавить историю
                </Link>
            </div>
        </template>
    </AdminLayout>
</template>

<script>
import Toast from "primevue/toast";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import {Link} from "@inertiajs/vue3";
import InputLabel from "@/Components/InputLabel.vue";

export default {
    name: 'Stories',
    components: {InputLabel, Link, AdminLayout, Toast},
    props: {
        stories: {
            type: Object,
        }
    },
    data() {
        return {}
    },
    mounted() {

    },
    methods: {}
}
</script>

<style scoped>

</style>
