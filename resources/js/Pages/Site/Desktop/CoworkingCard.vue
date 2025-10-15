<template>
  <div class="relative aspect-[2/3] w-full rounded-4xl overflow-hidden shadow-lg">
    <img v-if="coworking.card" :src="coworking.card.url" alt="Coworking" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 card-gradient rounded-2xl"></div>
    <!-- Верхний контент -->
    <div class="relative z-10 py-8 px-6 flex flex-col justify-between w-full h-full">
      <div class="flex flex-col gap-2 text-xs font-medium text-white">
        <div class="flex items-center">
          <i class="pi pi-map-marker mr-2"></i>
          <span>{{ coworking.address }}</span>
        </div>
        <h3 class="font-semibold text-white text-lg">{{ coworking.name }}</h3>
        
        <!-- Отображение свойств коворкинга -->
        <div class="flex flex-wrap gap-2 mt-2" v-if="hasProperties">
          <div 
            v-for="property in activeProperties" 
            :key="property.id || property.coworking_property_id"
            class="border-white border rounded-lg p-1 text-center whitespace-nowrap text-xs"
          >
            {{ getPropertyDisplayName(property) }}
          </div>
        </div>
        
        <!-- Отладочная информация (можно убрать в продакшене) -->
        <div v-if="false" class="mt-2 p-2 bg-black bg-opacity-50 rounded text-xs">
          <div>Properties: {{ coworking.properties?.length }}</div>
          <div>PropertyValues: {{ coworking.property_values?.length }}</div>
          <pre>{{ JSON.stringify(coworking.properties, null, 2) }}</pre>
        </div>
      </div>
      
      <!-- Нижний контент -->
      <div class="gap-2 flex flex-col text-xs font-medium w-full">
        <div v-if="coworking.minimalTariff"
            class="text-black bg-white border-white border rounded-xl p-1 text-center w-max shrink-0 px-4 py-1.5 text-xs">
          от {{ Math.round(coworking.minimalTariff.price) }}₽ / {{ coworking.minimalTariff.minutes_formated }}
        </div>
        <a :href="route('coworking.show', {coworking: this.coworking.id})" target="_blank" class="cw-button w-full text-center">
          Забронировать
        </a>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CoworkingCard',
  props: {
    coworking: Object
  },
  computed: {
    // Получаем активные свойства (со значением true)
    activeProperties() {
      if (!this.coworking) return [];
      
      console.log(this.coworking);
      // Проверяем разные возможные структуры данных
      const properties = this.coworking.properties || this.coworking.property_values || [];
      
      return properties.filter(property => {
        // Проверяем значение свойства
        const value = property.value || property.pivot?.value;
        return value === 'true' || value === '1' || value === true || value === 'yes';
      });
    },
    
    // Проверяем есть ли свойства для отображения
    hasProperties() {
      return this.activeProperties.length > 0;
    },
    
    // Отладочная информация о структуре данных
    debugInfo() {
      return {
        hasProperties: !!this.coworking.properties,
        hasPropertyValues: !!this.coworking.property_values,
        propertiesCount: this.coworking.properties?.length || 0,
        propertyValuesCount: this.coworking.property_values?.length || 0,
        coworkingKeys: Object.keys(this.coworking)
      };
    }
  },
  methods: {
    // Получаем отображаемое имя свойства
    getPropertyDisplayName(property) {
      // Пробуем разные возможные поля для имени
      return property.property?.name || 
             property.name || 
             property.key || 
             this.formatPropertyKey(property.coworking_property_id);
    },
    
    // Форматируем ключ свойства, если нет имени
    formatPropertyKey(key) {
      if (!key) return 'Свойство';
      
      const keyMap = {
        'has_socket': 'Розетка',
        'convenient_for_business_meetings': 'Для встреч',
        'has_wifi': 'Wi-Fi',
        'has_printer': 'Принтер',
        'coffee_included': 'Кофе',
        'has_children_room': 'Детская'
      };
      
      return keyMap[key] || key;
    },
    
    // Получаем значение свойства
    getPropertyValue(property) {
      return property.value || property.pivot?.value || 'false';
    }
  },
  mounted() {
    // Выводим отладочную информацию в консоль
    console.log('CoworkingCard mounted:', {
      coworking: this.coworking,
      properties: this.coworking.properties,
      property_values: this.coworking.property_values,
      activeProperties: this.activeProperties,
      debugInfo: this.debugInfo
    });
  }
}
</script>

<style scoped>
.selector img {
  @apply h-4;
}
.card-gradient {
  background: linear-gradient(
    to bottom,
    rgba(0, 0, 0, 0.7) 0%,
    rgba(0, 0, 0, 0.5) 40%,
    rgba(255, 255, 255, 0) 100%
  );
}
</style>