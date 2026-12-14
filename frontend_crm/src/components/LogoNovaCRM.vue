<script setup>
defineProps({
  width: {
    type: String,
    default: '180',
  },
})
</script>

<template>
  <img
    src="../assets/logo/logo.png"
    alt="NovaCRM Logo"
    :width="width"
  />
</template>

<style scoped>
img {
  display: block;
}
</style>