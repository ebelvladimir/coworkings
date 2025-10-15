<template>
  <DatePicker :value="value"
              @input="updateValue($event.target.value)"
              selectionMode="range"
              timeOnly
              stepMinute="15"
              :pt = "{
                  pcInputText :{
                      root:{
                          placeholder:'Выберите время'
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
  name: 'CWTimePicker',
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
