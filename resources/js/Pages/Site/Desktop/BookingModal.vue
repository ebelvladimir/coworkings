<template>
        <Toast position="center"/>
        <Modal :show="show" @close="$emit('close')" closeable :max-width="modalSize">
            <div class="p-8 flex flex-col gap-3 max-h-[80vh]">
                <template v-if="currentStep === 1">
                    <div class="flex flex-row gap-6 grow">
                        <div class="flex flex-col gap-3 min-h-full">
                            <div v-if="coworking" class="flex flex-col gap-2 p-8 rounded-3xl bg-gray-100 grow">
                                <div class="text-md font-bold">{{coworking.name}}</div>
                                <div class="text-xs">{{coworking.address}}</div>
                                <div class="flex text-xs flex-row items-center gap-2">
                                    <div class="w-2 flex">
                                        <div class="w-2 h-2 rounded-full"
                                             :style="'background:#' + coworking.metro_station.color_hex">
                                        </div>
                                    </div>
                                    {{ coworking.metro_station.name }}
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-4">
                            <h2 class="font-semibold">Бронирование рабочего места</h2>
                            <div class="font-medium text-sm text-gray-700 ml-1">Дата бронирования</div>
                            <DatePicker v-model="selectedDate" :minDate="minDate" class="p-calendar p-datepicker-w-full -mt-2" />
                            <div v-if="dateError" class="text-rose-500 font-medium text-xs -mt-3 ml-1">
                                {{ selectedDate && selectedDate < minDate
                                ? 'Нельзя выбрать дату раньше текущей'
                                : 'Требуется выбрать дату' }}
                            </div>
                            <Button
                                class="flex flex-row gap-2 items-center ml-auto text-cw-rose text-sm"
                                @click="nextStep"
                            >
                                Далее к выбору места
                                <i class="pi pi-arrow-right text-sm"></i>
                            </Button>
                        </div>
                    </div>


                </template>
                <template v-if="currentStep === 2">
                    <h2 class="font-semibold text-lg mb-4">Выберите место</h2>
                    <div class="grow w-full">
                        <ScrollPanel style="height: 60vh;">
                            <div class="grid grid-cols-3 gap-4 m-1 mr-3">
                                <div
                                    v-for="workspace in workspaces"
                                    :key="workspace.id"
                                    class="relative"
                                >
                                    <!-- Карточка места -->
                                    <div
                                        class="rounded-xl overflow-hidden cursor-pointer relative group"
                                        :class="selectedWorkspace?.id === workspace.id ? 'ring-2 ring-rose-500' : ''"
                                    >
                                        <!-- Изображение места -->
                                        <img
                                            src="/img2.png"
                                            class="w-full aspect-video object-cover"
                                            alt="Рабочее место"
                                        />

                                        <!-- Оверлей и кнопки при наведении -->
                                        <div @click="selectWorkspace(workspace)" class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-200 flex flex-col items-center justify-start gap-2 p-4">
                                            <button @click.stop="showWorkspaceDetails(workspace)" class="absolute top-5 right-5 bg-white/50 backdrop-blur rounded-md w-8 h-8 flex items-center justify-center"><span class="pi pi-info-circle text-white"></span></button>
                                            <div class="flex flex-row flex-wrap gap-2 items-start self-start">
                                                <div v-for="label in workspace.labels"
                                                     class="flex flex-row gap-2 px-3 py-1 text-cw-rose bg-white text-xs items-center rounded-lg font-medium">
                                                    <span class="">{{ label.label }}</span>
                                                </div>
                                            </div>
                                            <div class="w-full mt-auto">
                                                <div
                                                    class="w-full py-1 text-white rounded-lg text-xs font-medium text-center"
                                                >
                                                    кликните чтобы выбрать
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Бейдж "Выбрано" -->
                                        <div
                                            v-if="selectedWorkspace?.id === workspace.id"
                                            class="absolute bottom-2 left-2 bg-white text-cw-rose px-3 py-1 rounded-lg text-sm z-10"
                                        >
                                            Выбрано
                                        </div>

                                        <!-- Характеристики места -->
                                        <div class="absolute top-2 right-2 flex gap-1">
                    <span
                        v-for="feature in workspace.features"
                        :key="feature"
                        class="bg-rose-500 text-white px-3 py-1 rounded-full text-xs"
                    >
                        {{ feature }}
                    </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ScrollPanel>
                    </div>

                    <div v-if="workspaces.length === 0" class="text-center p-4">
                        На выбранную дату нет доступных рабочих мест
                    </div>
                    <div v-if="workspaceError" class="text-rose-500 font-semibold  text-sm mt-4">
                        Требуется выбрать место
                    </div>
                </template>
                <div v-if="currentStep === 3">
                    <h2 class="font-semibold text-lg mb-4">Выберите время</h2>
                    <div class="font-medium">Выберите время начала</div>

                    <Select @input="handleStartTimeSelect" v-model="selectedStartTime" optionDisabled="disabled" :options="availableSlots" optionLabel="label" placeholder="Выберите время начала" class="w-full md:w-56">
                        <template #value="slotProps">
                            <div v-if="slotProps.value" class="flex items-center">
                                <div>{{ slotProps.value.label }}</div>
                            </div>
                        </template>
                        <template #option="slotProps">
                            <div class="flex flex-row items-center gap-3 justify-between w-full">
                                <div>{{ slotProps.option.label }}</div>
                                <div class="bg-green-100 rounded-md px-2 py-1 text-xs" v-if="slotProps.option.is_available">max {{ slotProps.option.available_until }}</div>
                                <div class="bg-red-100 rounded-md px-2 py-1 text-xs" v-else>недоступно</div>
                            </div>
                        </template>
                    </Select>
                    <Select v-model="selectedEndTime" :options="availableEndTime" optionLabel="label" placeholder="Выберите время окончания" class="w-full md:w-56">
                        <template #value="slotProps">
                            <div v-if="slotProps.value" class="flex items-center">
                                <div>{{ slotProps.value.label }}</div>
                            </div>
                        </template>
                        <template #option="slotProps">
                            <div class="flex flex-row items-center gap-3 justify-between w-full" :disabled="slotProps.option.is_available" :class="{'':slotProps.option.label}">
                                <div>{{ slotProps.option.label }}</div>
                            </div>
                        </template>
                    </Select>
                </div>
                <div v-if="currentStep === 4">
                    <center><div class="font-medium" ref="payment_status">Ожидайте окна оплаты</div></center>
                </div>
                <!-- Навигация -->
                <div v-if="currentStep != 1" class="flex mt-4 items-center justify-between text-cw-rose font-medium">
                    <Button
                        v-if="currentStep > 1 && currentStep < 4"
                        class="flex flex-row gap-2 items-center"
                        @click="prevStep"
                    >
                        <i class="pi pi-arrow-left"></i>
                        <h3>Назад</h3>
                    </Button>
                    <Button
                        v-if="currentStep == 2"
                        class="flex flex-row gap-2 items-center ml-auto"
                        @click="nextStep"
                    >
                        <h3>
                            {{ currentStep === 1 ? 'Далее к выбору места' : 'Далее к выбору времени' }}
                        </h3>
                        <i class="pi pi-arrow-right"></i>
                    </Button>
                    <Button
                        v-if="currentStep === 3"
                        class="flex flex-row gap-2 items-center ml-auto"
                        @click="nextStep"
                    >
                        <h3>Перейти к оплате</h3>
                        <i class="pi pi-arrow-right"></i>
                    </Button>
                </div>
            </div>
        </Modal>
    </template>
    <script>
    import Modal from "@/Components/Modal.vue";
    import DatePicker from 'primevue/datepicker';
    import ScrollPanel from "primevue/scrollpanel";
    import axios from "axios";
    import Select from "primevue/select";
    import Toast from 'primevue/toast';
    import { useToast } from 'primevue/usetoast';

    export default {
        name: 'BookingModal',
        components: {Modal, DatePicker, ScrollPanel, Select, Toast},
        emits: ['close'],
        props:{
            show: {
                required: true,
                type: Boolean
            },
            coworkingOriginal: {
                type: Object,
                default: null,
            },
            workspaceOriginal: {
                type: Object,
                default:null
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
        data(){
            return {
                coworking: null,
                minDate: null,
                workspace: null,
                currentStep: 1,
                selectedWorkspace: null,
                selectedStartTime: null,
                selectedEndTime: null,
                selectedDate: null,
                timeAvailabilityChecked: false,
                isTimeAvailable: false,
                hasEndTimeLimit: false,
                nextBookingTime: null,
                workspaces: [],
                dateError: false,
                workspaceError: false,
                timeError: false,
                availableSlots: [],
                availableEndTime: {},
            }
        },
        mounted() {
            this.coworking = this.coworkingOriginal;
            this.workspace = this.workspaceOriginal;
        },
        computed: {
            modalSize() {
                return this.currentStep === 2 ? '5xl' : 'xl';
            }
        },
        watch:{
            coworkingOriginal(coworking) {
                this.coworking = coworking;
            },
            workspaceOriginal(workspace){
                this.workspace = workspace;
            },
            date() {
                // Сбрасываем ошибку при выборе даты
                this.dateError = false;

            },
            selectedStartTime(newTime) {
                if (newTime && this.selectedWorkspace && this.currentStep === 3) {
                    this.handleStartTimeSelect();
                }
            },
            selectedWorkspace(newWorkspace) {
                if (newWorkspace && this.selectedStartTime && this.currentStep === 3) {
                    this.handleStartTimeSelect();
                }
            },
            currentStep(newStep) {
                if (newStep === 3 && this.selectedStartTime && this.selectedWorkspace) {
                    this.handleStartTimeSelect();
                }
            }
        },
        created() {
            // Устанавливаем минимальную дату как сегодняшний день
            this.minDate = new Date();
            // Сбрасываем время до начала дня
            this.minDate.setHours(0, 0, 0, 0);
        },
        methods: {
            showWorkspaceDetails(workspace){
                //
            },
            async getWorkspaces() {
                try {
                    const response = await axios.get(route('workspaces.index', {
                        coworking: this.coworking.id
                    }));
                    this.workspaces = response.data.data;
                } catch (error) {
                    console.error('Ошибка при загрузке рабочих мест:', error);
                }
            },
            async nextStep() {
                if (this.currentStep === 1) {
                    if (!this.selectedDate) {
                        this.dateError = true;
                        return;
                    }
                    if (this.selectedDate < this.minDate) {
                        this.dateError = true;
                        return;
                    }
                    this.dateError = false;
                    await this.getWorkspaces();
                    this.currentStep++;
                } else if (this.currentStep === 2) {
                    if (!this.selectedWorkspace) {
                        this.workspaceError = true;
                        return;
                    }
                    this.workspaceError = false;
                    axios.get(route('getScheduleForDate', {workspace: this.selectedWorkspace.id, _query:{date: this.selectedDate}}))
                        .then((data) => {
                            this.availableSlots = data.data;
                        });
                    this.currentStep++;
                } else if (this.currentStep === 3) {

                    this.timeError = false;

                    await axios.post(route('createBooking'), {
                        coworking: this.coworking.id,
                        date: new Date(this.selectedDate).toLocaleString(),
                        workspace: this.selectedWorkspace.id,
                        startTime:  this.selectedStartTime.start,
                        endTime:  this.selectedEndTime.datetime,
                        partner: this.coworking.partner_id
                    })
                        .then((data) => {
                            axios.get(route('bookings.pay', {booking: data.data.id}))
                                .then((data) => {
                                    this.pay(data.data);
                                });
                        });



                    this.currentStep++;
                }
            },
            selectWorkspace(workspace) {
                this.selectedWorkspace = workspace;
                this.workspaceError = false;
            },
            prevStep() {
                if (this.currentStep > 1) {
                    this.currentStep--;
                }
            },
            async checkTimeAvailability() {
                if (this.selectedStartTime && this.selectedWorkspace) {
                    await this.handleStartTimeSelect();
                }
            },
            async handleStartTimeSelect() {
                // Критически важная проверка - текущий шаг и наличие необходимых данных
                if (this.currentStep !== 3 || !this.selectedStartTime || !this.selectedWorkspace || !this.selectedDate) {
                    return;
                }

                // Сбрасываем состояние
                this.timeAvailabilityChecked = false;
                this.isTimeAvailable = false;
                this.selectedEndTime = null;

                try {
                    const response = await axios.post(route('workspace.booking', {
                        workspace: this.selectedWorkspace.id
                    }), {
                        start_datetime: this.selectedStartTime.start
                    });

                    console.log('Полный ответ от сервера:', response.data);

                    // Устанавливаем состояние
                    this.timeAvailabilityChecked = true;
                    this.isTimeAvailable = response.data.available;
                    this.hasEndTimeLimit = response.data.hasEndTimeLimit;
                    this.availableEndTime = response.data.timeslots;

                    // Обработка следующего бронирования
                    if (response.data.nextBooking && response.data.nextBooking.start_time) {
                        this.nextBookingTime = new Date(response.data.nextBooking.start_time);
                    } else {
                        this.nextBookingTime = null;
                    }

                    this.timeError = false;

                } catch (error) {
                    console.error('Детальная ошибка:', error.response || error);
                    this.timeAvailabilityChecked = false;
                    this.isTimeAvailable = false;
                }
            },
            formatDateTime(date) {
                if (!date) return '';
                // Форматируем время в формат, который ожидает Carbon
                return date.toLocaleString('en-US', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }).replace(',', '');
            },
            formatTime(date) {
                if (!date) return '';
                return date.toLocaleTimeString('ru-RU', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            },
            pay(tran) {
                const self = this; // Сохраняем контекст
                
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
        border-radius: 1rem !important;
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

    /* Стили для фокуса */
    .p-inputtext:enabled:focus {
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
    }

    /* Стили для темной темы */
    [data-theme='dark'] .p-inputtext,
    .dark .p-inputtext {
        color: black !important;
    }

    /* Стили для самого датапикера */
    .p-datepicker {
        width: 100% !important;
        min-width: 100% !important;
    }
    .p-calendar[timeonly="true"] .p-inputtext {
        width: 100% !important;
        display: block !important;
        padding: 0.5rem !important;
        box-sizing: border-box !important;
        color: black !important;
        border-radius: 1rem !important;
        background-color: rgb(243 244 246) !important;
        border: none !important;
        outline: none !important;
    }

    .p-calendar[timeonly="true"] .p-datepicker-trigger {
        position: absolute !important;
        right: 0 !important;
        height: 100% !important;
        z-index: 1 !important;
        flex-shrink: 0 !important;
    }

    /* Стили для датапикера времени */
    .p-datepicker[timeonly="true"] {
        width: 100% !important;
        min-width: 100% !important;
    }
    </style>
