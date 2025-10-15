<script>
import AddAdminRole from "@/Components/Desktop/AddAdminRole.vue";
import AdminRole from "@/Components/Desktop/AdminRole.vue";
import Modal from "@/Components/Modal.vue";
import CWModalSelect from "@/Components/Desktop/CWModalSelect.vue";
import {Link, router} from "@inertiajs/vue3";
import CWTextarea from "@/Components/Desktop/CWTextarea.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import Select from "primevue/select";
import Toast from "primevue/toast";
import InputLabel from "@/Components/InputLabel.vue";

export default {
    name: "Recources",
    components: {InputLabel, AdminLayout, Link, Select},
    props: {
        resourcesAll: Object,
        categories: Object,
    },
    data() {
        return {
            resources: [],
            category_id: ''
        }
    },
    mounted() {
        this.resources = this.resourcesAll
    },
    methods: {
        editResource(resource) {

        },
        filterArticles() {
            axios.get(route('lk.admin.resource.filter', {
                category: this.category_id,
            }))
                .then((response) => {
                    console.log(response)
                    // router.reload({only: ['resources']});
                    this.resources = response.data
                })
                .catch(() => {
                    this.$toast.add({
                        severity: 'error',
                        summary: 'Ошибка',
                        detail: 'Произошла ошибка',
                        life: 3000
                    });
                })


            // route('admin.articles.filter', )
        }
    }
}
</script>
<template>
    <AdminLayout>
        <template v-slot:title>
            Ресурсы
        </template>
        <template v-slot:after-header>
            <div class="w-full flex flex-row gap-4 justify-between items-end mt-12">
                <div class="flex flex-row w-4/5 items-end gap-4">
                    <div class="flex flex-col ">
                        <input-label class="" for="#select">Фильтрация</input-label>
                        <Select @change="filterArticles" v-model="category_id"
                                :options="categories" optionValue="id" optionLabel="name" placeholder="Выберите категорию" class="w-full"/>
                    </div>
                    <a class="cw-button"
                       :href="route('lk.admin.resource.index')">Все</a>
                </div>

                <Link :href="route('lk.admin.resource.create',)"
                      class="cw-button shrink-0 h-min">Добавить ресурс
                </Link>
            </div>
        </template>
        <template v-slot:withBackground>
            <div v-if="resources.length>0" class="flex flex-col gap-3">
                <div v-for="resource in resources" class="bg-gray-100 rounded-2xl flex flex-row overflow-hidden h-full">
                    <div class="flex flex-col gap-3 justify-between p-4 ">
                        <h3 class="text-lg font-semibold flex flex-row gap-2 items-center">{{ resource.title }} </h3>
                        <div class="flex flex-col gap-2 ">
                            <div class="text-cw-rose text-sm overflow-hidden max-h-10" v-html="resource.content">
                            </div>
                            <!--                            <div class="text-gray-500 text-sm">{{ coworking.address }}</div>-->
                        </div>
                        <Link
                            :href="route('lk.admin.resource.edit', { resource: resource.id})"
                            class="cw-button !py-1.5 w-max">Изменить
                        </Link>
                    </div>
                </div>
            </div>
            <div v-else-if="resources.length===0"
                 class="flex justify-center items-center flex-col gap-3 text-gray-500 text-center w-full">
                Ресурсы ещё не добавлены, поэтому тут ничего нет
                <Link :href="route('lk.admin.resource.create',)"
                      class="cw-button shrink-0">Добавить ресурс
                </Link>
            </div>
        </template>
    </AdminLayout>
</template>
<style scoped>

</style>
