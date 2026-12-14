<script setup>
import { ref, computed, onMounted } from 'vue'

import relanceWhatsAppService from '@/services/relanceWhatsAppService'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import RelanceWhatsAppForm from '@/components/RelanceWhatsAppForm.vue'
import BaseSnackbar from '@/components/BaseSnackbar.vue'

import { usePermissions } from '@/composables/usePermissions'

const { hasPermission } = usePermissions()

const canCreate = computed(() => hasPermission('whatsapp.create'))
const canUpdate = computed(() => hasPermission('whatsapp.update'))
const canDelete = computed(() => hasPermission('whatsapp.delete'))

const relanceForm = ref(null)

const search = ref('')

const statut = ref('Tous')

const dialogAjouter = ref(false)

const relanceId = ref(null)

const modeEdition = ref(false)

const dialogSupprimer = ref(false)

const relanceASupprimer = ref(null)

const snackbar = ref(false)

const snackbarMessage = ref('')

const snackbarColor = ref('success')

const relance = ref({
  client_id: null,

  abonnement_id: null,

  modele_message_id: null,

  date_envoi: '',

  statut: 'En attente',
})

const relances = ref([])

const headers = [
  {
    title: 'Client',
    key: 'client',
  },

  {
    title: 'Abonnement',
    key: 'abonnement',
  },

  {
    title: 'Modèle',
    key: 'modele',
  },

  {
    title: 'Date envoi',
    key: 'date_envoi',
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

const initialiserRelance = () => {
  relance.value = {
    client_id: null,

    abonnement_id: null,

    modele_message_id: null,

    date_envoi: '',

    statut: 'En attente',
  }
}

const chargerRelances = async () => {
  try {
    relances.value = await relanceWhatsAppService.getAll()
  } catch (error) {
    console.error('Erreur chargement des relances WhatsApp :', error)
  }
}

onMounted(() => {
  chargerRelances()
})

const relancesFiltrees = computed(() => {
  let liste = [...relances.value]

  if (search.value) {
    liste = liste.filter((relance) =>
      `${relance.client?.nom ?? ''}
      ${relance.client?.prenom ?? ''}
      ${relance.abonnement?.type ?? ''}
      ${relance.modele_message?.nom ?? ''}`

        .toLowerCase()

        .includes(search.value.toLowerCase()),
    )
  }

  if (statut.value !== 'Tous') {
    liste = liste.filter((relance) => relance.statut === statut.value)
  }

  return liste
})

const ajouterRelance = () => {
  modeEdition.value = false

  relanceId.value = null

  initialiserRelance()

  dialogAjouter.value = true
}

const modifierRelance = (item) => {
  relanceId.value = item.id

  relance.value = JSON.parse(JSON.stringify(item))

  modeEdition.value = true

  dialogAjouter.value = true
}

const supprimerRelance = (item) => {
  relanceASupprimer.value = item

  dialogSupprimer.value = true
}

const confirmerSuppression = async () => {
  try {
    await relanceWhatsAppService.remove(relanceASupprimer.value.id)

    await chargerRelances()

    dialogSupprimer.value = false

    relanceASupprimer.value = null

    snackbarMessage.value = 'Relance WhatsApp supprimée avec succès'

    snackbarColor.value = 'success'

    snackbar.value = true
  } catch (error) {
    console.error('Erreur suppression relance WhatsApp :', error)

    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const enregistrerRelance = async () => {
  const result = await relanceForm.value.validate()

  if (!result.valid) {
    return
  }
  try {
    if (modeEdition.value) {
      await relanceWhatsAppService.update(
        relanceId.value,

        relance.value,
      )
      snackbarMessage.value = 'Relance WhatsApp modifiée avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    } else {
      await relanceWhatsAppService.create(relance.value)
      snackbarMessage.value = 'Relance WhatsApp ajoutée avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    }

    await chargerRelances()

    dialogAjouter.value = false

    modeEdition.value = false

    relanceId.value = null

    initialiserRelance()
  } catch (error) {
    console.error('Erreur enregistrement relance WhatsApp :', error)
    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}
</script>

<template>
  <v-container fluid class="pa-6">
    <AppPageHeader
      title="Relances WhatsApp"
      subtitle="Gestion des relances clients par WhatsApp"
      button-text="Ajouter une relance"
      :show-button="canCreate"
      @add="ajouterRelance"
    />

    <BaseSearch v-model="search" placeholder="Rechercher une relance..." class="mb-6" />

    <v-row class="mb-4">
      <v-col cols="12" md="6">
        <v-select
          v-model="statut"
          label="Filtrer par statut"
          variant="outlined"
          density="comfortable"
          :items="['Tous', 'Envoyée', 'En attente', 'Échec']"
        />
      </v-col>
    </v-row>

    <BaseTable :headers="headers" :items="relancesFiltrees">
      <template #[`item.client`]="{ item }">
        <span>
          {{ item.client?.nom }}
          {{ item.client?.prenom }}
        </span>
      </template>

      <template #[`item.abonnement`]="{ item }">
        <span>
          {{ item.abonnement?.type }}
        </span>
      </template>

      <template #[`item.modele`]="{ item }">
        <span>
          {{ item.modele_message?.nom }}
        </span>
      </template>

      <template #[`item.date_envoi`]="{ item }">
        <span>
          {{ new Date(item.date_envoi).toLocaleString('fr-FR') }}
        </span>
      </template>

      <template #[`item.statut`]="{ item }">
        <v-chip
          size="small"
          :color="item.statut === 'Envoyée' ? 'green' : item.statut === 'Échec' ? 'red' : 'orange'"
        >
          {{ item.statut }}
        </v-chip>
      </template>

      <template #[`item.actions`]="{ item }">
        <v-btn v-if="canUpdate" icon variant="text" color="primary" @click="modifierRelance(item)">
          <v-icon>mdi-pencil</v-icon>
        </v-btn>

        <v-btn v-if="canDelete" icon variant="text" color="error" @click="supprimerRelance(item)">
          <v-icon>mdi-delete</v-icon>
        </v-btn>
      </template>
    </BaseTable>

    <BaseDialog
      v-model="dialogAjouter"
      :title="modeEdition ? 'Modifier la relance WhatsApp' : 'Ajouter une relance WhatsApp'"
    >
      <RelanceWhatsAppForm ref="relanceForm" v-model="relance" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrerRelance">
          {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <!-- Dialog Suppression -->

    <BaseDialog v-model="dialogSupprimer" title="Supprimer une relance WhatsApp">
      <p class="text-body-1">Voulez-vous vraiment supprimer cette relance ?</p>

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogSupprimer = false"> Annuler </v-btn>

        <v-btn color="error" @click="confirmerSuppression"> Supprimer </v-btn>
      </template>
    </BaseDialog>
  </v-container>
  <BaseSnackbar v-model="snackbar" :message="snackbarMessage" :color="snackbarColor" />
</template>
