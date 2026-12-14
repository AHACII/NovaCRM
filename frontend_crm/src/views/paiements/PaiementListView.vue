<script setup>
import { computed, onMounted, ref } from 'vue'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import PaiementForm from '@/components/PaiementForm.vue'

import paiementService from '@/services/paiementService'
import abonnementService from '@/services/abonnementService'

import BaseSnackbar from '@/components/BaseSnackbar.vue'

import { usePermissions } from '@/composables/usePermissions'

const { hasPermission } = usePermissions()

const canCreate = computed(() => hasPermission('paiement.create'))
const canUpdate = computed(() => hasPermission('paiement.update'))
const canDelete = computed(() => hasPermission('paiement.delete'))

const paiements = ref([])
const abonnements = ref([])

const search = ref('')

const dialogAjouter = ref(false)
const dialogSupprimer = ref(false)

const paiementASupprimer = ref(null)

const paiementId = ref(null)

const isEdit = ref(false)

const paiementForm = ref(null)

const paiement = ref({})

const snackbar = ref(false)

const snackbarMessage = ref('')

const snackbarColor = ref('success')

const headers = [
  {
    title: 'Référence',
    key: 'reference',
  },
  {
    title: 'Abonnement',
    key: 'abonnement.reference',
  },
  {
    title: 'Montant',
    key: 'montant',
  },
  {
    title: 'Mode',
    key: 'mode_paiement',
  },
  {
    title: 'Date',
    key: 'date_paiement',
  },
  {
    title: 'Statut',
    key: 'statut',
  },
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
    align: 'center',
  },
]

const initialiserPaiement = () => {
  paiement.value = {
    abonnement_id: '',
    montant: '',
    mode_paiement: '',
    reference: '',
    date_paiement: '',
    statut: '',
  }
}

const chargerPaiements = async () => {
  try {
    paiements.value = await paiementService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des paiements :', error)
  }
}

const chargerAbonnements = async () => {
  try {
    abonnements.value = await abonnementService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des abonnements :', error)
  }
}

const ouvrirAjout = () => {
  initialiserPaiement()

  paiementId.value = null

  isEdit.value = false

  dialogAjouter.value = true
}

const ouvrirModification = async (item) => {
  try {
    paiement.value = await paiementService.getById(item.id)

    paiementId.value = item.id

    isEdit.value = true

    dialogAjouter.value = true
  } catch (error) {
    console.error('Erreur lors du chargement du paiement :', error)
  }
}

const enregistrer = async () => {
  const result = await paiementForm.value.validate()

  if (!result.valid) {
    return
  }

  try {
    if (isEdit.value) {
      await paiementService.update(paiementId.value, paiement.value)
      snackbarMessage.value = 'Paiement modifié avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    } else {
    
      await paiementService.create(paiement.value)

      snackbarMessage.value = 'Paiement ajouté avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    }

    dialogAjouter.value = false

    await chargerPaiements()
  } catch (error) {
    console.error("Erreur lors de l'enregistrement :", error)

    snackbarMessage.value = error.response?.data?.message ?? "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const supprimer = (item) => {
  paiementASupprimer.value = item

  dialogSupprimer.value = true
}

const confirmerSuppression = async () => {
  try {
    await paiementService.remove(paiementASupprimer.value.id)

    await chargerPaiements()

    dialogSupprimer.value = false

    paiementASupprimer.value = null

    snackbarMessage.value = 'Paiement supprimé avec succès'

    snackbarColor.value = 'success'

    snackbar.value = true
  } catch (error) {
    console.error('Erreur lors de la suppression :', error)

    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const filteredPaiements = computed(() => {
  return paiements.value.filter((item) =>
    `${item.reference ?? ''}
     ${item.abonnement?.reference ?? ''}
     ${item.mode_paiement ?? ''}
     ${item.statut ?? ''}`
      .toLowerCase()
      .includes(search.value.toLowerCase()),
  )
})

onMounted(async () => {
  await Promise.all([chargerPaiements(), chargerAbonnements()])
})
</script>
<template>
  <v-container fluid class="pa-6">
    <AppPageHeader
      title="Paiements"
      subtitle="Gestion des paiements"
      button-text="Ajouter un paiement"
      :show-button="canCreate"
      @add="ouvrirAjout"
    />

    <BaseSearch v-model="search" placeholder="Rechercher un paiement..." class="mb-6" />

    <BaseTable :headers="headers" :items="filteredPaiements">
      <template #item.abonnement.reference="{ item }">
        {{ item.abonnement?.reference }}
      </template>

      <template #item.montant="{ item }"> {{ item.montant }} DH </template>

      <template #item.statut="{ item }">
        <v-chip v-if="item.statut === 'Validé'" color="success" size="small"> Validé </v-chip>

        <v-chip v-else-if="item.statut === 'Annulé'" color="error" size="small"> Annulé </v-chip>

        <v-chip v-else-if="item.statut === 'En attente'" color="warning" size="small">
          En attente
        </v-chip>

        <v-chip v-else color="info" size="small"> Remboursé </v-chip>
      </template>

      <template #item.actions="{ item }">
        <div class="d-flex justify-center">
          <v-btn
            v-if="canUpdate"
            icon="mdi-pencil"
            size="small"
            color="primary"
            variant="text"
            @click="ouvrirModification(item)"
          />

          <v-btn
            v-if="canDelete"
            icon="mdi-delete"
            size="small"
            color="error"
            variant="text"
            @click="supprimer(item)"
          />
        </div>
      </template>
    </BaseTable>

    <BaseDialog
      v-model="dialogAjouter"
      :title="isEdit ? 'Modifier un paiement' : 'Ajouter un paiement'"
    >
      <PaiementForm ref="paiementForm" v-model="paiement" :abonnements="abonnements" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrer">
          {{ isEdit ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogSupprimer" title="Supprimer un paiement">
      <p class="text-body-1">
        Voulez-vous vraiment supprimer le paiement :

        <strong>
          {{ paiementASupprimer?.reference }}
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
