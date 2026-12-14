<script setup>
import { ref, computed, onMounted } from 'vue'

import fournisseurService from '@/services/fournisseurService'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import FournisseurForm from '@/components/FournisseurForm.vue'
import BaseSnackbar from '@/components/BaseSnackbar.vue'

import { usePermissions } from '@/composables/usePermissions'

const { hasPermission } = usePermissions()

const canCreate = computed(() => hasPermission('fournisseur.create'))
const canUpdate = computed(() => hasPermission('fournisseur.update'))
const canDelete = computed(() => hasPermission('fournisseur.delete'))

const search = ref('')

const dialogAjouter = ref(false)

const fournisseurId = ref(null)
const modeEdition = ref(false)

const dialogSupprimer = ref(false)

const dialogCredit = ref(false)
const dialogHistorique = ref(false)

const mouvementsCredit = ref([])

const montantCredit = ref(0)
const descriptionCredit = ref('')

const dialogPaiements = ref(false)

const paiements = ref([])

const snackbar = ref(false)

const snackbarMessage = ref('')

const snackbarColor = ref('success')

const fournisseurASupprimer = ref(null)

const fournisseur = ref({})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('fr-FR')
}

const initialiserFournisseur = () => {
  fournisseur.value = {
    nom: '',
    email: '',
    telephone: '',
    credit_disponible: 0,
  }
}

initialiserFournisseur()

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
    title: 'Abonnements',
    key: 'abonnements',
  },
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
    align: 'center',
  },
]

const fournisseurs = ref([])

const fournisseurForm = ref(null)

const chargerFournisseurs = async () => {
  try {
    fournisseurs.value = await fournisseurService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des fournisseurs :', error)
  }
}

onMounted(() => {
  chargerFournisseurs()
})

const fournisseursFiltres = computed(() => {
  if (!search.value) {
    return fournisseurs.value
  }

  return fournisseurs.value.filter((fournisseur) =>
    fournisseur.nom.toLowerCase().includes(search.value.toLowerCase()),
  )
})

const ajouterFournisseur = () => {
  modeEdition.value = false

  fournisseurId.value = null

  initialiserFournisseur()

  dialogAjouter.value = true
}

const modifierFournisseur = (item) => {
  fournisseurId.value = item.id

  fournisseur.value = JSON.parse(JSON.stringify(item))

  modeEdition.value = true

  dialogAjouter.value = true
}

const supprimerFournisseur = (item) => {
  fournisseurASupprimer.value = item

  dialogSupprimer.value = true
}

