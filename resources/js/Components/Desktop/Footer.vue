<template>
    <div class="w-11/12  mx-auto mt-2 relative bottom-0 left-0 overflow-hidden">
        <div class="flex flex-col gap-3 justify-between  bg-white rounded-4xl pt-14 pb-52 px-14">
            <div>
                <a href="/components"><img src="/logo.svg" class="h-10 mb-8"></a>
            </div>
            <div class="flex flex-row justify-between font-semibold text-md">
                <div class="flex flex-col gap-5">
                    <div class="flex flex-col gap-1">
                        <h1>ИП Середа Станислав Владимирович</h1>
                        <p class="font-normal">ИНН 860105499877</p>
                        <p class="font-normal">ОГРН 324665800046361</p>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h1>Способы оплаты</h1>
                        <div class="flex flex-row gap-2">
                            <img src="/tbank.svg" alt="t-logo" class="h-16 -ml-5">
                            <img src="/mir.svg" alt="mir-logo" class="h-6 mt-5">
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-6 w-48">
                    <a :href="route('resourceShow',{route:'refund'})">Возврат</a>
                    <a :href="route('resourceShow',{route:'rules'})">Правила сервиса</a>
                    <a :href="route('resourceShow',{route:'personData'})">Обработка персональных данных</a>
                    <a :href="route('resourceShow',{route:'banking'})">Реквизиты</a>
                </div>
                <div class="flex flex-col gap-6 w-48">
                    <a :href="route('resourceShow',{route:'support'})">Техническая поддержка</a>
                    <a :href="route('resourceShow',{route:'contacts'})">Контакты</a>
                    <a :href="route('resourceShow',{route:'offer'})">Оферта</a>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

export default {
    name: 'Footer',
}
</script>

<style lang="scss" scoped>

</style>
