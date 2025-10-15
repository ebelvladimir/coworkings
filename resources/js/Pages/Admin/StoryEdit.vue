<template>
    <Toast position="bottom-right" group="br">
        <template v-slot:icon></template>
    </Toast>
    <AdminLayout>
        <template v-slot:title>
            {{ editedStory.title && editedStory.title !== '' ? editedStory.title : 'Новая история' }}
        </template>
        <template v-slot:after-header>
            <button class="cw-button" @click="save">Сохранить</button>
        </template>
        <template v-slot:withBackground>
            <div class="flex flex-col gap-3">
                <CWInput v-model="editedStory.title" label="Заголовок"></CWInput>
                <div>
                    <span class="text-xs ml-0.5 text-neutral-500 font-medium">Контент</span>
                    <div ref="editorElement">
                        <ckeditor v-if="isLayoutReady" v-model="config.initialData" :editor="editor" :config="config"/>
                    </div>
                </div>
                <div v-if="isCreate">
                    <span class="text-xs ml-0.5 text-cw-rose font-medium">Возможность добавить изображение будет доступна после сохранения истории</span>
                </div>
                <div v-if="!isCreate" class="flex flex-col">
                    <span class="text-xs ml-0.5 text-neutral-500 font-medium">Оформление</span>
                    <img src="" alt="">
                    <StoryUploader :files="[story.story ?? null]" autoupload route-name="lk.admin.story.addFile"
                                   :route-parameters="{story:this.story.id}"></StoryUploader>
                </div>
            </div>
        </template>
    </AdminLayout>
</template>

<script>
import Toast from "primevue/toast";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import CWInput from "@/Components/Desktop/CWInput.vue";
import {
    ClassicEditor,
    AccessibilityHelp,
    Autoformat,
    Autosave,
    Bold,
    Essentials,
    Heading,
    Italic,
    List,
    Paragraph,
    PasteFromOffice,
    SelectAll,
    TextTransformation,
    Underline,
    Undo
} from 'ckeditor5';
import translations from 'ckeditor5/translations/ru.js';
import 'ckeditor5/ckeditor5.css';
import CoverUploader from "@/Components/CoverUploader.vue";
import CardUploader from "@/Components/CardUploader.vue";
import StoryUploader from "@/Components/StoryUploader.vue";

export default {
    name: 'StoryEdit',
    components: {StoryUploader, CardUploader, CoverUploader, CWInput, AdminLayout, Toast},
    props: {
        story: {
            type: Object,
            default: {
                title: '',
                content: '',
            }
        }
    },
    data() {
        return {
            editedStory: {},
            isCreate: true,

            isLayoutReady: false,
            config: null, // CKEditor needs the DOM tree before calculating the configuration.
            editor: ClassicEditor
        }
    },
    mounted() {
        console.log(this.story)
        console.log(this.story.story)
        if (this.story.id) this.isCreate = false;
        this.editedStory = this.story;

        this.config = {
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
                    'bulletedList',
                    'numberedList'
                ],
                shouldNotGroupWhenFull: false
            },
            plugins: [
                AccessibilityHelp,
                Autoformat,
                Autosave,
                Bold,
                Essentials,
                Heading,
                Italic,
                List,
                Paragraph,
                PasteFromOffice,
                SelectAll,
                TextTransformation,
                Underline,
                Undo
            ],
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
            language: 'ru',
            initialData: this.editedStory.content ?? '',
            placeholder: 'Место для вашего контента',
            translations: [translations]
        };

        this.isLayoutReady = true;
    },
    methods: {
        save() {
            if (this.isCreate) {
                this.editedStory.content = this.config.initialData
                axios.post(route('lk.admin.story.store'), this.editedStory)
                    .then((data) => {
                        this.$toast.add({
                            severity: 'contrast',
                            group: 'br',
                            summary: 'Успешно сохранено',
                            detail: 'Новая история создана',
                            life: 3000
                        });
                        setTimeout(
                            window.location.replace(route('lk.admin.story.edit', {
                                story: data.data.id
                            }))
                            , 3000)
                    });
            } else {
                this.editedStory._method = 'PUT';
                axios.post(route('lk.admin.story.update', {
                    story: this.editedStory.id, new_content: this.config.initialData
                }), this.editedStory)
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
        }
    }
}
</script>

<style scoped>

</style>
