<template>
    <Toast position="center"/>
    <Modal :show="show" @close="$emit('close')" closeable max-width="xl">
        <div class="p-6 flex flex-col gap-4 max-h-[80vh] overflow-y-auto">
            <!-- Заголовок -->
            <div class="text-center">
                <h2 class="font-semibold text-xl">Бронирование места</h2>
            </div>
            
            <!-- Информация о коворкинге -->
            <div v-if="coworking" class="flex flex-col gap-2 p-4 rounded-2xl bg-gray-100">
                <div class="text-md font-bold">{{ coworking.name }}</div>
                <div class="text-xs">{{ coworking.address }}</div>
                <div class="flex text-xs flex-row items-center gap-2">
                    <div class="w-2 flex">
                        <div class="w-2 h-2 rounded-full"
                             :style="'background:#' + coworking.metro_station.color_hex">
                        </div>
                    </div>
                    {{ coworking.metro_station.name }}
                </div>
            </div>

            <!-- Форма бронирования -->
            <div class="flex flex-col gap-4">
                <!-- Выбор даты -->
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-sm text-gray-700">Дата бронирования</label>
                    <DatePicker 
                        v-model="selectedDate" 
                        :minDate="minDate" 
                        class="p-calendar"
                        placeholder="Выберите дату"
                    />
                    <div v-if="dateError" class="text-rose-500 font-medium text-xs">
                        {{ dateErrorText }}
                    </div>
                </div>

                <!-- Выбор рабочего места -->
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-sm text-gray-700">Выберите рабочее место</label>
                    <div class="grid grid-cols-1 gap-3">
                        <div
                            v-for="workspace in workspaces"
                            :key="workspace.id"
                            class="border rounded-xl overflow-hidden cursor-pointer transition-all hover:border-rose-300 hover:shadow-sm"
                            :class="selectedWorkspace?.id === workspace.id ? 'border-rose-500 bg-rose-50 shadow-sm' : 'border-gray-200'"
                            @click="selectWorkspace(workspace)"
                        >
                            <div class="flex">
                                <!-- Фото рабочего места -->
                                <div class="w-1/4 h-32">
                                    <img 
                                        v-if="getWorkspaceCover(workspace)"
                                        :src="getWorkspaceCover(workspace)" 
                                        :alt="workspace.name"
                                        class="w-full h-full object-cover"
                                    />
                                    <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center">
                                        <i class="pi pi-image text-gray-400 text-lg"></i>
                                    </div>
                                </div>
                                
                                <!-- Информация о рабочем месте -->
                                <div class="w-3/4 p-3 flex flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between items-start mb-2">
                                            <div class="flex flex-col">
                                                <span class="font-medium text-base">{{ workspace.name }}</span>
                                                <span class="text-xs text-gray-600 mt-1 line-clamp-2">{{ workspace.description }}</span>
                                            </div>
                                            <!-- Бейдж выбранного места -->
                                            <div v-if="selectedWorkspace?.id === workspace.id">
                                                <span class="bg-rose-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                                    Выбрано
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <!-- Лейблы -->
                                        <div class="flex flex-wrap gap-1 mb-2">
                                            <div
                                                v-for="label in workspace.labels"
                                                :key="label.id"
                                                class="flex flex-row gap-1 px-2 py-1 bg-cw-rose text-white text-xs items-center rounded-lg font-medium"
                                            >
                                                <div v-if="label.icon" class="h-3" v-html="label.icon"></div>
                                                <span>{{ label.label }}</span>
                                            </div>
                                        </div>
                                        
                                        <!-- Характеристики места -->
                                        <div class="flex flex-wrap gap-1">
                                            <span
                                                v-for="feature in workspace.features"
                                                :key="feature"
                                                class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs"
                                            >
                                                {{ feature }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Сообщение если нет рабочих мест -->
                    <div v-if="workspaces.length === 0" class="text-center p-4 text-gray-500">
                        На выбранную дату нет доступных рабочих мест
                    </div>
                </div>

                <!-- Блок выбора времени и тарифов (показывается после выбора рабочего места) -->
                <div v-if="selectedWorkspace" class="border-t pt-4 mt-4">
                    <!-- Выбор времени начала -->
                    <div class="flex flex-col gap-2 mb-4">
                        <label class="font-medium text-sm text-gray-700">Время начала</label>
                        <Select 
                            v-model="selectedStartTime" 
                            :options="availableStartTimes" 
                            optionLabel="label" 
                            placeholder="Выберите время начала"
                            class="w-full md:w-64"
                            @change="onStartTimeChange"
                        >
                            <template #value="slotProps">
                                <div v-if="slotProps.value" class="flex items-center">
                                    <div>{{ slotProps.value.label }}</div>
                                </div>
                            </template>
                        </Select>
                    </div>

                    <!-- Выбор тарифа -->
                    <div class="flex flex-col gap-2" v-if="selectedStartTime && selectedWorkspaceTariffs.length > 0">
                        <label class="font-medium text-sm text-gray-700">Выберите тариф</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div
                                v-for="tariff in selectedWorkspaceTariffs"
                                :key="tariff.id"
                                class="border rounded-xl p-4 cursor-pointer transition-all hover:border-rose-300 hover:shadow-sm"
                                :class="selectedTariff?.id === tariff.id ? 'border-rose-500 bg-rose-50 shadow-sm' : 'border-gray-200'"
                                @click="selectTariff(tariff)"
                            >
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-lg">{{ tariff.name }}</span>
                                        <span class="text-sm text-gray-600 mt-1" v-if="tariff.description">
                                            {{ tariff.description }}
                                        </span>
                                        <span v-else class="text-sm text-gray-600 mt-1">
                                            {{ tariff.minutes_formated || `До ${tariff.max_minutes} минут` }}
                                        </span>
                                    </div>
                                    <div class="flex flex-col items-end">
                                        <span class="font-bold text-rose-500 text-xl">{{ tariff.price }} ₽</span>
                                        <span v-if="tariff.original_price" class="text-xs text-gray-400 line-through">
                                            {{ tariff.original_price }} ₽
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Время окончания для этого тарифа -->
                                <div class="flex items-center gap-2 text-sm text-green-600 font-medium mb-2">
                                    <i class="pi pi-clock"></i>
                                    <span>Окончание: {{ calculateEndTime(tariff) }}</span>
                                </div>
                                
                                <!-- Условия тарифа -->
                                <div class="text-xs text-gray-500 space-y-1" v-if="tariff.min_minutes || tariff.max_minutes">
                                    <div v-if="tariff.min_minutes" class="flex items-center gap-1">
                                        <i class="pi pi-check-circle text-green-500"></i>
                                        <span>Минимум: {{ tariff.min_minutes }} минут</span>
                                    </div>
                                    <div v-if="tariff.max_minutes" class="flex items-center gap-1">
                                        <i class="pi pi-clock text-blue-500"></i>
                                        <span>Максимум: {{ tariff.max_minutes }} минут</span>
                                    </div>
                                </div>

                                <!-- Бейдж выбранного тарифа -->
                                <div v-if="selectedTariff?.id === tariff.id" class="flex justify-end mt-3">
                                    <span class="bg-rose-500 text-white px-3 py-1 rounded-full text-xs font-medium">
                                        Выбран
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Сообщение если нет тарифов -->
                    <div v-if="selectedStartTime && selectedWorkspaceTariffs.length === 0" class="text-center p-6 border rounded-lg bg-gray-50">
                        <i class="pi pi-info-circle text-gray-400 text-2xl mb-2"></i>
                        <div class="text-gray-500">Нет доступных тарифов для выбранного времени</div>
                    </div>
                </div>

                <!-- Выбор времени окончания (если тариф позволяет выбирать) -->
                <div class="flex flex-col gap-2" v-if="selectedWorkspace && selectedStartTime && selectedTariff && isCustomEndTimeAllowed">
                    <label class="font-medium text-sm text-gray-700">Время окончания</label>
                    <Select 
                        v-model="selectedEndTime" 
                        :options="availableEndTimes" 
                        optionLabel="label" 
                        placeholder="Выберите время окончания"
                        class="w-full md:w-64"
                    >
                        <template #value="slotProps">
                            <div v-if="slotProps.value" class="flex items-center">
                                <div>{{ slotProps.value.label }}</div>
                            </div>
                        </template>
                    </Select>
                </div>

                <!-- Итоговая информация -->
                <div v-if="selectedWorkspace && selectedTariff" class="bg-gray-50 rounded-lg p-4 mt-4">
                    <div class="flex justify-between items-center mb-3">
                        <span class="font-medium text-lg">Итоговая стоимость:</span>
                        <span class="font-bold text-2xl text-rose-500">{{ selectedTariff.price }} ₽</span>
                    </div>
                    <div class="text-sm text-gray-600 space-y-2">
                        <div class="flex justify-between">
                            <span>Рабочее место:</span>
                            <span class="font-medium">{{ selectedWorkspace.name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Дата:</span>
                            <span class="font-medium">{{ formattedDate }}</span>
                        </div>
                        <div class="flex justify-between" v-if="selectedStartTime">
                            <span>Начало:</span>
                            <span class="font-medium">{{ selectedStartTime.label }}</span>
                        </div>
                        <div class="flex justify-between" v-if="finalEndTime">
                            <span>Окончание:</span>
                            <span class="font-medium">{{ finalEndTime }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Тариф:</span>
                            <span class="font-medium">{{ selectedTariff.name }}</span>
                        </div>
                        <div class="flex justify-between" v-if="selectedTariff.minutes_formated">
                            <span>Продолжительность:</span>
                            <span class="font-medium text-gray-500">{{ selectedTariff.minutes_formated }}</span>
                        </div>
                    </div>
                </div>

                <!-- Кнопка бронирования -->
                <Button
                    class="w-full flex flex-row gap-2 items-center justify-center text-white bg-cw-rose py-4 rounded-xl font-medium mt-4 text-lg"
                    @click="createBooking"
                    :disabled="!isFormValid"
                >
                    <span>Перейти к оплате</span>
                    <i class="pi pi-arrow-right text-sm"></i>
                </Button>
            </div>
        </div>
    </Modal>
</template>

<script>
import Modal from "@/Components/Modal.vue";
import DatePicker from 'primevue/datepicker';
import axios from "axios";
import Select from "primevue/select";
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';

export default {
    name: 'BookingModal',
    components: { Modal, DatePicker, Select, Toast },
    emits: ['close'],
    props: {
        show: {
            required: true,
            type: Boolean
        },
        coworkingOriginal: {
            type: Object,
            default: null,
        },
        tariffs: {
            type: Array,
            default: () => []
        },
        closeable: {
            type: Boolean,
            default: true
        }
    },
    setup() {
        const toast = useToast();
        return { toast };
    },
    data() {
        return {
            coworking: null,
            minDate: null,
            selectedDate: null,
            selectedStartTime: null,
            selectedEndTime: null,
            selectedTariff: null,
            selectedWorkspace: null,
            dateError: false,
            workspaces: [],
            availableStartTimes: [
                { label: "9:00", value: "09:00", hour: 9 },
                { label: "10:00", value: "10:00", hour: 10 },
                { label: "11:00", value: "11:00", hour: 11 },
                { label: "12:00", value: "12:00", hour: 12 },
                { label: "13:00", value: "13:00", hour: 13 },
                { label: "14:00", value: "14:00", hour: 14 },
                { label: "15:00", value: "15:00", hour: 15 },
                { label: "16:00", value: "16:00", hour: 16 },
                { label: "17:00", value: "17:00", hour: 17 },
                { label: "18:00", value: "18:00", hour: 18 }
            ],
            availableEndTimes: []
        }
    },
    computed: {
        isFormValid() {
            if (!this.selectedDate || !this.selectedWorkspace || !this.selectedStartTime || !this.selectedTariff) {
                return false;
            }
            
            // Если разрешено выбирать время окончания, проверяем его
            if (this.isCustomEndTimeAllowed && !this.selectedEndTime) {
                return false;
            }
            
            return true;
        },
        formattedDate() {
            if (!this.selectedDate) return '';
            return this.selectedDate.toLocaleDateString('ru-RU', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        },
        dateErrorText() {
            if (!this.selectedDate) return 'Требуется выбрать дату';
            if (this.selectedDate < this.minDate) return 'Нельзя выбрать дату раньше текущей';
            return '';
        },
        // Тарифы выбранного рабочего места
        selectedWorkspaceTariffs() {
            if (!this.selectedWorkspace || !this.selectedWorkspace.tariffs) return [];
            return this.selectedWorkspace.tariffs;
        },
        // Разрешено ли выбирать время окончания
        isCustomEndTimeAllowed() {
            if (!this.selectedTariff) return false;
            
            // Если min_minutes и max_minutes разные - разрешаем выбор
            if (this.selectedTariff.min_minutes !== this.selectedTariff.max_minutes) {
                return true;
            }
            
            // Или если есть специальное поле allow_custom_end
            if (this.selectedTariff.allow_custom_end) {
                return true;
            }
            
            return false;
        },
        // Финальное время окончания
        finalEndTime() {
            if (!this.selectedTariff || !this.selectedStartTime) return '';
            
            // Если выбрано время окончания вручную
            if (this.isCustomEndTimeAllowed && this.selectedEndTime) {
                return this.selectedEndTime.label;
            }
            
            // Иначе используем расчетное время
            return this.calculateEndTime(this.selectedTariff);
        }
    },
    watch: {
        coworkingOriginal(coworking) {
            this.coworking = coworking;
        },
        selectedDate(newDate) {
            this.dateError = !newDate || newDate < this.minDate;
            if (newDate) {
                this.loadWorkspaces();
            }
        },
        // Сбрасываем выбор при смене рабочего места
        selectedWorkspace(newWorkspace) {
            if (newWorkspace) {
                this.selectedStartTime = null;
                this.selectedTariff = null;
                this.selectedEndTime = null;
                this.availableEndTimes = [];
            }
        },
        // Сбрасываем выбор тарифа при смене времени начала
        selectedStartTime(newTime) {
            if (newTime) {
                this.selectedTariff = null;
                this.selectedEndTime = null;
                this.availableEndTimes = [];
            }
        },
        // При смене тарифа генерируем доступные времена окончания
        selectedTariff(newTariff) {
            if (newTariff) {
                this.selectedEndTime = null;
                if (this.isCustomEndTimeAllowed) {
                    this.generateEndTimes();
                }
            }
        }
    },
    mounted() {
        this.coworking = this.coworkingOriginal;
        // Загружаем рабочие места при открытии модального окна
        if (this.show) {
            this.loadWorkspaces();
        }
    },
    created() {
        this.minDate = new Date();
        this.minDate.setHours(0, 0, 0, 0);
        this.selectedDate = new Date();
    },
    methods: {
        // Получение обложки рабочего места
        getWorkspaceCover(workspace) {
            if (workspace.cover && workspace.cover.length > 0 && workspace.cover[0].url) {
                return workspace.cover[0].url;
            }
            return null;
        },
        // Получение цены рабочего места
        getWorkspacePrice(workspace) {
            // Если есть тарифы, показываем минимальную цену
            if (workspace.tariffs && workspace.tariffs.length > 0) {
                const minPrice = Math.min(...workspace.tariffs.map(t => parseFloat(t.price)));
                return minPrice;
            }
            // Или используем стандартную цену, если есть
            return workspace.price || 'Цена не указана';
        },
        // Загрузка рабочих мест
        async loadWorkspaces() {
            if (!this.coworking || !this.selectedDate) return;
            
            try {
                const response = await axios.get(route('workspaces.index', {
                    coworking: this.coworking.id,
                    date: this.formatDate(this.selectedDate)
                }));
                this.workspaces = response.data.data;
            } catch (error) {
                console.error('Ошибка при загрузке рабочих мест:', error);
                this.workspaces = [];
            }
        },
        
        selectWorkspace(workspace) {
            this.selectedWorkspace = workspace;
        },
        
        selectTariff(tariff) {
            this.selectedTariff = tariff;
        },
        
        onStartTimeChange() {
            this.selectedTariff = null;
            this.selectedEndTime = null;
            this.availableEndTimes = [];
        },
        
        // Расчет времени окончания для тарифа
        calculateEndTime(tariff) {
            if (!this.selectedStartTime) return '';
            
            const startHour = this.selectedStartTime.hour;
            const startMinutes = 0;
            
            let endHour = startHour;
            let endMinutes = startMinutes;
            
            // Добавляем минуты тарифа (используем max_minutes если есть)
            if (tariff.max_minutes) {
                endMinutes += tariff.max_minutes;
            } else if (tariff.minutes_count) {
                endMinutes += tariff.minutes_count;
            } else {
                // По умолчанию 60 минут
                endMinutes += 60;
            }
            
            // Корректируем часы и минуты
            endHour += Math.floor(endMinutes / 60);
            endMinutes = endMinutes % 60;
            
            // Проверяем, что время окончания не позже 22:00
            if (endHour > 22 || (endHour === 22 && endMinutes > 0)) {
                return 'Недоступно';
            }
            
            // Форматируем время
            const formattedHour = endHour.toString().padStart(2, '0');
            const formattedMinutes = endMinutes.toString().padStart(2, '0');
            
            return `${formattedHour}:${formattedMinutes}`;
        },
        
        // Генерация доступных времен окончания
        generateEndTimes() {
            if (!this.selectedStartTime || !this.selectedTariff) return;
            
            const startHour = this.selectedStartTime.hour;
            const startMinutes = 0;
            
            // Определяем минимальное и максимальное время
            const minMinutes = this.selectedTariff.min_minutes || 15;
            const maxMinutes = this.selectedTariff.max_minutes || 480; // 8 часов по умолчанию
            
            this.availableEndTimes = [];
            
            // Генерируем варианты времени окончания с шагом 15 минут
            for (let minutes = minMinutes; minutes <= maxMinutes; minutes += 15) {
                let endHour = startHour;
                let endMinutes = startMinutes + minutes;
                
                // Корректируем часы и минуты
                endHour += Math.floor(endMinutes / 60);
                endMinutes = endMinutes % 60;
                
                // Проверяем, что время окончания не позже 22:00
                if (endHour > 22 || (endHour === 22 && endMinutes > 0)) {
                    break;
                }
                
                const label = `${endHour.toString().padStart(2, '0')}:${endMinutes.toString().padStart(2, '0')}`;
                const value = `${endHour.toString().padStart(2, '0')}:${endMinutes.toString().padStart(2, '0')}`;
                
                this.availableEndTimes.push({
                    label,
                    value,
                    hour: endHour,
                    minute: endMinutes,
                    totalMinutes: minutes
                });
            }
        },
        
        async createBooking() {
            if (!this.isFormValid) {
                this.toast.add({
                    severity: 'error',
                    summary: 'Ошибка',
                    detail: 'Заполните все обязательные поля',
                    life: 3000
                });
                return;
            }

            try {
                // Определяем время окончания
                let endTime = this.finalEndTime;
                if (this.isCustomEndTimeAllowed && this.selectedEndTime) {
                    endTime = this.selectedEndTime.value;
                }

                const bookingResponse = await axios.post(route('createBooking'), {
                    coworking: this.coworking.id,
                    date: this.formatDate(this.selectedDate),
                    workspace: this.selectedWorkspace.id,
                    startTime: this.selectedStartTime.value,
                    endTime: endTime,
                    tariff: this.selectedTariff.id,
                    partner: this.coworking.partner_id
                });

                const paymentResponse = await axios.get(route('bookings.pay', {
                    booking: bookingResponse.data.id
                }));

                this.pay(paymentResponse.data);

            } catch (error) {
                console.error('Ошибка при создании брони:', error);
                this.toast.add({
                    severity: 'error',
                    summary: 'Ошибка',
                    detail: 'Не удалось создать бронь',
                    life: 3000
                });
            }
        },
        
        formatDate(date) {
            if (!date) return '';
            return date.toISOString().split('T')[0];
        },
        
        pay(tran) {
            const self = this;
            
            var widget = new cp.CloudPayments();
            widget.pay('charge', 
                { 
                    publicId: 'pk_03087c84293dcd02bca23619f6e24',
                    description: 'Аренда рабочего места по тарифу ' + tran.tariff.name,
                    amount: tran.amount,
                    currency: 'RUB',
                    accountId: tran.user.id,
                    invoiceId: tran.id,
                    skin: "mini",
                    autoClose: 3,
                    data: {
                        "CloudPayments": {
                            "CustomerReceipt": tran.receipt,
                        }
                    }
                },
                {
                    onSuccess: async (options) => {
                        try {
                            await axios.patch(`/api/bookings/${tran.booking_id}/confirm`);
                            self.toast.add({
                                severity: 'success',
                                summary: 'Успешно',
                                detail: 'Бронь оплачена и подтверждена!',
                                life: 3000
                            });
                            self.$emit('close');
                        } catch (error) {
                            console.error('Ошибка подтверждения брони:', error);
                            self.toast.add({
                                severity: 'error',
                                summary: 'Ошибка',
                                detail: 'Платеж прошел, но возникла проблема с подтверждением брони',
                                life: 3000
                            });
                        }
                    },
                    onFail: async (reason, options) => {
                        try {
                            await axios.patch(`/api/bookings/${tran.booking_id}/cancel`);
                            self.toast.add({
                                severity: 'warn',
                                summary: 'Отменено',
                                detail: 'Платеж не прошел, бронь отменена',
                                life: 3000
                            });
                            self.$emit('close');
                        } catch (error) {
                            console.error('Ошибка отменения брони:', error);
                            self.toast.add({
                                severity: 'error',
                                summary: 'Ошибка',
                                detail: 'Проблема с отменой брони после неудачного платежа',
                                life: 3000
                            });
                        }
                    },
                    onComplete: (paymentResult, options) => {
                        console.log('Результат платежа:', paymentResult);
                    }
                }
            );
        }
    }
}
</script>

<style>
/* Стили остаются такими же */
.p-calendar {
    width: 100% !important;
    position: relative !important;
}

.p-calendar .p-component,
.p-calendar .p-inputtext,
.p-calendar input {
    width: 100% !important;
    display: block !important;
    padding: 0.5rem !important;
    box-sizing: border-box !important;
    color: black !important;
    border-radius: 0.75rem !important;
    background-color: rgb(243 244 246) !important;
    border: none !important;
    outline: none !important;
}

.p-calendar .p-datepicker-trigger {
    position: absolute !important;
    right: 0 !important;
    height: 100% !important;
    z-index: 1 !important;
    flex-shrink: 0 !important;
}

.p-inputtext:enabled:focus {
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
}

[data-theme='dark'] .p-inputtext,
.dark .p-inputtext {
    color: black !important;
}

.p-datepicker {
    width: 100% !important;
    min-width: 100% !important;
}

.p-dropdown {
    width: 100% !important;
    border-radius: 0.75rem !important;
    background-color: rgb(243 244 246) !important;
    border: none !important;
}

.p-dropdown:not(.p-disabled).p-focus {
    box-shadow: none !important;
    border-color: transparent !important;
}
</style>