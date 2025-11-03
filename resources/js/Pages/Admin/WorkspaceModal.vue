<template>
  <div>
    <Modal max-width="5xl" @close="$emit('close')" :show="show" closeable>
        <div class="p-8 flex flex-col gap-4 h-[70vh]">
            <div class="flex flex-row justify-between items-center">
                <h2 class="text-lg font-semibold">Рабочее место</h2>
                <button 
                    @click="$emit('close')" 
                    class="p-2 rounded-full hover:bg-gray-100 duration-200"
                    v-tooltip.bottom="'Закрыть'"
                >
                    <i class="pi pi-times text-gray-500"></i>
                </button>
            </div>
            <div class="flex flex-row gap-3">
                <button :disabled="!editableModel.id" v-tooltip.bottom="!editableModel.id && index !== activeTab ? 'Станет доступным после сохранения' : ''" @click="activeTab = index; tab.onClick()"  v-for="(tab, index) in tabs" :class="{'text-white bg-cw-rose':index === activeTab, 'text-gray-800 bg-gray-200 hover:bg-gray-300 disabled:opacity-30':index !== activeTab}" class="px-3 py-1 text-sm rounded-full font-semibold duration-200">{{tab.label}}</button>
            </div>
            <div class="grow">
                <ScrollPanel class="h-full">
                    <div class="flex flex-col gap-4 h-full">
                        <template v-if="activeTab === 0">
                            <Transition
                                enter-from-class="opacity-0"
                                enter-active-class="duration-200"
                                enter-to-class="opacity-100"
                            >
                                <div class="flex flex-col gap-1 p-5 rounded-2xl bg-red-100"
                                     v-if="Object.keys(errors).length > 0">
                                    <h3 class="font-semibold flex flex-row gap-2 items-center mb-2">
                                        <div class="pi pi-exclamation-triangle text-red-500"></div>
                                        Ошибки
                                    </h3>
                                    <div class="flex flex-col gap-2 text-xs">
                                        <div v-for="error in errors" class="flex flex-row flex-wrap gap-2"><span
                                            v-for="value in error">{{ value }}</span></div>
                                    </div>
                                </div>
                            </Transition>
                            <CWInput v-model="editableModel.name" label="Название места"></CWInput>
                            <CWTextarea v-model="editableModel.description" label="Описание места"></CWTextarea>
                        </template>
                        <template v-if="activeTab === 1">
                            <div class="flex flex-col gap-3 divide-y">
                                <div class="flex flex-row gap-4 py-5" v-for="property in properties">
                                    <div class="w-1/2 flex flex-col gap-2">
                                        <h3 class="font-semibold text-md">{{property.name}}</h3>
                                        <p class="text-sm text-gray-500" v-if="property.property.description">{{property.property.description}}</p>
                                    </div>
                                    <div class="w-1/2">
                                        <Select v-if="property.property.type === 'select'" v-model="property.value" :options="JSON.parse(property.property.variants).select" class="w-full h-min" />
                                        <CWInput v-if="property.property.type === 'text'" v-model="property.value"></CWInput>
                                        <SelectButton v-if="property.property.type === 'boolean'" v-model="property.value" :options="JSON.parse(property.property.variants).boolean" />
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template v-if="activeTab === 2">
                            <p class="text-sm text-gray-500">Выберите тарифы которые будут применяться для этого рабочего места</p>
                            <Listbox v-model="editableModel.tariffsIds" :options="tariffs" option-value="id" class="w-full md:w-72" multiple filter checkmark listStyle="max-height:250px">
                                <template #option="slotProps">
                                    <div class="flex flex-col gap-1 w-full ml-2">
                                        <div class="text-sm font-medium">{{ slotProps.option.name }}</div>
                                        <div class="w-full text-gray-500 text-xs flex flex-row justify-between gap-3">
                            <span :class="{'text-white':slotProps.selected}" class="text-cw-rose">{{ slotProps.option.price.slice(0, -3) }} ₽ /
                                    {{ slotProps.option.minutes_formated }}</span>
                                            <span :class="{'text-gray-100':slotProps.selected}" v-if="!slotProps.option.coworking_id">Тариф партнёра</span>
                                        </div>
                                    </div>
                                </template>
                            </Listbox>
                        </template>
                        <template v-if="activeTab === 3">
                            <div class="flex flex-row gap-5 h-full">
                                <div v-if="0" class="w-1/3 h-56 rounded-2xl relative bg-gray-100 overflow-hidden">
                                    <div class="absolute top-0 left-0 w-full h-full">

                                    </div>
                                    <img src="#">
                                </div>
                                <CWFileUploader class="rounded-3xl bg-gray-100 border-transparent w-full h-full" route-name="lk.admin.addFile" :route-parameters="{partner: partnerId, coworking: coworkingId, workspace: workspace.id}" autoupload multiple show-files :uploaded-files="files" @fileUploaded="getFiles" base-class="rounded-xl bg-white h-1/3 hover:bg-gray-50 duration-300 flex items-center justify-center text-sm font-semibold text-gray-600"/>
                            </div>
                        </template>
                    </div>
                </ScrollPanel>
            </div>
            <button @click="save" class="cw-button shrink-0">Сохранить</button>
        </div>
    </Modal>
  </div>
