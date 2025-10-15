<template>
  <div :class="classes" class="flex text-sm flex-row gap-10 items-center font-semibold text-md bg-white  py-6 px-10">
    <a href="#">Тарифы</a>
    <a :href="route('resourceShow',{route:'rules'})">Правила сервиса</a>
    <a href="#">Техническая поддержка</a>
    <a href="#">Партнёрам</a>
  </div>
</template>
<script>
export default {
  name: 'CWMenu',
    props:{
      classes:{
          type:String,
          default:''
      }
    }
}
</script>
