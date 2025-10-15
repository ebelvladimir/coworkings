<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import CWTextarea from "@/Components/Desktop/CWTextarea.vue";
import InputLabel from "@/Components/InputLabel.vue";
import Toast from "primevue/toast";
import {
    ClassicEditor,
    AccessibilityHelp,
    Autoformat,
    AutoImage,
    Autosave,
    BlockQuote,
    BlockToolbar,
    Bold,
    CloudServices,
    Essentials,
    Heading,
    ImageBlock,
    ImageCaption,
    ImageInline,
    ImageInsert,
    ImageInsertViaUrl,
    ImageResize,
    ImageStyle,
    ImageTextAlternative,
    ImageToolbar,
    ImageUpload,
    Indent,
    IndentBlock,
    Italic,
    Link,
    LinkImage,
    List,
    ListProperties,
    MediaEmbed,
    Paragraph,
    PasteFromOffice,
    SelectAll,
    SimpleUploadAdapter,
    Table,
    TableCaption,
    TableCellProperties,
    TableColumnResize,
    TableProperties,
    TableToolbar,
    TextTransformation,
    TodoList,
    Underline,
    Undo
} from 'ckeditor5';

import translations from 'ckeditor5/translations/ru.js';

import 'ckeditor5/ckeditor5.css';
import Select from "primevue/select";

