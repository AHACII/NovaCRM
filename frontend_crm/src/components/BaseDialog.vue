<script setup>
defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },

  title: {
    type: String,
    default: '',
  },

  width: {
    type: Number,
    default: 700,
  },
})

const emit = defineEmits([
  'update:modelValue',
])
</script>

<template>
  <v-dialog
    :model-value="modelValue"
    :max-width="width"
    scrollable
    @update:model-value="emit('update:modelValue', $event)"
  >
    <v-card>

      <v-card-title class="text-h5 font-weight-bold pa-5">
        {{ title }}
      </v-card-title>

      <v-divider />

      <v-card-text class="pa-5 overflow-y-auto">
        <slot />
      </v-card-text>

      <v-divider />

      <v-card-actions class="pa-4">
        <slot name="actions" />
      </v-card-actions>

    </v-card>
  </v-dialog>
</template>