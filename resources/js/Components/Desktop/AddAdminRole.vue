<script>
import CWInput from "@/Components/Desktop/CWInput.vue";
import Modal from "@/Components/Modal.vue";

export default {
    name: "AddAdminRole" ,
    components: {CWInput, Modal},
    props: {
        show: {
            type: Boolean,
            required: true
        },
        partnerId: {
            type: Number,
            required: false,
            default: null
        },
        coworkingId: {
            type: Number,
            required: false,
            default: null
        }
    },
    data () {
        return{
            isLoading: false,
            isFull: false,
            email: '',
            error: null,
            user: null
        }
    },
    methods: {
        getEmail() {
            this.isLoading = true;
            axios.get(route('lk.admin.getUserByEmail'), {
                params: {
                    email: this.email
                }
            })
                .then(response => {
                    this.user = response.data;
                    this.isFull = true;
                    this.error = null;
                })
                .catch(error => {
                    if (error.response && (error.response.status === 404 || error.response.status === 422)) {
                        this.error = 'Пользователь с таким email не найден.';
                    } else {
                        this.error = 'Произошла ошибка при получении данных. Попробуйте позже.';
                    }
                    this.user = null;
                    this.isFull = false;
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        addRole() {
            if (!this.user) return;

            this.isLoading = true;


            axios.post(route('lk.admin.addRoleToUser'), {
                userId: this.user.id,
                roleKey: "admin",
                ...(this.partnerId && { partnerId: this.partnerId }),
                ...(this.coworkingId && { coworkingId: this.coworkingId })
            })
                .then(() => {
                    this.$toast.add({
                        severity: 'success',
                        summary: 'Успешно',
                        detail: 'Администратор добавлен',
                        life: 3000
                    });
                    this.$emit('admin-added');
                    this.$emit('close');
                })
                .catch(() => {
                    this.$toast.add({
                        severity: 'error',
                        summary: 'Ошибка',
                        detail: 'Не удалось добавить администратора',
                        life: 3000
                    });
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        getUserInitials(user) { // обработка инициалов
            const firstName = user.first_name || '';
            const lastName = user.last_name || '';
            return `${firstName.charAt(0) || '?'}${lastName.charAt(0) || '?'}`;
        },
        getUserDisplayName(user) { // обработка first name и last name
            const firstName = user.first_name || 'Не указано';
            const lastName = user.last_name || 'Не указано';
            return `${firstName} ${lastName}`.trim();
        }
    },
    watch: { // отслеживание и сброс ошибки при смене email в поле
        email(newEmail) {
            if (this.error) {
                this.error = null;
                this.isLoading = false;
            }
        }
    }
}
</script>

<template>
    <Modal :show max-width="md" closeable>
        <div class="p-8">
            <h2 class="text-2xl font-bold mb-5 text-center">Добавление администратора</h2>
            <p class="text-sm text-gray-400 mb-5">Для добавления администратора в систему введите email, на который зарегистрирован его аккаунт</p>
            <div class="flex items-end">
                <div class="flex-1">
                    <CWInput label="Email" v-model="email" @keyup.enter="getEmail"></CWInput>
                </div>
                <div>
                    <button class="cw-button ml-4" @click="getEmail">
                        <i class="pi pi-arrow-right"></i>
                    </button>
                </div>
            </div>
            <!-- Если ошибка -->
            <div v-if="error" class="text-red-500 mb-4 mt-6">
                {{ error }}
            </div>
            <!-- Скелетон -->
            <div v-if="isLoading && !error" class="w-full mt-6">
                <div class="bg-neutral-100 p-2 rounded-3xl flex flex-row overflow-hidden max-h-24 animate-pulse">
                    <div class="w-1/3 flex justify-center items-center">
                        <div class="text-3xl bg-gray-200 rounded-full h-14 w-14"></div>
                    </div>
                    <div class="flex flex-col gap-3 justify-between p-4 w-full">
                        <div class="flex flex-row gap-2 items-center">
                            <div class="h-4 w-1/5 bg-gray-200 rounded-md"></div>
                            <div class="h-4 w-1/3 bg-gray-200 rounded-md"></div>
                        </div>
                        <div class="h-3 w-1/3 bg-gray-200 rounded-md"></div>
                    </div>
                </div>
            </div>
            <!-- Когда данные пришли -->
            <div v-if="isFull && !isLoading" class="w-full mt-6">
                <div class="bg-neutral-100 p-2 rounded-3xl flex flex-row overflow-hidden max-h-24">
                    <div class="w-1/3 flex justify-center items-center">
                        <!-- инициалы -->
                        <div class="text-3xl bg-gray-300 rounded-full h-14 w-14 flex items-center justify-center text-base font-medium">{{ getUserInitials(user) }}</div>
                    </div>
                    <div class="flex flex-col gap-3 justify-between p-4 w-full">
                        <div class="flex flex-row gap-2 items-center">
                            <div class="h-4 w-full font-medium text-xs ">{{ getUserDisplayName(user) }}</div>
                        </div>
                        <div class="h-3 w-full text-xs text-gray-500">{{ user.email }}</div>
                    </div>
                </div>
                <div class="text-xs text-center mt-2 text-gray-400 font-medium ">
                    Будет добавлен в качестве администратора
                </div>
            </div>
            <div class="flex justify-between gap-4 mt-8">
                <button @click="$emit('close')" class="cw-button">
                    Закрыть
                </button>
                <!-- Кнопка не доступна, пока не пришел ответ. -->
                <button class="cw-button w-full" :class="{ 'opacity-50 cursor-not-allowed':!isFull}"
                        :disabled="!isFull" @click="addRole">Добавить</button>
            </div>
        </div>
    </Modal>
</template>

<style scoped>

</style>
