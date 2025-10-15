<template>
    <button :class="[
        baseClass,
        { 'animate-pulse': isUploading },
        dragoverClass && dragOver ? dragoverClass : '',
        !hasOpenExplorerLink && 'cursor-pointer'
        ]"
            @dragover.prevent="handleDragOver"
            @dragleave.prevent="handleDragLeave"
            @drop.prevent="handleDrop"
            @click="handleClick">
        <div class="absolute p-6 w-full h-full top-0 left-0 z-10 flex flex-col gap-1 items-center justify-center" :class="{'bg-black/60':fileList[0]}">
            <input type="file" ref="fileInput" class="hidden" @change="handleFileChange" />
            <div class="text-3xl pi pi-upload  group-hover:text-gray-400 duration-300" :class="{'text-white':fileList[0], 'text-gray-300': !fileList[0]}"></div>
            <div class="font-medium text-md leading-tight" :class="{'text-white':fileList[0], 'text-gray-600': !fileList[0]}">Карточка коворкинга</div>
            <div class="text-xs" :class="{'text-white':fileList[0], 'text-gray-500': !fileList[0]}">перетащите файл 800x560 или нажмите чтобы загрузить</div>
        </div>
        <img v-if="fileList[0]" :src="fileList[0].url" :alt="fileList[0].name" class="object-cover h-full w-full absolute top-0 left-0 z-0" />
    </button>
</template>

<script>

export default {
    name: 'CardUploader',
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
            default: 'group bg-gray-50 hover:bg-gray-100 duration-300 relative h-80 w-56 rounded-2xl overflow-hidden'
        },
        dragoverClass: {
            type: String,
            default: 'bg-blue-100 border border-cw-rose border-dashed'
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
            fileList: [],
            filePreviewUrls: {},
            hasOpenExplorerLink: false,
        };
    },
    mounted() {
        console.log(this.files);
        this.fileList = this.files;
        //this.checkOpenExplorerLink();
    },
    emits:['fileUploaded', 'filesListUpdated'],
    watch: {
        //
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
            //this.fileList = this.fileList.concat(newFiles);
            this.$emit('filesListUpdated', this.fileList);
            //this.generateFilePreviews(newFiles);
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
            //this.fileList = this.fileList.concat(newFiles);
            this.$emit('filesListUpdated', this.fileList);
            //this.generateFilePreviews(newFiles);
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
                    formData.append('type', 'card');
                    formData.append('file', file);

                    await axios.post(route(this.routeName, this.routeParameters), formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    }).then((data) => {
                        self.$emit('fileUploaded')
                        self.fileList = [data.data];
                    });
                }
            } catch (error) {
                console.error("Error uploading file(s)", error);
            } finally {
                this.isUploading = false;
            }
        },
        generateFilePreviews(files) {
            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.$set(this.filePreviewUrls, file.name, e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });
        },
        checkOpenExplorerLink() {
            // Проверяем наличие ссылки с атрибутом href="openExplorer" в слоте
            this.hasOpenExplorerLink = this.$slots.default().some(node => {
                return node.elm && node.elm.getAttribute && node.elm.getAttribute('href') === 'openExplorer';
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
