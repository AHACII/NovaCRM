<script setup>
import { ref, computed, onMounted } from 'vue'

import roleService from '@/services/roleService'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import RoleForm from '@/components/RoleForm.vue'
import BaseSnackbar from '@/components/BaseSnackbar.vue'

const search = ref('')

const dialogAjouter = ref(false)

const roleId = ref(null)

const modeEdition = ref(false)

const dialogSupprimer = ref(false)

const roleASupprimer = ref(null)

const snackbar = ref(false)

const snackbarMessage = ref('')

const snackbarColor = ref('success')

const role = ref({
  nom: '',
  description: '',
  permissions: [],
})

const headers = [
  {
    title: 'Nom',
    key: 'nom',
  },
  {
    title: 'Description',
    key: 'description',
  },
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
    align: 'center',
  },
]

const roles = ref([])

const initialiserRole = () => {
  role.value = {
    nom: '',
    description: '',
    permissions: [],
  }
}

const roleForm = ref(null)

const chargerRoles = async () => {
  try {
    roles.value = await roleService.getAll()
  } catch (error) {
    console.error(error)
  }
}

onMounted(() => {
  chargerRoles()
})

const rolesFiltres = computed(() => {
  if (!search.value) {
    return roles.value
  }

  return roles.value.filter((role) =>
    `${role.nom} ${role.description ?? ''}`.toLowerCase().includes(search.value.toLowerCase()),
  )
})

const modifierRole = (item) => {
  roleId.value = item.id

  role.value = {
    nom: item.nom,
    description: item.description,
    permissions: item.permissions.map((permission) => permission.id),
  }

  modeEdition.value = true

  dialogAjouter.value = true
}

const supprimerRole = (item) => {
  roleASupprimer.value = item

  dialogSupprimer.value = true
}

const confirmerSuppression = async () => {
  try {
    await roleService.remove(roleASupprimer.value.id)

    await chargerRoles()

    dialogSupprimer.value = false

    roleASupprimer.value = null

    snackbarMessage.value = 'Rôle supprimé avec succès'

    snackbarColor.value = 'success'

    snackbar.value = true
  } catch (error) {
    console.error(error)

    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const enregistrerRole = async () => {
  const result = await roleForm.value.validate()

  if (!result.valid) {
    return
  }

  try {
    if (modeEdition.value) {
      await roleService.update(roleId.value, role.value)

      snackbarMessage.value = 'Rôle modifié avec succès'
    } else {
      await roleService.create(role.value)

      snackbarMessage.value = 'Rôle ajouté avec succès'
    }

    snackbarColor.value = 'success'
    snackbar.value = true

    await chargerRoles()

    dialogAjouter.value = false

    initialiserRole()

    modeEdition.value = false

    roleId.value = null
  } catch (error) {
    console.error(error)

    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}
</script>
<template>
  <v-container fluid class="pa-6">
    <AppPageHeader title="Rôles" subtitle="Configuration des permissions des rôles" />

    <BaseSearch v-model="search" placeholder="Rechercher un rôle..." class="mb-6" />

    <BaseTable :headers="headers" :items="rolesFiltres">
      <template #[`item.actions`]="{ item }">
        <v-btn icon variant="text" color="primary" @click="modifierRole(item)">
          <v-icon>mdi-pencil</v-icon>
        </v-btn>

        <v-btn icon variant="text" color="error" @click="supprimerRole(item)">
          <v-icon>mdi-delete</v-icon>
        </v-btn>
      </template>
    </BaseTable>

    <BaseDialog v-model="dialogAjouter" :title="'Modifier les permissions du rôle'">
      <RoleForm ref="roleForm" v-model="role" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrerRole">
          {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogSupprimer" title="Supprimer un rôle">
      <p class="text-body-1">
        Voulez-vous vraiment supprimer le rôle :

        <strong>
          {{ roleASupprimer?.nom }}
        </strong>

        ?
      </p>

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogSupprimer = false"> Annuler </v-btn>

        <v-btn color="error" @click="confirmerSuppression"> Supprimer </v-btn>
      </template>
    </BaseDialog>

    <BaseSnackbar v-model="snackbar" :message="snackbarMessage" :color="snackbarColor" />
  </v-container>
</template>
