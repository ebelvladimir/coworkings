<template>
    <div>
        <div
            :class="[
        baseClass,
        { 'animate-pulse': isUploading },
        dragoverClass && dragOver ? dragoverClass : '',
        !hasOpenExplorerLink && 'cursor-pointer'
      ]"
            @dragover.prevent="handleDragOver"
            @dragleave.prevent="handleDragLeave"
            @drop.prevent="handleDrop"
            @click="handleClick"
        >
            <slot>{{ defaultSlotText }}</slot>
        </div>
        <input type="file" ref="fileInput" multiple class="hidden" @change="handleFileChange" />
        <div v-if="showFiles" class="mt-4 grid grid-cols-7 gap-3">
            <div v-for="file in uploadedFiles" :key="file.id" class="w-full group aspect-square flex items-center rounded-2xl overflow-hidden relative">
                <div class="flex items-start opacity-0 group-hover:opacity-100 duration-200 p-4 z-10 top-0 left-0 w-full h-full flex-row gap-1 text-white bg-black/20">
                    <div class="flex flex-row gap-3 items-center w-full justify-between">
                        <button @click="toggleType(file)" class="pi pi-star-fill text-cw-rose" v-if="file.pivot.type === 'cover'"></button>
                        <button @click="toggleType(file)" class="pi pi-star text-white" v-else></button>
                        <button @click="deleteFile(file)" class="pi pi-trash p-1 bg-white/50 hover:bg-white/80 duration-200 text-cw-rose backdrop-blur rounded"></button>
                    </div>
                </div>
                <div class="w-full h-full absolute top-0 left-0 z-0">
                    <img :src="file.url" :alt="file.name" class="w-full h-full object-cover" />
                </div>
            </div>
            <div v-for="file in fileList" :key="file.name" class="w-full aspect-square flex items-center rounded-2xl overflow-hidden relative">
                <div class="flex items-center justify-center p-4 z-10 top-0 left-0 w-full h-full flex-col gap-1 text-white bg-black/20">
                    <div class="pi pi-spin pi-spinner"></div>
                    <div class="text-xs text-center">Загружаем файл</div>
                </div>
                <div class="w-full h-full absolute top-0 left-0 z-0 bg-gray-300">
                    <img v-if="filePreviewUrls[file.name]" :src="filePreviewUrls[file.name]" :alt="file.name" class="w-full h-full object-cover" />
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import {Link} from "@inertiajs/vue3";

export default {
    name: 'CWFileUploader',
    components:[Link],
    props: {
        routeName: {
            type: String,
            required: true
        },
        routeParameters: {
            type: Object,
            default: {}
        },
        baseClass: {
            type: String,
            default: 'block p-10 border-2 border-dashed border-gray-400'
        },
        dragoverClass: {
            type: String,
            default: 'bg-blue-100'
        },
        defaultSlotText: {
            type: String,
            default: 'Перетащите сюда файлы для загрузки'
        },
        uploadedFiles: {
            type: Array,
            default: [],
        },
        files: {
            type: Array,
            default: () => []
        },
        autoupload: {
            type: Boolean,
            default: false
        },
        showFiles: {
            type: Boolean,
            default: false
        }
    },
    data() {
        return {
            dragOver: false,
            isUploading: false,
            fileList: this.files,
            filePreviewUrls: {},
            hasOpenExplorerLink: false,
        };
    },
    mounted() {
        this.checkOpenExplorerLink();
    },
    emits:['fileUploaded'],
    watch: {
        files(newFiles) {
            this.fileList = newFiles;
            this.generateFilePreviews(newFiles);
        }
    },
    methods: {
        handleClick(event) {
            const anchorTag = event.target.closest('a[href="openExplorer"]');
            if (anchorTag) {
                event.preventDefault();
                this.$refs.fileInput.click();
            } else if (!this.hasOpenExplorerLink) {
                this.openFileDialog();
            }
        },
        openFileDialog() {
            this.$refs.fileInput.click();
        },
        handleFileChange(event) {
            const newFiles = Array.from(event.target.files);
            this.fileList = this.fileList.concat(newFiles);
            this.$emit('filesListUpdated', this.fileList);
            this.generateFilePreviews(newFiles);
            if (this.autoupload) {
                this.uploadFiles(newFiles);
            }
        },
        handleDragOver() {
            this.dragOver = true;
        },
        handleDragLeave() {
            this.dragOver = false;
        },
        async handleDrop(event) {
            this.dragOver = false;
            const newFiles = Array.from(event.dataTransfer.files);
            this.fileList = this.fileList.concat(newFiles);
            this.$emit('filesListUpdated', this.fileList);
            this.generateFilePreviews(newFiles);
            if (this.autoupload) {
                await this.uploadFiles(newFiles);
            }
        },
        async uploadFiles(files) {
            this.isUploading = true;
            let self = this;
            try {
                for (const file of files) {
                    const formData = new FormData();
                    formData.append('file', file);

                    await axios.post(route(this.routeName, this.routeParameters), formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    }).then(() => {
                        self.$emit('fileUploaded');
                        self.removeFile(file);
                    });
                }
            } catch (error) {
                console.error("Error uploading file(s)", error);
            } finally {
                this.isUploading = false;
            }
        },
        removeFile(file) {
            // Удаляем файл из fileList
            this.fileList = this.fileList.filter(f => f.name !== file.name);
            // Удаляем превью файла
            delete this.filePreviewUrls[file.name];
        },
        generateFilePreviews(files) {
            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.filePreviewUrls[file.name] = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        },
        checkOpenExplorerLink() {
            // // Проверяем наличие ссылки с атрибутом href="openExplorer" в слоте
            // this.hasOpenExplorerLink = this.$slots.default().some(node => {
            //     return node.elm && node.elm.getAttribute && node.elm.getAttribute('href') === 'openExplorer';
            // });
        },
        toggleType(file){
            axios.post(route('lk.admin.workspaces.toggleFileType', Object.assign({}, this.routeParameters, {file: file.id})))
                .then(() => {
                    this.$emit('fileUploaded');
                });
        },
        deleteFile(file){
            axios.post(route('lk.admin.workspaces.deleteFile', Object.assign({}, this.routeParameters, {file: file.id})))
                .then(() => {
                    this.$emit('fileUploaded');
                });
        }
    },
};
</script>

<style scoped>
.hidden {
    display: none;
}
</style>
