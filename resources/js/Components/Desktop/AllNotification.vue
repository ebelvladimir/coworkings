<script>
import Modal from "@/Components/Modal.vue";

export default {
    name: "AllNotification",
    components: {Modal},
    props: {
        show: {
            type: Boolean,
            required: true
        }
    },
    computed: {
        notifications() {
            return this.$page.props.auth.notifications;
        }
    },
    methods:{
        close() {
            // Уведомляем родительский компонент о необходимости закрыть модальное окно
            this.$emit('update:show', false);
        },
        handleNotificationClick(notification) {
            // Переход по URL только если url есть в data
            if (notification.data.url) {
                window.location.href = notification.data.url;
            }
        },
        formatDate(dateStr) { // корректировка формата даты
            if (!dateStr) return '';
            return new Date(dateStr).toLocaleDateString('ru-RU', this.dateFormatOptions);
        }
    }
}
</script>

<template>
    <Modal :show="show" @close="close" max-width="md" closeable>
        <div class="p-8">
            <div class="flex gap-4 mb-6">
                <h2 class="text-xl font-bold">Уведомления</h2>
                <div class="flex items-center w-12 h-6 justify-center rounded-full bg-cw-rose text-white font-semibold text-sm">{{$page.props.auth.notifications_count}}</div>
            </div>
            <div  v-for="notification in notifications" :key="notification.id"
                  @click="notification.data.url ? handleNotificationClick(notification) : null"
                  class="bg-neutral-100 mb-3 flex flex-col gap-1 p-3 rounded-2xl">
                <div class="text-xs font-semibold text-neutral-400">
                    {{ formatDate(notification.created_at) }}
                </div>
                <div class="flex flex-row justify-between">
                    <div class="font-semibold text-sm ">
                        {{ notification.data.title }}
                    </div>
                    <div v-if="notification.data.url">
                        <button>
                            <i class="pi pi-arrow-right "></i>
                        </button>
                    </div>
                </div>
                <div class="text-xs font-medium text-neutral-400">
                    {{ notification.data.description }}
                </div>
            </div>
        </div>
    </Modal>
</template>

<style scoped>

</style>
