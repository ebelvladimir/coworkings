<template>
    <div class="w-11/12  mx-auto relative overflow-hidden">
        <div class="flex flex-row gap-3 justify-between items-center">
            <a href="/components"><img src="/logo.svg" class="h-10 ml-8"></a>
            <div class="flex flex-row gap-10 items-center font-semibold text-md bg-white rounded-3xl py-6 px-10">
                <a href="#">Тарифы</a>
                <a :href="route('resourceShow',{route:'rules'})">Правила сервиса</a>
                <a href="#">Техническая поддержка</a>
                <a href="#">Партнёрам</a>
            </div>
        </div>
    </div>
</template>

<script>

export default {
    name: 'Header',
}
</script>

<style lang="scss" scoped>

</style>
