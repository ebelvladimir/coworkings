<template>
    <div class="mx-0 overflow-hidden mt-auto">
        <div class="flex flex-col gap-3 justify-between rounded-t-3xl pt-5 px-6 pb-8 text-white"
             style="background-color: #464646">
            <div>
                <a href="/components"><img src="/logo-white.svg" class="h-7"></a>
            </div>
            <div class="flex flex-col w-2/4 gap-3 text-sm font-semibold my-5">
                <a class="leading-5" :href="item.url" v-for="item in menu.footer">{{item.label}}</a>
            </div>
            <div>
                <div class="">
                    <h1 class="text-xs font-medium">ООО КОВОРКИНГИ МОСКВЫ</h1>
                </div>
                <div class="flex flex-col md:flex-row justify-between md:items-end md:gap-1 gap-5">
                    <div class="flex flex-col gap-2 text-xs font-extralight">
                        <p class="">ИНН 8294902983240</p>
                        <p class="">ОГРН 09238409234803922</p>
                    </div>
                    <div class="flex flex-row gap-3">
                        <div>
                            <img class="h-[34px]" src="/phone-icon.svg" alt="">
                        </div>
                        <div class="flex flex-col">
                            <p class="text-[17px] font-medium">8 800 000 00 01</p>
                            <p class="text-[9px] font-extralight">техническая поддержка</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

import menu from "@/Pages/Site/WebsiteMenu.js";

export default {
    name: 'Footer',
    computed: {
        menu() {
            return menu
        }
    },
}
</script>

<style lang="scss" scoped>

</style>
