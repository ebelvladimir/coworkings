<script setup>
// import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import axios from 'axios';

const props = defineProps({
    manager: Boolean,
    coworkings: Array,
    currentCoworking: Object,
    workspaces: Array,
    bookings: Array,
    statuses: Object,
    timeSlots: Array,
});

// Управление календарём
const currentMonth = ref(new Date().getMonth());
const currentYear = ref(new Date().getFullYear());
const selectedCoworking = ref(props.currentCoworking);
const selectedWorkspace = ref(null);
const availableTimeSlots = ref([]);

const form = useForm({
    coworking_id: selectedCoworking.value?.id,
    workspace_id: null,
    date: null,
    startTime: null,
    endTime: null,
});

// Фильтрованные рабочие места
const filteredWorkspaces = computed(() => {
    if (!selectedCoworking.value) return [];
    return props.workspaces.filter(ws => ws.coworking_id === selectedCoworking.value.id);
});

// При изменении коворкинга
watch(selectedCoworking, (newVal) => {
    form.coworking_id = newVal?.id || null;
    form.workspace_id = null;
    form.date = null;
    form.startTime = null;
    form.endTime = null;
    selectedWorkspace.value = null;
});

// При изменении рабочего места
watch(() => form.workspace_id, async (newVal) => {
    if (!newVal || !form.date) return;
    selectedWorkspace.value = filteredWorkspaces.value.find(ws => ws.id === newVal);
    await fetchTimeSlots();
});

// При изменении даты
watch(() => form.date, async (newVal) => {
    if (!newVal || !form.workspace_id) return;
    await fetchTimeSlots();
});

// Получение временных слотов с сервера
const fetchTimeSlots = async () => {
    if (!selectedWorkspace.value || !form.date) return;
    
    try {
        const response = await axios.get(`/api/workspaces/${selectedWorkspace.value.id}/schedule`, {
            params: { date: form.date }
        });
        console.log(response)
        availableTimeSlots.value = response.data;
    } catch (error) {
        console.error('Error fetching time slots:', error);
    }
};

// Выбор даты
const selectDate = (day) => {
    const date = new Date(day);
    form.date = date.toLocaleDateString('en-CA');
    form.startTime = null;
    form.endTime = null;
};

// Доступные времена для конца брони
const availableEndTimes = computed(() => {
    if (!form.startTime || !form.date) return [];
    
    const startIndex = availableTimeSlots.value.findIndex(slot => 
        slot.label === form.startTime
    );
    
    if (startIndex === -1) return [];
    
    return availableTimeSlots.value
        .slice(startIndex + 1)
        .filter(slot => slot.is_available)
        .map(slot => slot.label);
});

// Создание бронирования
const submitBooking = async () => {
    try {
        // Получаем данные коворкинга, чтобы извлечь partner_id
        const coworkingData = props.coworkings.find(c => c.id === form.coworking_id);
        
        const response = await axios.post('/api/bookings', {
            coworking: form.coworking_id,
            workspace: form.workspace_id,
            date: form.date,
            startTime: form.startTime,
            endTime: form.endTime,
            partner: coworkingData?.partner_id || null, // Добавляем partner_id
            status: "Confirmed"
        });

        console.log(response)
        
        router.visit(route('dashboard'), {
            onSuccess: () => {
                form.reset();
            }
        });
    } catch (error) {
        console.error('Booking error:', error);
        // Можно добавить уведомление об ошибке
        alert('Ошибка при бронировании: ' + error.response?.data?.message || error.message);
    }
};

// Навигация по месяцам
const prevMonth = () => {
    currentMonth.value = currentMonth.value === 0 ? 11 : currentMonth.value - 1;
    if (currentMonth.value === 11) currentYear.value--;
};

const nextMonth = () => {
    currentMonth.value = currentMonth.value === 11 ? 0 : currentMonth.value + 1;
    if (currentMonth.value === 0) currentYear.value++;
};

// Генерация дней календаря
const calendarDays = computed(() => {
    const days = [];
    const firstDay = new Date(currentYear.value, currentMonth.value, 1).getDay();
    const totalDays = new Date(currentYear.value, currentMonth.value + 1, 0).getDate();
    
    for (let i = 0; i < firstDay; i++) days.push(null);
    for (let i = 1; i <= totalDays; i++) {
        days.push(new Date(currentYear.value, currentMonth.value, i));
    }
    
    return days;
});

