<script setup>
import { ref, computed, onMounted } from 'vue'

import abonnementService from '@/services/abonnementService'
import clientService from '@/services/clientService'
import revendeurService from '@/services/revendeurService'
import fournisseurService from '@/services/fournisseurService'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import AbonnementForm from '@/components/AbonnementForm.vue'
import historiqueRenouvellementService from '@/services/historiqueRenouvellementService'
import BaseSnackbar from '@/components/BaseSnackbar.vue'

import { usePermissions } from '@/composables/usePermissions'

const { hasPermission } = usePermissions()

const canCreate = computed(() => hasPermission('abonnement.create'))
const canUpdate = computed(() => hasPermission('abonnement.update'))
const canRenew = computed(() => hasPermission('abonnement.renouveler'))
const canDelete = computed(() => hasPermission('abonnement.delete'))

const search = ref('')

const dialogAjouter = ref(false)
const dialogSupprimer = ref(false)

const dialogRenouveler = ref(false)

const dialogHistorique = ref(false)

const historiqueRenouvellements = ref([])

const abonnementARenouveler = ref(null)

const nouvelleDateFin = ref('')

const abonnementASupprimer = ref(null)

const abonnementId = ref(null)

const snackbar = ref(false)

const snackbarMessage = ref('')

const snackbarColor = ref('success')

const isEdit = ref(false)

const abonnements = ref([])
const clients = ref([])
const revendeurs = ref([])
const fournisseurs = ref([])

const abonnement = ref({
  reference: '',
  type: '',
  date_debut: '',
  date_fin: '',
  cout: '',
  prix: '',
  statut: 'Actif',
  client_id: null,
  revendeur_id: null,
  fournisseur_id: null,
})

const abonnementForm = ref(null)

const initialiserAbonnement = () => {
  abonnement.value = {
    reference: '',
    type: '',
    date_debut: '',
    date_fin: '',
    cout: '',
    prix: '',
    statut: 'Actif',
    client_id: null,
    revendeur_id: null,
    fournisseur_id: null,
  }
}

const headers = [
  { title: 'Référence', key: 'reference' },
  { title: 'Client', key: 'client.nom' },
  { title: 'Revendeur', key: 'revendeur.nom' },
  { title: 'Fournisseur', key: 'fournisseur.nom' },
  { title: 'Type', key: 'type' },
  { title: 'Début', key: 'date_debut' },
  { title: 'Fin', key: 'date_fin' },
  { title: 'Coût', key: 'cout' },
  { title: 'Prix', key: 'prix' },
  { title: 'Statut', key: 'statut' },
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
    align: 'center',
  },
]

const chargerAbonnements = async () => {
  try {
    abonnements.value = await abonnementService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des abonnements :', error)
  }
}

const chargerClients = async () => {
  try {
    clients.value = await clientService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des clients :', error)
  }
}

const chargerRevendeurs = async () => {
  try {
    revendeurs.value = await revendeurService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des revendeurs :', error)
  }
}

const chargerFournisseurs = async () => {
  try {
    fournisseurs.value = await fournisseurService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des fournisseurs :', error)
  }
}

onMounted(async () => {
  await Promise.all([
    chargerAbonnements(),
    chargerClients(),
    chargerRevendeurs(),
    chargerFournisseurs(),
  ])
})

const filteredAbonnements = computed(() => {
  if (!search.value) {
    return abonnements.value
  }

  return abonnements.value.filter((item) =>
    `${item.reference ?? ''}
   ${item.client?.nom ?? ''}
   ${item.revendeur?.nom ?? ''}
   ${item.fournisseur?.nom ?? ''}
   ${item.type ?? ''}`
      .toLowerCase()
      .includes(search.value.toLowerCase()),
  )
})

const ouvrirAjout = () => {
  isEdit.value = false

  abonnementId.value = null

  initialiserAbonnement()

  dialogAjouter.value = true
}

const ouvrirModification = (item) => {
  abonnementId.value = item.id

  abonnement.value = JSON.parse(JSON.stringify(item))

  isEdit.value = true

  dialogAjouter.value = true
}

const ouvrirRenouvellement = (item) => {
  abonnementARenouveler.value = item

  nouvelleDateFin.value = item.date_fin

  dialogRenouveler.value = true
}

const ouvrirHistorique = async (item) => {
  try {
    historiqueRenouvellements.value = await historiqueRenouvellementService.getByAbonnement(item.id)

    dialogHistorique.value = true
  } catch (error) {
    console.error("Erreur lors du chargement de l'historique :", error)
  }
}

