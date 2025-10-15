<script>
import Button from 'primevue/button';
import Toast from 'primevue/toast';
import ConfirmPopup from 'primevue/confirmpopup';


export default {
    name: "AdminRole",
    components: {
        Button,
        Toast,
        ConfirmPopup
    },
    props: {
        partnerId: {
            type: Number,
            required: false
        },
        coworkingId: {
            type: Number,
            required: false
        }
    },
    data() {
        return {
            users: [],
            isLoading: false,
            error: null
        };
    },
    computed: {
        apiParams() {
            const params = {};
            if (this.partnerId) params.partnerId = this.partnerId;
            if (this.coworkingId) params.coworkingId = this.coworkingId;
            return params;
        },
    },
    mounted() {
        this.loadUsers();
    },
    methods: {
        loadUsers() {
            this.isLoading = true;

            // Запрос к API на выгрузку списка админов
            axios.get(route('lk.admin.getUsersWithRoles'), {
                params: this.apiParams
            })
                .then(response => {
                    console.log(response.data);
                    this.users = response.data;
                    this.isLoading = false;
                })
                .catch(error => {
                    this.$toast.add({
                        severity: 'error',
                        summary: 'Ошибка',
                        detail: 'Не удалось загрузить список администраторов',
                        life: 3000
                    });
                    this.isLoading = false;
                });
        },
        removeRole(user) { // отправка на удаление роли
            if (!user) return;

            this.isLoading = true;

            axios.post(route('lk.admin.detachRoleForUser'), {
                userId: user.id,
                roleKey: "admin",
                ...(this.partnerId && {partnerId: this.partnerId}),
                ...(this.coworkingId && {coworkingId: this.coworkingId})
            }).then(() => {
                this.$toast.add({
                    severity: 'success',
                    summary: 'Успешно',
                    detail: 'Администратор удален',
                    life: 3000
                });
                // Удаляем пользователя из локального списка
                this.users = this.users.filter(u => u.id !== user.id);
            }).catch(() => {
                this.$toast.add({
                    severity: 'error',
                    summary: 'Ошибка',
                    detail: 'Не удалось удалить администратора',
                    life: 3000
                });
            }).finally(() => {
                this.isLoading = false;
            });
        },
        confirm2(event, user) {
            this.$confirm.require({
                target: event.currentTarget,
                message: 'Вы действительно хотите отозвать администратора?',
                icon: 'pi pi-info-circle',
                rejectProps: {
                    label: 'Отмена',
                    severity: 'secondary',
                    outlined: true
                },
                acceptProps: {
                    label: 'Подтвердить',
                    severity: 'danger'
                },
                accept: () => {
                    this.removeRole(user);
                },
                reject: () => {
                    this.$toast.add({
                        severity: 'error',
                        summary: 'Отклонено',
                        detail: 'Действие отменено',
                        life: 3000
                    });
                }
            });
        },
        formatDate(dateStr) { // корректировка формата даты
            if (!dateStr) return '';
            return new Date(dateStr).toLocaleDateString('ru-RU', this.dateFormatOptions);
        },
    }
}
</script>

<template>
    <div>
        <Toast/>
        <div v-if="error" class="text-red-500 mb-4">
            {{ error }}
        </div>
        <div v-if="isLoading" class="flex justify-center items-center mx-auto h-40">
            Загрузка...
        </div>
        <div v-else-if="users.length === 0" class="p-4 text-center">
            Администраторы не найдены
        </div>
        <div v-else>
            <div  v-for="user in users" :key="user.id" class="[&:not(:first-child)]:mt-4">
                <div class="flex flex-row justify-between items-center">
                    <div class="w-48 flex flex-col items-start space-y-2 text-sm font-medium">
                        {{ user.first_name + " " + user.last_name }}
                        <span class="text-gray-500 text-xs">Администратор</span>
                    </div>
                    <div class="w-1/3 text-sm font-medium">{{ user.email }}</div>
                    <div class="w-1/5 text-right text-sm font-medium">с {{ formatDate(user.created_at) }} г.</div>
                    <div class="bg-cw-rose rounded-2xl items-center">
                        <Toast />
                        <ConfirmPopup></ConfirmPopup>
                        <Button @click="confirm2($event, user)" label="Отозвать" severity="danger" unstyled class="cw-button" >
                            <i class="pi pi-user-minus text-black mr-2"></i>Отозвать
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
</style>