// Проверка есть ли подтвержденные брони на день
const hasBookings = (day) => {
    if (!selectedCoworking.value) return false;
    
    // Форматируем дату дня в тот же формат, что и в бронированиях (YYYY-MM-DD)
    const dayDate = new Date(day);
    const dayStr = dayDate.toLocaleDateString('en-CA');

    console.log('Day:', dayStr, 'Bookings:', props.bookings);
    
    return props.bookings.some(booking => 
        booking.coworking_id === selectedCoworking.value.id && 
        booking.date === dayStr &&
        booking.status === 'Confirmed'
    );
};

// Количество броней на день
const bookingCount = (day) => {
    if (!selectedCoworking.value) return 0;
    
    const dayDate = new Date(day);
    const dayStr = dayDate.toLocaleDateString('en-CA');
    
    return props.bookings.filter(booking => 
        booking.coworking_id === selectedCoworking.value.id && 
        booking.date === dayStr &&
        booking.status === 'Confirmed'
    ).length;
};

// Форматирование даты
const formatDate = (date) => {
    return date.toLocaleDateString('ru-RU', { month: 'long', year: 'numeric' });
};

// Изменение коворкинга
const changeCoworking = (coworking) => {
    selectedCoworking.value = coworking;
    form.coworking_id = coworking.id;
    form.workspace_id = null;
    form.date = null;
    form.startTime = null;
    form.endTime = null;
    selectedWorkspace.value = null;
};

// Получение бронирований для выбранной даты, отсортированных по времени
const getBookingsForSelectedDate = computed(() => {
    if (!form.date || !selectedCoworking.value) return [];
    
    return props.bookings
        .filter(booking => 
            booking.coworking_id === selectedCoworking.value.id && 
            booking.date === form.date
        )
        .sort((a, b) => {
            // Сравниваем время начала бронирования
            const timeA = a.items[0].start_datetime.split(':').join('');
            const timeB = b.items[0].start_datetime.split(':').join('');
            return timeA.localeCompare(timeB);
        })
        .map(booking => ({
            ...booking,
            client_info: booking.user_name 
                ? `${booking.user_name} (${booking.user_phone || 'тел. не указан'})` 
                : 'Клиент не указан',
            workspace_name: booking.items[0].workspace_name || 'Место не указано',
            time_range: `${booking.items[0].start_datetime} - ${booking.items[0].end_datetime}`
        }));
});
</script>

