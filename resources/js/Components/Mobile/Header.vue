<template>
    <Transition enter-active-class="duration-300 ease-out"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="duration-300 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0">
        <div
            v-show="showMobileMenu"
            class="fixed top-0 left-0 w-full h-full bg-black bg-opacity-20 z-40"
            @close="showMobileMenu = false">

        </div>
    </Transition>
    <Transition
        enter-active-class="duration-300 ease-out"
        enter-from-class="-translate-y-full opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="duration-300 ease-in"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="-translate-y-full opacity-0"
    >
    <div v-if="showMobileMenu" class="fixed top-0 left-0 w-full z-50 ease-out duration-300">
        <MobileMenu :show="showMobileMenu" @close="showMobileMenu = false"/>
    </div>
    </Transition>
    <div>
        <div class="w-11/12 mx-auto px-2 relative overflow-hidden">
            <div class="flex flex-row gap-3 justify-between items-center">
                <a href="/components"><img src="/logo.svg" class="h-7"></a>
                <div class="flex gap-2">
                    <div class="flex bg-white rounded-full p-3"><img class="w-5 h-5" src="/search-icon.svg" alt=""></div>
                    <div class="flex bg-white rounded-full p-3">
                        <button @click="showMobileMenu = true">
                        <img class="w-5 h-5" src="/burger-menu-icon.svg" alt="">
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

import {data} from "autoprefixer";
import AddAdminRole from "@/Components/Desktop/AddAdminRole.vue";
import MobileMenu from "@/Pages/Site/Mobile/MobileMenu.vue";
import Modal from "@/Components/Modal.vue";

export default {
    name: 'Header',
    components: {Modal, AddAdminRole,MobileMenu},
    data(){
        return{
            showMobileMenu: false
        }

    },
    methods(){

    }
}

</script>

<style lang="scss" scoped>

</style>
