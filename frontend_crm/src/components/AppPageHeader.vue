<script setup>
defineProps({
  title: {
    type: String,
    required: true,
  },

  subtitle: {
    type: String,
    default: '',
  },

  buttonText: {
    type: String,
    default: '',
  },

  showButton: {
    type: Boolean,
    default: true,
  },
})

const emit = defineEmits(['add'])
</script>

<template>
  <div class="page-header">
    <div>
      <h1>{{ title }}</h1>

      <p v-if="subtitle">
        {{ subtitle }}
      </p>
    </div>

    <v-btn v-if="buttonText && showButton" color="#304FFE" prepend-icon="mdi-plus" @click="emit('add')">
      {{ buttonText }}
    </v-btn>
  </div>
</template>

<style scoped>
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

h1 {
  font-size: 34px;
  font-weight: bold;
}

p {
  color: gray;
  margin-top: 5px;
}

@media (max-width: 768px) {
  .page-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
  }

  .page-header .v-btn {
    width: 100%;
  }

  h1 {
    font-size: 28px;
  }
}
</style>