export default {
    name: "ResourceEdit",
    components: {
        InputLabel,
        CWTextarea,
        CWInput,
        AdminLayout,
        Toast,
        Select
    },
    props: {
        resource: {
            type: Object,
            default: {
                title: '',
                content: null,
                description: '',
                keywords: '',
                route: '',
                author_id: '',
                content_page_category_id: ''
            }
        },
        categories: {
            type: Object
        }
    },
    data() {
        return {
            editedResource: {},
            isCreate: true,

            isLayoutReady: false,
            config: null, // CKEditor needs the DOM tree before calculating the configuration.
            editor: ClassicEditor
        }
    },
    mounted() {
        if (this.resource.id) this.isCreate = false;
        this.editedResource = this.resource;

        this.config = {
            height: '25em',
            simpleUpload: {
                uploadUrl: route('lk.admin.resource.addFile', {resource: this.editedResource}),
                headers: {
                    'X-CSRF-TOKEN': this.$page.props.csrf_token,
                }
            },
            mediaEmbed: {
                previewsInData: true,
            },
            toolbar: {
                items: [
                    'undo',
                    'redo',
                    '|',
                    'heading',
                    '|',
                    'bold',
                    'italic',
                    'underline',
                    '|',
                    'link',
                    'insertImage',
                    'mediaEmbed',
                    'insertTable',
                    'blockQuote',
                    '|',
                    'bulletedList',
                    'numberedList',
                    'todoList',
                    'outdent',
                    'indent'
                ],
                shouldNotGroupWhenFull: false
            },
            plugins: [
                AccessibilityHelp,
                Autoformat,
                AutoImage,
                Autosave,
                BlockQuote,
                BlockToolbar,
                Bold,
                CloudServices,
                Essentials,
                Heading,
                ImageBlock,
                ImageCaption,
                ImageInline,
                ImageInsert,
                ImageInsertViaUrl,
                ImageResize,
                ImageStyle,
                ImageTextAlternative,
                ImageToolbar,
                ImageUpload,
                Indent,
                IndentBlock,
                Italic,
                Link,
                LinkImage,
                List,
                ListProperties,
                MediaEmbed,
                Paragraph,
                PasteFromOffice,
                SelectAll,
                SimpleUploadAdapter,
                Table,
                TableCaption,
                TableCellProperties,
                TableColumnResize,
                TableProperties,
                TableToolbar,
                TextTransformation,
                TodoList,
                Underline,
                Undo
            ],
            blockToolbar: ['bold', 'italic', '|', 'link', 'insertImage', 'insertTable', '|', 'bulletedList', 'numberedList', 'outdent', 'indent'],
            heading: {
                options: [
                    {
                        model: 'paragraph',
                        title: 'Paragraph',
                        class: 'ck-heading_paragraph'
                    },
                    {
                        model: 'heading1',
                        view: 'h1',
                        title: 'Heading 1',
                        class: 'ck-heading_heading1'
                    },
                    {
                        model: 'heading2',
                        view: 'h2',
                        title: 'Heading 2',
                        class: 'ck-heading_heading2'
                    },
                    {
                        model: 'heading3',
                        view: 'h3',
                        title: 'Heading 3',
                        class: 'ck-heading_heading3'
                    },
                    {
                        model: 'heading4',
                        view: 'h4',
                        title: 'Heading 4',
                        class: 'ck-heading_heading4'
                    },
                    {
                        model: 'heading5',
                        view: 'h5',
                        title: 'Heading 5',
                        class: 'ck-heading_heading5'
                    },
                    {
                        model: 'heading6',
                        view: 'h6',
                        title: 'Heading 6',
                        class: 'ck-heading_heading6'
                    }
                ]
            },
            image: {
                toolbar: [
                    'toggleImageCaption',
                    'imageTextAlternative',
                    '|',
                    'imageStyle:inline',
                    'imageStyle:wrapText',
                    'imageStyle:breakText',
                    '|',
                    'resizeImage'
                ]
            },
            initialData: this.editedResource.content??'',
            language: 'ru',
            link: {
                addTargetToExternalLinks: true,
                defaultProtocol: 'https://',
                decorators: {
                    toggleDownloadable: {
                        mode: 'manual',
                        label: 'Downloadable',
                        attributes: {
                            download: 'file'
                        }
                    }
                }
            },
            list: {
                properties: {
                    styles: true,
                    startIndex: true,
                    reversed: true
                }
            },
            placeholder: 'Место для вашего контента',
            table: {
                contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties', 'tableCellProperties']
            },
            translations: [translations]
        };

        this.isLayoutReady = true;
    },

    methods: {
        save() {
            if (this.isCreate) {
                this.editedResource.content = this.config.initialData
                axios.post(route('lk.admin.resource.store'), this.editedResource)
                    .then((data) => {
                        this.$toast.add({
                            severity: 'contrast',
                            group: 'br',
                            summary: 'Успешно сохранено',
                            detail: 'Новая страница создана',
                            life: 3000
                        });
                        setTimeout(() => {
                            window.location.replace(route('lk.admin.resource.edit', {
                                resource: data.data.id
                            }))
                        }, 3000)
                    });
            } else {
                this.editedResource._method = 'PUT';
                axios.post(route('lk.admin.resource.update', {
                    resource: this.editedResource.id, new_content: this.config.initialData
                }), this.editedResource)
                    .then(() => {
                        this.$toast.add({
                            severity: 'contrast',
                            group: 'br',
                            summary: 'Успешно сохранено',
                            detail: 'Сохранили все изменения',
                            life: 3000
                        });
                    })
            }
        },
    }
    ,
}
</script>
<template>
    <Toast position="bottom-right" group="br">
        <template v-slot:icon></template>
    </Toast>
    <AdminLayout>
        <template v-slot:title>
            {{ editedResource.title && editedResource.title != '' ? editedResource.title : 'Новый ресурс' }}
        </template>
        <template v-slot:after-header>
            <button class="cw-button" @click="save">Сохранить</button>
        </template>
        <template v-slot:withBackground>
            <div class="flex flex-col gap-3">
                <div class="flex flex-col ">
                    <input-label class="" for="#select">Категория</input-label>
                    <Select v-model="editedResource.content_page_category_id"
                            :options="categories" optionValue="id" optionLabel="name" placeholder="Выберите категорию" class="w-full"/>
                </div>
                <CWInput v-model="editedResource.title" label="Заголовок"></CWInput>
                <CWTextarea v-model="editedResource.description" label="Описание"/>
                <span class="text-xs ml-0.5 text-neutral-500 font-medium">Контент</span>
                <div ref="editorElement">
                    <ckeditor v-if="isLayoutReady" v-model="config.initialData" :editor="editor" :config="config"/>
                </div>
            </div>
        </template>
    </AdminLayout>
</template>

<style  scoped>

</style>