</template>
<script>
import Modal from "@/Components/Modal.vue"
import CWInput from "@/Components/Desktop/CWInput.vue";
import CWTextarea from "@/Components/Desktop/CWTextarea.vue";
import Listbox from "primevue/listbox";
import Select from "primevue/select";
import SelectButton from "primevue/selectbutton";
import CWFileUploader from "@/Pages/Admin/CWFileUploader.vue";
import ScrollPanel from "primevue/scrollpanel";

export default {
  name: 'WorkspaceModal',
  components: {CWFileUploader, CWTextarea, CWInput, Modal, Listbox, Select, SelectButton, ScrollPanel},
    emits:['close'],
  props: {
    show: {
        default:false,
        type: Boolean,
        required:true
    },
    workspace:{
        default: {
            name:'',
            description:'',
            tariffsIds:[],
        },
        type: Object
    },
      partnerId:{
        type:Number,
      },
      coworkingId:{
        type:Number,
      }
  },
    updated() {
      this.activeTab = 0;
      this.editableModel = this.workspace;
    },
    data(){
      return {
          editableModel:{},
          errors:{},
          activeTab:0,
          tariffs:[],
          properties:{},
          files:[],
          tabs:[
              {
                  label:'Основные сведения',
              },
              {
                  label:'Дополнительные сведения',
                  onClick: () => {
                      this.getProperties();
                  }
              },
              {
                  label:'Тарифы',
                  onClick: () => {
                      this.getTariffs();
                  }
              },
              {
                  label:'Фото',
                  onClick: () => {
                      this.getFiles();
                  }
              }

          ],
      }
    },
    methods:{
      getFiles(){
          axios.get(route('lk.admin.workspaces.getFiles', {partner: this.partnerId, coworking: this.coworkingId, workspace: this.workspace.id}))
              .then((data) => {
                  this.files = data.data;
              })
      },
      getTariffs(){
          axios.get(route('lk.admin.tariffs.index', {coworking: this.coworkingId, partner:this.partnerId}))
              .then((data) => {
                  this.tariffs = data.data;
              })
      },
      getProperties(){
          axios.get(route('lk.admin.getProperties', {coworking: this.coworkingId, partner:this.partnerId, workspace: this.workspace.id}))
              .then((data) => {
                  this.properties = data.data;
              })
      },
      save(){
        this.editableModel.properties = this.properties;
        let url;
        let params = {
            partner: this.partnerId,
            coworking: this.coworkingId,
            workspace: this.workspace.id ?? null
        };
        if(this.editableModel.id){
            url = route('lk.admin.workspaces.update', params);
            this.editableModel._method = 'PATCH';
        }else{
            url = route('lk.admin.workspaces.store', params);
        }
        axios.post(url, this.editableModel)
            .then(() => {
                this.$toast.add({ severity: 'contrast', group: 'br', summary: 'Успешно сохранено', detail: '', life: 3000 });
                this.$emit('close');
                if (!this.editableModel.id){
                    setTimeout(() => {
                        window.location.reload();
                    }, 500)
                }
            })
            .catch((err) => {
                this.errors = err.response.data.errors;
            });
      }
    }
}
</script>
