<script setup>
import { ref, computed, onMounted } from 'vue'

import revendeurService from '@/services/revendeurService'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import RevendeurForm from '@/components/RevendeurForm.vue'

import BaseSnackbar from '@/components/BaseSnackbar.vue'

import { usePermissions } from '@/composables/usePermissions'

const { hasPermission } = usePermissions()

const canCreate = computed(() => hasPermission('revendeur.create'))
const canUpdate = computed(() => hasPermission('revendeur.update'))
const canDelete = computed(() => hasPermission('revendeur.delete'))

const search = ref('')

const dialogAjouter = ref(false)

const revendeurId = ref(null)
const modeEdition = ref(false)

const dialogSupprimer = ref(false)
const revendeurASupprimer = ref(null)

const dialogCredit = ref(false)

const dialogHistorique = ref(false)

const mouvementsCredit = ref([])

const revendeurCredit = ref(null)

const snackbar = ref(false)

const snackbarMessage = ref('')

const snackbarColor = ref('success')

const credit = ref({
  montant: null,
  description: '',
})

const revendeur = ref({})

const dialogPaiements = ref(false)

const paiements = ref([])

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('fr-FR')
}

const initialiserRevendeur = () => {
  revendeur.value = {
    nom: '',
    email: '',
    telephone: '',
    credit_disponible: 0,
  }
}

initialiserRevendeur()

const headers = [
  {
    title: 'Nom',
    key: 'nom',
  },
  {
    title: 'Téléphone',
    key: 'telephone',
  },
  {
    title: 'Email',
    key: 'email',
  },
  {
    title: 'Crédit disponible',
    key: 'credit_disponible',
  },
  {
    title: 'Clients',
    key: 'nombre_clients',
  },
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
    align: 'center',
  },
]

const revendeurs = ref([])

const revendeurForm = ref(null)

const chargerRevendeurs = async () => {
  try {
    revendeurs.value = await revendeurService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des revendeurs :', error)
  }
}

onMounted(() => {
  chargerRevendeurs()
})

const revendeursFiltres = computed(() => {
  if (!search.value) {
    return revendeurs.value
  }

  return revendeurs.value.filter((revendeur) =>
    revendeur.nom.toLowerCase().includes(search.value.toLowerCase()),
  )
})

const ajouterRevendeur = () => {
  modeEdition.value = false

  revendeurId.value = null

  initialiserRevendeur()

  dialogAjouter.value = true
}

const modifierRevendeur = (item) => {
  revendeurId.value = item.id

  revendeur.value = JSON.parse(JSON.stringify(item))

  modeEdition.value = true

  dialogAjouter.value = true
}

const supprimerRevendeur = (item) => {
  revendeurASupprimer.value = item

  dialogSupprimer.value = true
}

