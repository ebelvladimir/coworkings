<template>
  <Link :href="route('lk.admin.partners.edit', {partner: this.partner.id})" class="bg-white rounded-2xl w-full h-full p-6 flex flex-col gap-6 group">
    <div class="flex items-center flex-row gap-4">
      <div class="rounded-full h-16 aspect-square bg-gray-200 flex flex-col items-center justify-center">
        <div class="pi pi-briefcase text-2xl text-gray-500"></div>
      </div>
      <h2 class="text-lg font-semibold group-hover:text-cw-rose duration-300">{{partner.name}}</h2>
    </div>
    <div class="flex flex-row flex-wrap gap-2">
      <div class="px-3 py-1 rounded-full text-white text-xs bg-cw-rose">3 коворкинга</div>
      <div class="px-3 py-1 rounded-full text-white text-xs bg-cw-rose">50 рабочих мест</div>
    </div>
    <div class="flex flex-col">
      <div class="text-sm text-gray-500" v-if="partner.org_name">{{partner.org_name}}</div>
      <div class="text-sm text-gray-500" v-if="partner.inn">ИНН {{partner.inn}}</div>
    </div>
    {{ partner }}
  </Link>
</template>
<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'PartnerCard',
    components: {Link},
    props:{
        partner:{
            type:Object
        }
    }
}
</script>
