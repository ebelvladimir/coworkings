<template>
  <div class="flex flex-col gap-2">
    <span class="text-xs ml-0.5 text-neutral-500 font-medium" v-if="label">{{label}}</span>
    <textarea @input="updateValue($event.target.value)" class="cw-input"
              :class="{'border border-rose-500': error, 'border-transparent focus:border-transparent': !error}"
              :placeholder="placeholder">{{modelValue}}</textarea>
    <span class="text-xs ml-0.5 text-rose-500" v-if="error">{{error}}</span>
  </div>
</template>
<script>
export default {
  name: 'CWTextarea',
  props: {
    label: String,
      modelValue: {
          type: String,
          default: ''
      },
    placeholder: String,
    error: String,
  },
  methods:{
      updateValue(newValue) {
          this.$emit('update:modelValue', newValue);
      },
  }
}
</script>