const confirmerSuppression = async () => {
  try {
    await fournisseurService.remove(fournisseurASupprimer.value.id)

    await chargerFournisseurs()

    dialogSupprimer.value = false

    fournisseurASupprimer.value = null

    snackbarMessage.value = 'Fournisseur supprimé avec succès'

    snackbarColor.value = 'success'

    snackbar.value = true
  } catch (error) {
    console.error('Erreur lors de la suppression du fournisseur :', error)

    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const ouvrirDialogueCredit = (item) => {
  fournisseurASupprimer.value = item

  montantCredit.value = 0
  descriptionCredit.value = ''

  dialogCredit.value = true
}

const confirmerAlimentation = async () => {
  try {
    await fournisseurService.alimenterCredit(fournisseurASupprimer.value.id, {
      montant: montantCredit.value,
      description: descriptionCredit.value,
    })

    await chargerFournisseurs()

    dialogCredit.value = false
  } catch (error) {
    console.error(error)
  }
}

const ouvrirHistorique = async (item) => {
  try {
    mouvementsCredit.value = await fournisseurService.getMouvementsCredit(item.id)

    dialogHistorique.value = true
  } catch (error) {
    console.error(error)
  }
}

const ouvrirPaiements = async (item) => {
  try {
    paiements.value = await fournisseurService.getPaiements(item.id)

    dialogPaiements.value = true
  } catch (error) {
    console.error('Erreur lors du chargement des paiements :', error)
  }
}

const enregistrerFournisseur = async () => {
  const result = await fournisseurForm.value.validate()

  if (!result.valid) {
    return
  }

  try {
    if (modeEdition.value) {
      await fournisseurService.update(fournisseurId.value, fournisseur.value)

      snackbarMessage.value = 'Fournisseur modifié avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    } else {
      await fournisseurService.create(fournisseur.value)

      snackbarMessage.value = 'Fournisseur ajouté avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    }

    await chargerFournisseurs()

    dialogAjouter.value = false

    modeEdition.value = false

    fournisseurId.value = null

    initialiserFournisseur()
  } catch (error) {
    console.error("Erreur lors de l'enregistrement du fournisseur :", error)

    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}
</script>

<template>
  <v-container fluid class="pa-6">
    <AppPageHeader
      title="Fournisseurs"
      subtitle="Gestion des fournisseurs"
      button-text="Ajouter un fournisseur"
      :show-button="canCreate"
      @add="ajouterFournisseur"
    />

    <BaseSearch v-model="search" placeholder="Rechercher un fournisseur..." class="mb-6" />

    <BaseTable :headers="headers" :items="fournisseursFiltres">
      <template #item.credit_disponible="{ item }">
        <v-chip color="success"> {{ item.credit_disponible }} DH </v-chip>
      </template>

      <template #item.abonnements="{ item }">
        {{ item.abonnements?.length ?? 0 }}
      </template>

      <template #item.actions="{ item }">
        <v-btn
          v-if="canUpdate"
          icon="mdi-pencil"
          size="small"
          variant="text"
          color="primary"
          @click="modifierFournisseur(item)"
        />

        <v-btn
          v-if="canUpdate"
          icon="mdi-cash-plus"
          size="small"
          variant="text"
          color="success"
          @click="ouvrirDialogueCredit(item)"
        />

        <v-btn
          icon="mdi-history"
          size="small"
          variant="text"
          color="info"
          @click="ouvrirHistorique(item)"
        />

        <v-btn
          icon="mdi-cash"
          size="small"
          variant="text"
          color="primary"
          @click="ouvrirPaiements(item)"
        />

        <v-btn
          v-if="canDelete"
          icon="mdi-delete"
          size="small"
          variant="text"
          color="error"
          @click="supprimerFournisseur(item)"
        />
      </template>
    </BaseTable>

    <BaseDialog
      v-model="dialogAjouter"
      :title="modeEdition ? 'Modifier le fournisseur' : 'Ajouter un fournisseur'"
    >
      <FournisseurForm ref="fournisseurForm" v-model="fournisseur" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrerFournisseur">
          {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogCredit" title="Alimenter le crédit">
      <v-text-field v-model="montantCredit" label="Montant" type="number" variant="outlined" />

      <v-text-field v-model="descriptionCredit" label="Description" variant="outlined" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogCredit = false"> Annuler </v-btn>

        <v-btn color="success" @click="confirmerAlimentation"> Alimenter </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogHistorique" title="Historique des mouvements" max-width="800">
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
            <td>
              {{ formatDate(mouvement.date_mouvement) }}
            </td>

            <td>
              <v-chip
                :color="
                  mouvement.type === 'Alimentation'
                    ? 'success'
                    : mouvement.type === 'Déduction'
                      ? 'error'
                      : 'warning'
                "
              >
                {{ mouvement.type }}
              </v-chip>
            </td>

            <td>{{ mouvement.montant }} DH</td>

            <td>
              {{ mouvement.description || '-' }}
            </td>
          </tr>
        </tbody>
      </v-table>

      <template #actions>
        <v-spacer />

        <v-btn color="primary" @click="dialogHistorique = false"> Fermer </v-btn>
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

              <div class="text-grey text-caption">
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

    <BaseDialog v-model="dialogSupprimer" title="Supprimer un fournisseur">
      <p class="text-body-1">
        Voulez-vous vraiment supprimer le fournisseur :

        <strong>{{ fournisseurASupprimer?.nom }}</strong> ?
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