<template>
    <Head title="Панель управления бронированиями" />

    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ manager ? 'Управление бронированиями' : 'Мои бронирования' }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="flex flex-wrap p-6 text-gray-900">
                        <!-- Левая колонка -->
                        <div class="w-full md:w-4/12 lg:w-4/12 px-4 mb-6 md:mb-0">
                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 space-y-6">
                                <!-- Выбор коворкинга (для менеджеров) -->
                                <div v-if="manager && coworkings.length > 1">
                                    <h3 class="text-lg font-medium mb-2">Выберите коворкинг</h3>
                                    <select 
                                        v-model="selectedCoworking"
                                        @change="changeCoworking(selectedCoworking)"
                                        class="w-full border-gray-300 rounded-md"
                                    >
                                        <option 
                                            v-for="coworking in coworkings" 
                                            :key="coworking.id" 
                                            :value="coworking"
                                        >
                                            {{ coworking.name }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Форма бронирования -->
                                <div v-if="selectedCoworking">
                                    <h3 class="text-lg font-medium mb-4">Новое бронирование</h3>
                                    
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Рабочее место</label>
                                            <select 
                                                v-model="form.workspace_id" 
                                                class="w-full border-gray-300 rounded-md"
                                            >
                                                <option value="">Выберите место</option>
                                                <option 
                                                    v-for="workspace in filteredWorkspaces" 
                                                    :key="workspace.id" 
                                                    :value="workspace.id"
                                                >
                                                    {{ workspace.name }}
                                                </option>
                                            </select>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Дата</label>
                                            <input 
                                                type="date" 
                                                v-model="form.date" 
                                                class="w-full border-gray-300 rounded-md"
                                                :min="new Date().toISOString().split('T')[0]"
                                            >
                                        </div>
                                        
                                        <div v-if="form.date">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Начало</label>
                                            <select 
                                                v-model="form.startTime" 
                                                class="w-full border-gray-300 rounded-md"
                                            >
                                                <option value="">Выберите время</option>
                                                <option 
                                                    v-for="slot in availableTimeSlots.filter(s => s.is_available)" 
                                                    :key="`start-${slot.label}`" 
                                                    :value="slot.label"
                                                >
                                                    {{ slot.label }}
                                                </option>
                                            </select>
                                        </div>
                                        
                                        <div v-if="form.startTime">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Конец</label>
                                            <select 
                                                v-model="form.endTime" 
                                                class="w-full border-gray-300 rounded-md"
                                            >
                                                <option value="">Выберите время</option>
                                                <option 
                                                    v-for="time in availableEndTimes" 
                                                    :key="`end-${time}`" 
                                                    :value="time"
                                                >
                                                    {{ time }}
                                                </option>
                                            </select>
                                        </div>
                                        
                                        <button 
                                            @click="submitBooking"
                                            class="w-full px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 disabled:opacity-50"
                                            :disabled="form.processing || !form.endTime"
                                        >
                                            {{ form.processing ? 'Сохранение...' : 'Забронировать' }}
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Список бронирований -->
                                <div>
                                    <h3 class="text-lg font-medium mb-3">
                                        {{ manager ? 'Все бронирования' : 'Мои бронирования' }}
                                    </h3>
                                    <div v-if="bookings.length > 0" class="space-y-2">
                                        <div 
                                            v-for="booking in bookings" 
                                            :key="booking.id"
                                            class="p-3 rounded border"
                                            :class="{
                                                'bg-blue-50 border-blue-100': booking.status === 'Confirmed',
                                                'bg-yellow-50 border-yellow-100': booking.status === 'Pending',
                                                'bg-red-50 border-red-100': booking.status === 'Cancelled',
                                                'bg-gray-50 border-gray-100': ['Completed', 'No-show'].includes(booking.status),
                                            }"
                                        >
                                            <p class="font-medium">
                                                {{ booking.date }}
                                            </p>
                                            <p class="text-sm">
                                                {{ booking.items[0].start_datetime }} - {{ booking.items[0].end_datetime }}
                                            </p>
                                            <p class="text-sm">
                                                Место: {{ booking.items[0].workspace_name || 'Не указано' }}
                                            </p>
                                            <p class="text-sm" :class="{
                                                'text-yellow-600': booking.status === 'Pending',
                                                'text-green-600': booking.status === 'Confirmed',
                                                'text-red-600': booking.status === 'Cancelled',
                                                'text-gray-600': ['Completed', 'No-show'].includes(booking.status),
                                            }">
                                                Статус: {{ statuses[booking.status] }}
                                            </p>
                                            <p v-if="manager" class="text-sm">
                                                Клиент: {{ booking.user_name || 'Не указан' }}
                                            </p>
                                            <div class="mt-2 flex space-x-2">
                                                <button 
                                                    v-if="manager && booking.status === 'Pending'"
                                                    @click="updateBookingStatus(booking.id, 'Confirmed')"
                                                    class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded"
                                                >
                                                    Подтвердить
                                                </button>
                                                <button 
                                                    v-if="manager && booking.status === 'Pending'"
                                                    @click="updateBookingStatus(booking.id, 'Cancelled')"
                                                    class="text-xs px-2 py-1 bg-red-100 text-red-800 rounded"
                                                >
                                                    Отклонить
                                                </button>
                                                <button 
                                                    @click="cancelBooking(booking.id)"
                                                    class="text-xs px-2 py-1 bg-gray-100 text-gray-800 rounded"
                                                >
                                                    Отменить
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <p v-else class="text-gray-500 text-sm">Бронирований не найдено</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Правая колонка - календарь и список заявок -->
                        <div class="w-full md:w-8/12 lg:w-8/12 px-4">
                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <div class="flex justify-between items-center mb-4">
                                    <button 
                                        @click="prevMonth" 
                                        class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
                                    >
                                        &lt; Предыдущий
                                    </button>
                                    <h3 class="text-center font-medium">
                                        {{ formatDate(new Date(currentYear, currentMonth)) }}
                                    </h3>
                                    <button 
                                        @click="nextMonth" 
                                        class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
                                    >
                                        Следующий &gt;
                                    </button>
                                </div>
                                
                                <div class="grid grid-cols-7 gap-1 mb-2">
                                    <div 
                                        v-for="day in ['Пн','Вт','Ср','Чт','Пт','Сб','Вс']" 
                                        class="text-center text-sm font-medium py-1"
                                    >
                                        {{ day }}
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-7 gap-1">
                                    <div 
                                        v-for="(day, index) in calendarDays" 
                                        :key="index" 
                                        class="aspect-square p-1"
                                    >
                                        <button 
                                            v-if="day" 
                                            @click="selectDate(day)"
                                            :class="{
                                                'bg-blue-100': form.date === day.toLocaleDateString('en-CA'),
                                                'bg-gray-100': form.date !== day.toLocaleDateString('en-CA'),
                                                'border-2 border-blue-500': hasBookings(day),
                                            }"
                                            class="w-full h-full rounded flex flex-col items-center justify-start"
                                        >
                                            <span>{{ day.getDate() }}</span>
                                            <span 
                                                v-if="hasBookings(day)" 
                                                class="text-xs mt-1"
                                            >
                                                {{ bookingCount(day) }} броней
                                            </span>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Список заявок на выбранный день -->
                                <div v-if="form.date && selectedCoworking" class="mt-6">
                                    <h4 class="font-medium mb-2">
                                        Заявки на {{ new Date(form.date).toLocaleDateString('ru-RU') }}
                                    </h4>
                                    
                                    <div v-if="getBookingsForSelectedDate.length > 0" class="space-y-3">
                                        <div 
                                            v-for="booking in getBookingsForSelectedDate"
                                            :key="booking.id"
                                            class="p-3 rounded border"
                                            :class="{
                                                'bg-blue-50 border-blue-100': booking.status === 'Confirmed',
                                                'bg-yellow-50 border-yellow-100': booking.status === 'Pending',
                                                'bg-red-50 border-red-100': booking.status === 'Cancelled',
                                                'bg-gray-50 border-gray-100': ['Completed', 'No-show'].includes(booking.status),
                                            }"
                                        >
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <p class="font-medium">{{ booking.time_range }}</p>
                                                    <p class="text-sm">Место: {{ booking.workspace_name }}</p>
                                                    <p class="text-sm">Клиент: {{ booking.client_info }}</p>
                                                </div>
                                                <span 
                                                    class="px-2 py-1 text-xs rounded"
                                                    :class="{
                                                        'bg-yellow-100 text-yellow-800': booking.status === 'Pending',
                                                        'bg-green-100 text-green-800': booking.status === 'Confirmed',
                                                        'bg-red-100 text-red-800': booking.status === 'Cancelled',
                                                        'bg-gray-100 text-gray-800': ['Completed', 'No-show'].includes(booking.status),
                                                    }"
                                                >
                                                    {{ statuses[booking.status] }}
                                                </span>
                                            </div>
                                            
                                            <div v-if="manager" class="mt-2 flex space-x-2">
                                                <button 
                                                    v-if="booking.status === 'Pending'"
                                                    @click="updateBookingStatus(booking.id, 'Confirmed')"
                                                    class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded hover:bg-green-200"
                                                >
                                                    Подтвердить
                                                </button>
                                                <button 
                                                    v-if="booking.status === 'Pending'"
                                                    @click="updateBookingStatus(booking.id, 'Cancelled')"
                                                    class="text-xs px-2 py-1 bg-red-100 text-red-800 rounded hover:bg-red-200"
                                                >
                                                    Отклонить
                                                </button>
                                                <button 
                                                    @click="cancelBooking(booking.id)"
                                                    class="text-xs px-2 py-1 bg-gray-100 text-gray-800 rounded hover:bg-gray-200"
                                                >
                                                    Отменить
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else class="p-4 text-center text-gray-500 bg-white rounded border">
                                        На выбранную дату заявок нет
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>