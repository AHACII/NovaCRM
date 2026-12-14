<script setup>
const snackbar = defineModel({
  type: Boolean,
  required: true,
})

defineProps({
  message: {
    type: String,
    default: '',
  },

  color: {
    type: String,
    default: 'success',
  },

  timeout: {
    type: Number,
    default: 3000,
  },
})
</script>

<template>
  <v-snackbar
    v-model="snackbar"
    :color="color"
    :timeout="timeout"
    location="top right"
  >
    {{ message }}

    <template #actions>
      <v-btn
        icon="mdi-close"
        variant="text"
        @click="snackbar = false"
      />
    </template>
  </v-snackbar>
</template>