<script>
import menu from "@/Pages/Admin/AdminMenu.js";
import {Link} from "@inertiajs/vue3";
import Popover from "primevue/popover";
import CWInput from "@/Components/Desktop/CWInput.vue";
import AllNotification from "@/Components/Desktop/AllNotification.vue";

export default {
    name: "AdminLayout",
    components:{CWInput, Link, Popover, AllNotification},
    computed: {
        notifications() {
            return this.$page.props.auth.notifications;
        },
        user() {
            return this.$page.props.auth.user;
        }
    },
    data(){
        return {
            showAllNotifications: false,
            menu:menu,
            userData: null,
            loading: false,
            dateFormatOptions: {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }
        }
    },
    mounted() {
        this.fetchUserData();
        console.log('Auth token:', this.$page.props.auth.token);
        console.log('CSRF token:', this.$page.props.csrf_token);
    },
    methods: {
        async fetchUserData() {
            try {
                this.loading = true;
                console.log('Fetching user data...');
                
                // Получаем CSRF токен из мета-тега
                const token = this.$page.props.csrf_token;
                
                const response = await axios.get('/api/user/roles', {
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    withCredentials: true // Важно для отправки куки сессии
                });
                
                console.log('User data response:', response.data);
                this.userData = response.data;
            } catch (error) {
                console.error('Error fetching user data:', error);
                console.error('Error response:', error.response);
            } finally {
                this.loading = false;
            }
        },
        openAllNotifications() {
            this.showAllNotifications = true;
            this.$refs.notificationPopover.hide();
        },
        handleNotificationClick(notification) {
            if (notification.data.url) {
                window.location.href = notification.data.url;
            }
        },
        toggle(event) {
            this.$refs.notificationPopover.toggle(event);
        },
        formatDate(dateStr) {
            if (!dateStr) return '';
            return new Date(dateStr).toLocaleDateString('ru-RU', this.dateFormatOptions);
        }
    }
}
</script>

