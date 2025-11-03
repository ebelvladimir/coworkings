<template>
    <div class="grid grid-cols-3 gap-5">
        <div v-if="!isLoading" v-for="ws in workspaces" class="rounded-2xl bg-gray-100 w-full overflow-hidden flex flex-col h-64 group relative">
            <!-- Кнопка удаления -->
            <button 
                @click="deleteWorkspace(ws)" 
                class="absolute top-3 right-3 p-2 bg-white/80 hover:bg-white rounded-full opacity-0 group-hover:opacity-100 duration-200 z-10"
                v-tooltip.bottom="'Удалить рабочее место'"
            >
                <i class="pi pi-trash text-red-500 text-sm"></i>
            </button>
            
            <div class="h-4/6 w-full bg-gray-300 overflow-hidden">
                <img v-if="ws.cover && ws.cover[0] && ws.cover[0].url" class="object-cover w-full h-full" :src="ws.cover[0].url">
            </div>
            <div class="p-4 flex flex-row gap-2 items-center justify-between">
                <div class="flex flex-col gap-1 truncate">
                    <div class="text-lg font-semibold">{{ws.name}}</div>
                </div>
                <button @click="editWorkspace(ws)" class="pi pi-pencil"></button>
            </div>
        </div>
        
        <div v-if="isLoading" v-for="n in 2" class="rounded-2xl bg-gray-100 w-full overflow-hidden flex flex-col h-64">
            <div class="h-4/6 w-full bg-gray-300 animate-pulse"></div>
            <div class="p-4 flex flex-row gap-2 items-center justify-between">
                <div class="flex flex-col gap-1 truncate grow">
                    <div class="flex flex-row items-center gap-3 grow">
                        <div class="text-lg bg-gray-300 animate-pulse w-1/4 rounded-lg h-7"></div>
                        <div class="text-lg bg-gray-300 animate-pulse w-1/2 rounded-lg h-7"></div>
                    </div>
                </div>
                <button class="pi pi-pencil opacity-30 shrink-0"></button>
            </div>
        </div>
        
        <button @click="createWorkspace" class="w-full h-64 rounded-2xl bg-gray-100 overflow-hidden flex items-center justify-center flex-col gap-3 hover:bg-gray-200 duration-300 group p-4">
            <div class="pi pi-plus text-3xl text-gray-700 group-hover:text-gray-800 duration-300"></div>
            <div class="group-hover:text-gray-800 duration-300 text-sm font-medium">Добавить рабочее место</div>
        </button>
    </div>
    
    <WorkspaceModal @close="workspaceModal = false" :partner-id="partnerId" :coworking-id="coworkingId" :show="workspaceModal" :workspace="editableWorkspace"/>
</template>

<script>
import WorkspaceModal from "@/Pages/Admin/WorkspaceModal.vue";

export default {
  name: 'WorkspacesIndex',
  components: {WorkspaceModal},
  props: {
    coworkingId:Number,
    partnerId:Number,
  },
  data(){
    return {
      workspaceModal: false,
      editableWorkspace:{},
      workspaces:[],
      isLoading:false,
    }
  },
  methods: {
    createWorkspace(){
      this.workspaceModal = true;
      this.editableWorkspace = {};
    },
    editWorkspace(workspace){
      this.workspaceModal = true;
      this.editableWorkspace = workspace;
    },
    deleteWorkspace(workspace) {
        if (!confirm(`Вы уверены, что хотите удалить рабочее место "${workspace.name}"?`)) {
            return;
        }
        
        let params = {
            partner: this.partnerId,
            coworking: this.coworkingId,
            workspace: workspace.id
        };
        
        // Используем POST вместо DELETE
        axios.post(route('lk.admin.workspaces.destroy', params))
            .then((response) => {
                this.$toast.add({ 
                    severity: 'contrast', 
                    group: 'br', 
                    summary: 'Успешно удалено', 
                    detail: response.data.message || `Рабочее место "${workspace.name}" удалено`, 
                    life: 3000 
                });
                
                // Удаляем из локального массива
                this.workspaces = this.workspaces.filter(ws => ws.id !== workspace.id);
            })
            .catch((err) => {
                this.$toast.add({ 
                    severity: 'danger', 
                    group: 'br', 
                    summary: 'Ошибка при удалении', 
                    detail: err.response?.data?.message || 'Произошла ошибка', 
                    life: 3000 
                });
                console.log(err)
            });
    },
    getWorkspaces(){
      this.isLoading = true;
      let params = {
        partner: this.partnerId,
        coworking: this.coworkingId
      };
      
      axios.get(route('lk.admin.workspaces.index', params))
        .then((data) => {
          this.workspaces = data.data;
        })
        .catch((err) => {
          this.$toast.add({ 
            severity: 'danger', 
            group: 'br', 
            summary: 'Ошибка при загрузке', 
            detail: err.response?.data?.errors || 'Произошла ошибка', 
            life: 3000 
          });
        })
        .finally(() => {
          this.isLoading = false;
        });
    }
  },
  mounted() {
    this.getWorkspaces();
  }
}
</script>