const enregistrer = async () => {
  const result = await abonnementForm.value.validate()

  if (!result.valid) {
    return
  }

  try {
    if (isEdit.value) {
      await abonnementService.update(abonnementId.value, abonnement.value)
      snackbarMessage.value = 'Abonnement modifié avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    } else {
      await abonnementService.create(abonnement.value)

      snackbarMessage.value = 'Abonnement ajouté avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    }

    await chargerAbonnements()

    dialogAjouter.value = false

    isEdit.value = false

    abonnementId.value = null

    initialiserAbonnement()
  } catch (error) {
    console.error("Erreur lors de l'enregistrement :", error)
    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const supprimer = (item) => {
  abonnementASupprimer.value = item

  dialogSupprimer.value = true
}

const confirmerSuppression = async () => {
  try {
    await abonnementService.remove(abonnementASupprimer.value.id)

    await chargerAbonnements()

    dialogSupprimer.value = false

    abonnementASupprimer.value = null

    snackbarMessage.value = 'Abonnement supprimé avec succès'

    snackbarColor.value = 'success'

    snackbar.value = true
  } catch (error) {
    console.error("Erreur lors de la suppression de l'abonnement :", error)
    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const confirmerRenouvellement = async () => {
  try {
    await abonnementService.renouveler(abonnementARenouveler.value.id, {
      date_fin: nouvelleDateFin.value,
    })

    await chargerAbonnements()

    dialogRenouveler.value = false

    abonnementARenouveler.value = null

    nouvelleDateFin.value = ''
  } catch (error) {
    console.error("Erreur lors du renouvellement de l'abonnement :", error)
  }
}
</script>

<template>
  <v-container fluid class="pa-6">
    <AppPageHeader
      title="Abonnements"
      subtitle="Gestion des abonnements"
      button-text="Ajouter un abonnement"
      :show-button="canCreate"
      @add="ouvrirAjout"
    />

    <BaseSearch v-model="search" placeholder="Rechercher un abonnement..." class="mb-6" />

    <BaseTable :headers="headers" :items="filteredAbonnements">
      <template #item.client.nom="{ item }">
        {{ item.client?.nom }}
      </template>

      <template #item.revendeur.nom="{ item }">
        {{ item.revendeur?.nom }}
      </template>

      <template #item.fournisseur.nom="{ item }">
        {{ item.fournisseur?.nom }}
      </template>

      <template #item.cout="{ item }"> {{ item.cout }} DH </template>
      <template #item.prix="{ item }"> {{ item.prix }} DH </template>

      <template #item.statut="{ item }">
        <v-chip v-if="item.statut === 'Actif'" color="success" size="small"> Actif </v-chip>

        <v-chip v-else-if="item.statut === 'Expiré'" color="error" size="small"> Expiré </v-chip>

        <v-chip v-else color="warning" size="small"> Suspendu </v-chip>
      </template>

      <template #item.actions="{ item }">
        <v-btn
          v-if="canUpdate"
          icon="mdi-pencil"
          size="small"
          variant="text"
          color="primary"
          @click="ouvrirModification(item)"
        />

        <v-btn
          v-if="canRenew"
          icon="mdi-refresh"
          size="small"
          variant="text"
          color="success"
          @click="ouvrirRenouvellement(item)"
        />

        <v-btn
          icon="mdi-history"
          size="small"
          variant="text"
          color="info"
          @click="ouvrirHistorique(item)"
        />

        <v-btn
          v-if="canDelete"
          icon="mdi-delete"
          size="small"
          variant="text"
          color="error"
          @click="supprimer(item)"
        />
      </template>
    </BaseTable>

    <BaseDialog
      v-model="dialogAjouter"
      :title="isEdit ? 'Modifier un abonnement' : 'Ajouter un abonnement'"
    >
      <AbonnementForm
        ref="abonnementForm"
        v-model="abonnement"
        :clients="clients"
        :revendeurs="revendeurs"
        :fournisseurs="fournisseurs"
      />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrer">
          {{ isEdit ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogRenouveler" title="Renouveler un abonnement">
      <v-text-field
        v-model="nouvelleDateFin"
        label="Nouvelle date de fin"
        type="date"
        variant="outlined"
      />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogRenouveler = false"> Annuler </v-btn>

        <v-btn color="success" @click="confirmerRenouvellement"> Renouveler </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogHistorique" title="Historique des renouvellements" max-width="900">
      <v-table density="comfortable">
        <thead>
          <tr>
            <th>Date renouvellement</th>
            <th>Ancienne fin</th>
            <th>Nouvelle fin</th>
            <th>Montant</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="historique in historiqueRenouvellements" :key="historique.id">
            <td>{{ historique.date_renouvellement }}</td>

            <td>{{ historique.ancienne_date_fin }}</td>

            <td>{{ historique.nouvelle_date_fin }}</td>

            <td>{{ historique.montant }} DH</td>
          </tr>

          <tr v-if="historiqueRenouvellements.length === 0">
            <td colspan="4" class="text-center">Aucun renouvellement trouvé.</td>
          </tr>
        </tbody>
      </v-table>

      <template #actions>
        <v-spacer />

        <v-btn color="primary" @click="dialogHistorique = false"> Fermer </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogSupprimer" title="Supprimer un abonnement">
      <p class="text-body-1">
        Voulez-vous vraiment supprimer l'abonnement :

        <strong>
          {{ abonnementASupprimer?.reference }}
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
