<script setup>
import { ref, onMounted } from 'vue'

import roleService from '@/services/roleService'

const role = defineModel({
  type: Object,
  required: true,
})

const form = ref(null)

const permissions = ref({})

const validate = async () => {
  return await form.value.validate()
}

onMounted(async () => {
  permissions.value = await roleService.getPermissions()

  if (!role.value.permissions) {
    role.value.permissions = []
  }
})

defineExpose({
  validate,
})
</script>

<template>
  <v-form ref="form">
    <v-row>
      <v-alert type="info" variant="tonal" class="mb-4">
        Permissions du rôle :
        <strong>{{ role.nom }}</strong>
      </v-alert>

      <v-col cols="12" v-for="(modulePermissions, module) in permissions" :key="module">
        <v-card variant="outlined">
          <v-card-title>
            {{ module }}
          </v-card-title>

          <v-divider />

          <v-card-text>
            <v-row>
              <v-col cols="12" md="4" v-for="permission in modulePermissions" :key="permission.id">
                <v-checkbox
                  v-model="role.permissions"
                  :label="permission.action"
                  :value="permission.id"
                  density="comfortable"
                  hide-details
                />
              </v-col>
            </v-row>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-form>
</template>