<template>
    <div v-if="!loading && !userData" class="text-xs text-red-500 mt-2">
        Ошибка загрузки данных
    </div>

    <!-- Нет данных -->
    <div v-if="!loading && userData && !userData.roles?.length" class="text-xs text-gray-500 mt-2">
        Нет данных о ролях
    </div>
    <div class="flex flex-col bg-white p-3 rounded-2xl justify-between hidden">
        <div class="flex flex-col gap-2">
            <div class="flex flex-col p-4">
                <div class="font-semibold text-sm mb-2">Информация о пользователе</div>
                <div class="text-xs text-gray-500">Имя: {{ user?.name }}</div>
                <div class="text-xs text-gray-500">Email: {{ user?.email }}</div>
                <div class="text-xs text-gray-500">ID: {{ user?.id }}</div>
                
                <!-- Загрузка -->
                <div v-if="loading" class="text-xs text-gray-500 mt-2">
                    Загрузка данных...
                </div>
                
                <!-- Роли пользователя -->
                <div class="text-xs text-gray-500 mt-2" v-if="userData?.roles?.length">
                    <div class="font-semibold mb-1">Роли:</div>
                    <div v-for="role in userData.roles" :key="role.id" class="ml-2">
                        {{ role.name }} 
                        <span v-if="role.pivot?.partner_id">(Partner ID: {{ role.pivot.partner_id }})</span>
                        <span v-if="role.pivot?.coworking_id">(Coworking ID: {{ role.pivot.coworking_id }})</span>
                    </div>
                </div>
                
                <!-- ID партнеров -->
                <div class="text-xs text-gray-500 mt-2" v-if="userData?.partner_ids?.length">
                    <div class="font-semibold">Все Partner IDs:</div>
                    <div class="ml-2">{{ userData.partner_ids.join(', ') }}</div>
                </div>
                
                <!-- ID коворкингов -->
                <div class="text-xs text-gray-500 mt-2" v-if="userData?.coworking_ids?.length">
                    <div class="font-semibold">Все Coworking IDs:</div>
                    <div class="ml-2">{{ userData.coworking_ids.join(', ') }}</div>
                </div>
                
                <div class="text-xs text-gray-500 mt-2" v-if="user?.created_at">
                    Зарегистрирован: {{ formatDate(user.created_at) }}
                </div>
            </div>
            
            <div class="flex flex-row gap-2 items-center p-4">
                <div class="font-semibold text-sm">ID партнёра</div>
                <div class="text-sm" v-if="userData?.partner_ids?.length">{{ userData.partner_ids.join(', ') }}</div>
                <div class="text-sm text-gray-500" v-else>Не указан</div>
            </div>
        </div>
    </div>
    <div class="flex flex-row bg-neutral-100 min-h-screen w-full overflow-hidden">
        <div class="flex flex-col gap-5 w-1/5 py-12 justify-between px-10 h-screen">
            <div class="flex flex-col gap-9">
                <img class="mx-auto" src="/logo.svg">
                <div class="flex flex-col gap-3">
                    <a :href="item.link" v-for="item in menu" class="menu-item group w-full flex flex-row gap-3 bg-white font-semibold text-sm rounded-xl px-4 py-3 items-center justify-between">
                        <div class="flex flex-row gap-3 items-center text-left justify-start" :class="{'text-cw-rose':item.active}">
                            <div class="pi h-full mt-0.5 group-hover:text-cw-rose duration-300" :class="item.icon"></div>
                            {{ item.label }}
                        </div>
                        <div v-if="item.isExternal" class="pi mt-0.5 pi-external-link"></div>
                    </a>
                </div>
            </div>

            <div class="flex flex-col bg-white p-3 rounded-2xl justify-between">
                <div class="flex flex-col gap-2 items-start p-4">
                    <div class="font-semibold text-sm mb-2">Аккаунт</div>
                    <div class="text-xs text-gray-500">Имя: {{ user?.name }}</div>
                    <div class="text-xs text-gray-500">Email: {{ user?.email }}</div>
                </div>
                <div class="flex flex-row gap-2 items-center p-4">
                    <div class="font-semibold text-sm">ID партнёра</div>
                    <div class="text-sm" v-if="userData?.partner_ids?.length">{{ userData.partner_ids.join(', ') }}</div>
                    <div class="text-sm text-gray-500" v-else>Admin</div>
                </div>
                <div class="flex flex-col gap-1">
                    <button type="button" @click="toggle" label="Уведомления" class="menu-item w-full flex flex-row gap-3 bg-gray-100 hover:bg-gray-200 duration-300 font-semibold text-sm rounded-xl px-4 py-2.5 items-center justify-between">
                        <div class="flex flex-row gap-3 items-center text-left justify-between w-full">
                            <div class="pi h-full mt-0.5 pi-bell shrink-0"></div>
                            <div class="grow">
                                Уведомления
                            </div>
                            <div v-if="$page.props.auth.notifications_count > 0" class="px-2 py-0.5 rounded-full bg-cw-rose shrink-0 text-white font-semibold text-xs">{{$page.props.auth.notifications_count}}</div>
                        </div>
                    </button>
                    <!-- Popover уведомлений -->
                    <Popover ref="notificationPopover" :appendTo="'body'" class="max-w-96 w-96 p-6 ml-44">
                        <div class="flex gap-4 mb-6">
                            <h2 class="text-xl font-bold">Уведомления</h2>
                            <div v-if="$page.props.auth.notifications_count > 0" class="flex items-center w-12 h-6 justify-center rounded-full bg-cw-rose text-white font-semibold text-sm">{{$page.props.auth.notifications_count}}</div>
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
                                Добавьте несколько фото
                            </div>
                        </div>
                        <button @click="openAllNotifications" class="mt-32 w-full bg-neutral-100 font-semibold text-neutral-500 text-sm rounded-2xl text-center py-3">
                            Смотреть все уведомления
                        </button>
                    </Popover>
                    <button class="menu-item w-full flex flex-row gap-3 bg-gray-100 hover:bg-gray-200 duration-300 font-semibold text-sm rounded-xl px-4 py-2.5 items-center justify-between">
                        <div class="flex flex-row gap-3 items-center text-left justify-start">
                            <div class="pi h-full mt-0.5 pi-question-circle"></div>
                            Поддержка
                        </div>
                    </button>
                    <Link :href="route('logout')" method="post" class="menu-item w-full flex flex-row gap-3 bg-gray-100 hover:bg-gray-200 duration-300 font-semibold text-sm rounded-xl px-4 py-2.5 items-center justify-between">
                        <div class="flex flex-row gap-3 items-center text-left justify-start">
                            <div class="pi h-full mt-0.5 pi-sign-out"></div>
                            Выход
                        </div>
                    </Link>
                </div>
            </div>
            <AllNotification v-model:show="showAllNotifications"/>
        </div>
        <div class="flex flex-col w-4/5 h-screen overflow-y-scroll gap-4 py-12">
            <div class="w-10/12 mx-auto flex flex-col gap-3">
                <slot name="header"></slot>
                <h1 class="text-4xl font-semibold"><slot name="title"></slot></h1>
                <slot name="after-header"></slot>
                <div class="rounded-3xl bg-white p-10 empty:hidden">
                    <slot name="withBackground"></slot>
                </div>
                <div class="my-12">
                    <slot></slot>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
