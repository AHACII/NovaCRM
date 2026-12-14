<script setup>
defineProps({
  headers: {
    type: Array,
    default: () => [],
  },

  items: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['edit', 'delete'])
</script>

<template>
  <div class="table-wrapper">
    <v-data-table
      fixed-header
      hover
      :headers="headers"
      :items="items"
      class="elevation-2"
      density="comfortable"
      items-per-page="10"
    >
     
      <template v-for="(_, slotName) in $slots" #[slotName]="slotProps">
        <slot :name="slotName" v-bind="slotProps" />
      </template>

      
      <template #item.actions="{ item }">
        <v-btn v-if="canUpdate" icon variant="text" color="primary" @click="emit('edit', item)">
          <v-icon>mdi-pencil</v-icon>
        </v-btn>

        <v-btn  v-if="canDelete" icon variant="text" color="error" @click="emit('delete', item)">
          <v-icon>mdi-delete</v-icon>
        </v-btn>
      </template>
    </v-data-table>
  </div>
</template>

<style scoped>
.table-wrapper {
  overflow-x: auto;
}
</style>