const confirmerSuppression = async () => {
  try {
    await revendeurService.remove(revendeurASupprimer.value.id)

    snackbarMessage.value = 'Revendeur supprimé avec succès'

    snackbarColor.value = 'success'

    snackbar.value = true

    await chargerRevendeurs()

    dialogSupprimer.value = false

    revendeurASupprimer.value = null
  } catch (error) {
    console.error('Erreur lors de la suppression du revendeur :', error)
    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const ouvrirDialogCredit = (item) => {
  revendeurCredit.value = item

  credit.value = {
    montant: null,
    description: '',
  }

  dialogCredit.value = true
}

const alimenterCredit = async () => {
  try {
    await revendeurService.alimenterCredit(revendeurCredit.value.id, credit.value)

    await chargerRevendeurs()

    dialogCredit.value = false
  } catch (error) {
    console.error("Erreur lors de l'alimentation du crédit :", error)
  }
}

const ouvrirHistorique = async (item) => {
  try {
    mouvementsCredit.value = await revendeurService.getMouvementsCredit(item.id)

    dialogHistorique.value = true
  } catch (error) {
    console.error("Erreur lors du chargement de l'historique :", error)
  }
}

const ouvrirPaiements = async (item) => {
  try {
    paiements.value = await revendeurService.getPaiements(item.id)

    dialogPaiements.value = true
  } catch (error) {
    console.error('Erreur lors du chargement des paiements :', error)
  }
}

const enregistrerRevendeur = async () => {
  const result = await revendeurForm.value.validate()

  if (!result.valid) {
    return
  }

  try {
    if (modeEdition.value) {
      await revendeurService.update(revendeurId.value, revendeur.value)
      snackbarMessage.value = 'Revendeur modifié avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    } else {
      await revendeurService.create(revendeur.value)
      snackbarMessage.value = 'Revendeur ajouté avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    }

    await chargerRevendeurs()

    dialogAjouter.value = false

    modeEdition.value = false

    revendeurId.value = null

    initialiserRevendeur()
  } catch (error) {
    console.error("Erreur lors de l'enregistrement du revendeur :", error)

    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}
</script>

<template>
  <v-container fluid class="pa-6">
    <AppPageHeader
      title="Revendeurs"
      subtitle="Gestion des revendeurs"
      button-text="Ajouter un revendeur"
      :show-button="canCreate"
      @add="ajouterRevendeur"
    />

    <BaseSearch v-model="search" placeholder="Rechercher un revendeur..." class="mb-6" />

    <BaseTable
      :headers="headers"
      :items="revendeursFiltres"
      @edit="modifierRevendeur"
      @delete="supprimerRevendeur"
    >
      <template #[`item.credit_disponible`]="{ item }">
        <v-chip
          :color="
            item.credit_disponible > 1000 ? 'green' : item.credit_disponible > 0 ? 'orange' : 'red'
          "
          variant="tonal"
          size="small"
        >
          {{ Number(item.credit_disponible).toFixed(2) }} DH
        </v-chip>
      </template>

      <template #[`item.nombre_clients`]="{ item }">
        {{ item.abonnements ? [...new Set(item.abonnements.map((a) => a.client_id))].length : 0 }}
      </template>

      <template #[`item.actions`]="{ item }">
        <v-btn
          v-if="canUpdate"
          icon="mdi-pencil"
          size="small"
          variant="text"
          color="primary"
          @click="modifierRevendeur(item)"
        />

        <v-btn
          v-if="canUpdate"
          icon="mdi-cash-plus"
          size="small"
          variant="text"
          color="success"
          @click="ouvrirDialogCredit(item)"
        />

        <v-btn
          icon="mdi-history"
          size="small"
          variant="text"
          color="secondary"
          @click="ouvrirHistorique(item)"
        />

        <v-btn
          icon="mdi-cash"
          size="small"
          variant="text"
          color="info"
          @click="ouvrirPaiements(item)"
        />

        <v-btn
          v-if="canDelete"
          icon="mdi-delete"
          size="small"
          variant="text"
          color="error"
          @click="supprimerRevendeur(item)"
        />
      </template>
    </BaseTable>

    <BaseDialog
      v-model="dialogAjouter"
      :title="modeEdition ? 'Modifier le revendeur' : 'Ajouter un revendeur'"
    >
      <RevendeurForm ref="revendeurForm" v-model="revendeur" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrerRevendeur">
          {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogCredit" title="Alimenter le crédit">
      <v-text-field v-model="credit.montant" label="Montant" type="number" variant="outlined" />

      <v-textarea
        v-model="credit.description"
        label="Description (optionnelle)"
        variant="outlined"
        rows="3"
      />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogCredit = false"> Annuler </v-btn>

        <v-btn color="success" @click="alimenterCredit"> Alimenter </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog
      v-model="dialogHistorique"
      title="Historique des mouvements de crédit"
      max-width="900"
    >
      <v-table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Montant</th>
            <th>Description</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="mouvement in mouvementsCredit" :key="mouvement.id">
            <td>{{ formatDate(mouvement.date_mouvement) }}</td>

            <td>
              <v-chip
                size="small"
                variant="tonal"
                :color="
                  mouvement.type === 'Alimentation'
                    ? 'success'
                    : mouvement.type === 'Déduction' || mouvement.type === 'Débit'
                      ? 'error'
                      : 'warning'
                "
              >
                {{ mouvement.type }}
              </v-chip>
            </td>

            <td>
              <span
                :class="
                  mouvement.type === 'Alimentation'
                    ? 'text-success font-weight-bold'
                    : mouvement.type === 'Déduction'
                      ? 'text-error font-weight-bold'
                      : 'text-warning font-weight-bold'
                "
              >
                {{ mouvement.type === 'Déduction' || mouvement.type === 'Débit' ? '-' : '+' }}
                {{ Number(mouvement.montant).toFixed(2) }} DH
              </span>
            </td>

            <td>
              {{ mouvement.description || '-' }}
            </td>
          </tr>

          <tr v-if="mouvementsCredit.length === 0">
            <td colspan="4" class="text-center text-grey">Aucun mouvement de crédit.</td>
          </tr>
        </tbody>
      </v-table>

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogHistorique = false"> Fermer </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogPaiements" title="Historique des paiements" max-width="1000">
      <v-table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Client</th>
            <th>Abonnement</th>
            <th>Montant</th>
            <th>Mode</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="paiement in paiements" :key="paiement.id">
            <td>{{ formatDate(paiement.date_paiement) }}</td>

            <td>
              {{ paiement.abonnement?.client?.nom }}
              {{ paiement.abonnement?.client?.prenom }}
            </td>

            <td>
              <div class="font-weight-medium">
                {{ paiement.abonnement?.reference }}
              </div>

              <div class="text-caption text-grey">
                {{ paiement.abonnement?.type }}
              </div>
            </td>

            <td>
              <span class="text-success font-weight-bold">
                {{ Number(paiement.montant).toFixed(2) }} DH
              </span>
            </td>

            <td>
              {{ paiement.mode_paiement }}
            </td>
          </tr>

          <tr v-if="paiements.length === 0">
            <td colspan="5" class="text-center text-grey">Aucun paiement trouvé.</td>
          </tr>
        </tbody>
      </v-table>

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogPaiements = false"> Fermer </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogSupprimer" title="Supprimer un revendeur">
      <p class="text-body-1">
        Voulez-vous vraiment supprimer le revendeur :

        <strong>
          {{ revendeurASupprimer?.nom }}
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
