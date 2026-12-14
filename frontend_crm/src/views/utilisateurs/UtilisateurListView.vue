<script setup>
import { ref, computed, onMounted } from 'vue'

import userService from '@/services/userService'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import UserForm from '@/components/UserForm.vue'
import BaseSnackbar from '@/components/BaseSnackbar.vue'

import { usePermissions } from '@/composables/usePermissions'

const { hasPermission } = usePermissions()

const canCreate = computed(() => hasPermission('user.create'))
const canUpdate = computed(() => hasPermission('user.update'))
const canDelete = computed(() => hasPermission('user.delete'))

const search = ref('')

const dialogAjouter = ref(false)

const utilisateurId = ref(null)
const modeEdition = ref(false)

const dialogSupprimer = ref(false)
const utilisateurASupprimer = ref(null)

const snackbar = ref(false)

const snackbarMessage = ref('')

const snackbarColor = ref('success')

const utilisateur = ref({
  nom: '',
  prenom: '',
  email: '',
  password: '',
  role: 'Gestionnaire',
  actif: true,
})

const headers = [
  {
    title: 'Nom',
    key: 'nom',
  },
  {
    title: 'Prénom',
    key: 'prenom',
  },
  {
    title: 'Email',
    key: 'email',
  },
  {
    title: 'Rôle',
    key: 'role',
  },
  {
    title: 'Statut',
    key: 'actif',
  },
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
    align: 'center',
  },
]

const utilisateurs = ref([])

const initialiserUtilisateur = () => {
  utilisateur.value = {
    nom: '',
    prenom: '',
    email: '',
    password: '',
    role: 'Gestionnaire',
    actif: true,
  }
}

const userForm = ref(null)

const chargerUtilisateurs = async () => {
  try {
    utilisateurs.value = await userService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des utilisateurs :', error)
  }
}

onMounted(() => {
  chargerUtilisateurs()
})

const utilisateursFiltres = computed(() => {
  if (!search.value) {
    return utilisateurs.value
  }

  return utilisateurs.value.filter((utilisateur) =>
    `${utilisateur.nom ?? ''} ${utilisateur.prenom ?? ''} ${utilisateur.email ?? ''}`

      .toLowerCase()

      .includes(search.value.toLowerCase()),
  )
})

const ajouterUtilisateur = () => {
  modeEdition.value = false

  utilisateurId.value = null

  initialiserUtilisateur()

  dialogAjouter.value = true
}

const modifierUtilisateur = (item) => {
  utilisateurId.value = item.id

  utilisateur.value = JSON.parse(JSON.stringify(item))

  utilisateur.value.password = ''

  modeEdition.value = true

  dialogAjouter.value = true
}

const supprimerUtilisateur = (item) => {
  utilisateurASupprimer.value = item

  dialogSupprimer.value = true
}

const confirmerSuppression = async () => {
  try {
    await userService.remove(utilisateurASupprimer.value.id)

    await chargerUtilisateurs()

    dialogSupprimer.value = false

    utilisateurASupprimer.value = null

    snackbarMessage.value = 'Utilisateur supprimé avec succès'

    snackbarColor.value = 'success'

    snackbar.value = true
  } catch (error) {
    console.error('Erreur lors de la suppression :', error)
    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const enregistrerUtilisateur = async () => {
  const result = await userForm.value.validate()

  if (!result.valid) {
    return
  }

  try {
    if (modeEdition.value) {
      await userService.update(utilisateurId.value, utilisateur.value)
      snackbarMessage.value = 'Utilisateur modifié avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    } else {
      await userService.create(utilisateur.value)
      snackbarMessage.value = 'Utilisateur ajouté avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    }

    await chargerUtilisateurs()

    dialogAjouter.value = false

    modeEdition.value = false

    utilisateurId.value = null

    initialiserUtilisateur()
  } catch (error) {
    console.error('Erreur lors de l’enregistrement :', error)
    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}
</script>
<template>
  <v-container fluid class="pa-6">
    <AppPageHeader
      title="Utilisateurs"
      subtitle="Gestion des utilisateurs"
      button-text="Ajouter un utilisateur"
      :show-button="canCreate"
      @add="ajouterUtilisateur"
    />

    <BaseSearch v-model="search" placeholder="Rechercher un utilisateur..." class="mb-6" />

    <BaseTable
  :headers="headers"
  :items="utilisateursFiltres"
>
  <template #[`item.actif`]="{ item }">
    <v-chip :color="item.actif ? 'success' : 'error'" size="small">
      {{ item.actif ? 'Actif' : 'Inactif' }}
    </v-chip>
  </template>

  <template #[`item.actions`]="{ item }">
    <v-btn
      v-if="canUpdate"
      icon
      variant="text"
      color="primary"
      @click="modifierUtilisateur(item)"
    >
      <v-icon>mdi-pencil</v-icon>
    </v-btn>

    <v-btn
      v-if="canDelete"
      icon
      variant="text"
      color="error"
      @click="supprimerUtilisateur(item)"
    >
      <v-icon>mdi-delete</v-icon>
    </v-btn>
  </template>
</BaseTable>

      <template #[`item.actif`]="{ item }">
        <v-chip :color="item.actif ? 'success' : 'error'" size="small">
          {{ item.actif ? 'Actif' : 'Inactif' }}
        </v-chip>
      </template>

    <BaseDialog
      v-model="dialogAjouter"
      :title="modeEdition ? 'Modifier l’utilisateur' : 'Ajouter un utilisateur'"
    >
      <UserForm ref="userForm" v-model="utilisateur" :edition="modeEdition" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrerUtilisateur">
          {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogSupprimer" title="Supprimer un utilisateur">
      <p class="text-body-1">
        Voulez-vous vraiment supprimer l’utilisateur :

        <strong>
          {{ utilisateurASupprimer?.nom }}
          {{ utilisateurASupprimer?.prenom }}
        </strong>
        ?
      </p>

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogSupprimer = false"> Annuler </v-btn>

        <v-btn color="error" @click="confirmerSuppression"> Supprimer </v-btn>
      </template>
    </BaseDialog>
  </v-container>
  <BaseSnackbar v-model="snackbar" :message="snackbarMessage" :color="snackbarColor" />
</template>
