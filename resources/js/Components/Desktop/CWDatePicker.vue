<template>
  <DatePicker :value="value"
              @input="updateValue($event.target.value)"
              :pt = "{
                  pcInputText :{
                      root:{
                          placeholder:'Выберите дату'
                      }
                  }
              }"
    >

  </DatePicker>
</template>

<style>
    @import "@/../css/primevue/datepicker.css";
</style>

<script>
import DatePicker from "primevue/datepicker"


export default {
  name: 'CWDatePicker',
  components: {DatePicker},
    mounted() {
      //
    },
    data(){
      return {
          //
      }
    },
    props:{
      error: {
          type: String,
          default:''
      },
        value: {
            type: String,
            default: ''
        },
    },
    methods:{
        updateValue(newValue) {
            this.$emit('input', newValue);
        }
    }
}
</script>
