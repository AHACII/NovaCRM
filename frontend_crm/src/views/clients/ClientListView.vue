<script setup>
import { ref, computed, onMounted } from 'vue'

import clientService from '@/services/clientService'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import ClientForm from '@/components/ClientForm.vue'

import BaseSnackbar from '@/components/BaseSnackbar.vue'

import { usePermissions } from '@/composables/usePermissions'

const { hasPermission } = usePermissions()

const canCreate = computed(() => hasPermission('client.create'))
const canUpdate = computed(() => hasPermission('client.update'))
const canDelete = computed(() => hasPermission('client.delete'))

const totalEnAttente = ref(0)

const totalRembourse = ref(0)

const search = ref('')

const statut = ref('Tous')

const tri = ref('')

const dialogAjouter = ref(false)

const clientId = ref(null)
const modeEdition = ref(false)

const dialogSupprimer = ref(false)
const clientASupprimer = ref(null)

const dialogHistorique = ref(false)

const historiqueRenouvellements = ref([])

const dialogHistoriquePaiements = ref(false)

const historiquePaiements = ref([])

const totalFacture = ref(0)

const totalPaye = ref(0)

const resteAPayer = ref(0)

const snackbar = ref(false)

const snackbarMessage = ref('')

const snackbarColor = ref('success')

const client = ref({
  nom: '',
  prenom: '',
  email: '',
  ville: '',
  telephone: '',
  type_identifiant: 'MAC',
  valeur_identifiant: '',
  statut: 'Actif',
  notes: '',
})

const ouvrirWhatsApp = (client) => {
  let message = `Bonjour ${client.prenom} ${client.nom},`

  if (!client.abonnements?.length) {
    message += `

Vous ne disposez actuellement d'aucun abonnement.

Notre équipe reste à votre disposition si vous souhaitez souscrire à un nouvel abonnement.

Cordialement,
NovaCRM`
  } else {
    const abonnement = client.abonnements[0]

    const aujourdHui = new Date()
    aujourdHui.setHours(0, 0, 0, 0)

    const expiration = new Date(abonnement.date_fin)
    expiration.setHours(0, 0, 0, 0)

    const difference = Math.round((expiration - aujourdHui) / (1000 * 60 * 60 * 24))

    if (difference === 7) {
      message += `

Nous vous informons que votre abonnement ${abonnement.type} arrivera à expiration dans 7 jours.

Date d'expiration : ${abonnement.date_fin}

Afin d'éviter toute interruption de service, nous vous invitons à procéder à son renouvellement.

Merci de votre confiance.

L'équipe NovaCRM`
    } else if (difference === 0) {
      message += `

Votre abonnement ${abonnement.type} expire aujourd'hui.

Nous vous invitons à le renouveler dès aujourd'hui afin de continuer à profiter du service sans interruption.

Merci.

L'équipe NovaCRM`
    } else if (difference < 0) {
      message += `

Votre abonnement ${abonnement.type} est déjà expiré.

Nous restons à votre disposition pour son renouvellement.

L'équipe NovaCRM`
    } else {
      message += `

Nous vous rappelons que votre abonnement ${abonnement.type} arrivera prochainement à expiration.

Date d'expiration : ${abonnement.date_fin}

N'hésitez pas à nous contacter pour son renouvellement.

Merci.

L'équipe NovaCRM`
    }
  }

  const numero = client.telephone.replace(/\D/g, '')

  window.open(`https://wa.me/212${numero}?text=${encodeURIComponent(message)}`, '_blank')
}

const headers = [
  { title: 'Nom', key: 'nom' },
  { title: 'Prénom', key: 'prenom' },
  { title: 'Téléphone', key: 'telephone' },
  { title: 'Email', key: 'email' },
  { title: 'Revendeur', key: 'revendeur' },
  { title: 'Expiration', key: 'date_fin' },
  { title: 'Statut', key: 'statut_abonnement' },
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
    align: 'center',
  },
]

const clients = ref([])
const initialiserClient = () => {
  client.value = {
    nom: '',
    prenom: '',
    email: '',
    ville: '',
    telephone: '',
    type_identifiant: 'MAC',
    valeur_identifiant: '',
    statut: 'Actif',
    notes: '',
  }
}

const clientForm = ref(null)

const chargerClients = async () => {
  try {
    clients.value = await clientService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des clients :', error)
  }
}

onMounted(() => {
  chargerClients()
})

const clientsFiltres = computed(() => {
  let liste = [...clients.value]

  if (search.value) {
    liste = liste.filter((client) =>
      `${client.nom ?? ''} ${client.prenom ?? ''}`
        .toLowerCase()
        .includes(search.value.toLowerCase()),
    )
  }

  if (statut.value !== 'Tous') {
    liste = liste.filter((client) => {
      if (!client.abonnements?.length) return false

      return client.abonnements[0].statut === statut.value
    })
  }

  if (tri.value) {
    liste.sort((a, b) => {
      const dateA = a.abonnements?.length
        ? new Date(a.abonnements[0].date_fin)
        : new Date(8640000000000000)

      const dateB = b.abonnements?.length
        ? new Date(b.abonnements[0].date_fin)
        : new Date(8640000000000000)

      return tri.value === 'asc' ? dateA - dateB : dateB - dateA
    })
  }

  return liste
})

const ajouterClient = () => {
  modeEdition.value = false

  clientId.value = null

  initialiserClient()

  dialogAjouter.value = true
}

const modifierClient = (selectedClient) => {
  clientId.value = selectedClient.id

  client.value = JSON.parse(JSON.stringify(selectedClient))

  modeEdition.value = true

  dialogAjouter.value = true
}

const supprimerClient = (client) => {
  clientASupprimer.value = client
  dialogSupprimer.value = true
}

const confirmerSuppression = async () => {
  try {
    await clientService.remove(clientASupprimer.value.id)

    await chargerClients()

    dialogSupprimer.value = false

    clientASupprimer.value = null

    snackbarMessage.value = 'Client supprimé avec succès'

    snackbarColor.value = 'success'

    snackbar.value = true
  } catch (error) {
    console.error('Erreur lors de la suppression du client :', error)
    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const ouvrirHistorique = async (client) => {
  try {
    historiqueRenouvellements.value = await clientService.getHistoriqueRenouvellements(client.id)

    dialogHistorique.value = true
  } catch (error) {
    console.error("Erreur lors du chargement de l'historique des renouvellements :", error)
  }
}

const ouvrirHistoriquePaiements = async (client) => {
  try {
    const data = await clientService.getHistoriquePaiements(client.id)

    historiquePaiements.value = data.paiements

    totalFacture.value = data.total_facture

    totalPaye.value = data.total_paye

    totalEnAttente.value = data.total_en_attente

    totalRembourse.value = data.total_rembourse

    resteAPayer.value = data.reste_a_payer

    dialogHistoriquePaiements.value = true
  } catch (error) {
    console.error("Erreur lors du chargement de l'historique des paiements :", error)
  }
}

const enregistrerClient = async () => {
  const result = await clientForm.value.validate()

  if (!result.valid) {
    return
  }

  try {
    if (modeEdition.value) {
      await clientService.update(clientId.value, client.value)
      snackbarMessage.value = 'Client modifié avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    } else {
      await clientService.create(client.value)
      snackbarMessage.value = 'Client ajouté avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    }

    await chargerClients()

    dialogAjouter.value = false

    modeEdition.value = false

    clientId.value = null

    initialiserClient()
  } catch (error) {
    console.error('Erreur lors de l’enregistrement du client :', error)
    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}
</script>

<template>
  <v-container fluid class="pa-6">
    <AppPageHeader
      title="Clients"
      subtitle="Géstion des clients"
      button-text="Ajouter un client"
      :show-button="canCreate"
      @add="ajouterClient"
    />

    <BaseSearch v-model="search" placeholder="Rechercher un client..." class="mb-6" />
    <v-row class="mb-4">
      <v-col cols="12" md="6">
        <v-select
          v-model="statut"
          label="Filtrer par statut"
          variant="outlined"
          density="comfortable"
          :items="['Tous', 'Actif', 'Expiré', 'En attente']"
        />
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="tri"
          label="Trier par expiration"
          variant="outlined"
          density="comfortable"
          :items="[
            { title: 'Aucun', value: '' },
            { title: 'Plus proche', value: 'asc' },
            { title: 'Plus lointaine', value: 'desc' },
          ]"
        />
      </v-col>
    </v-row>

    <BaseTable
      :headers="headers"
      :items="clientsFiltres"
      @edit="modifierClient"
      @delete="supprimerClient"
    >
      <template #[`item.revendeur`]="{ item }">
        <span v-if="item.abonnements?.length">
          {{ item.abonnements[0].revendeur?.nom }}
        </span>

        <v-chip v-else color="grey" size="small"> Non abonné </v-chip>
      </template>

      <template #[`item.date_fin`]="{ item }">
        <span v-if="item.abonnements?.length">
          {{ item.abonnements[0].date_fin }}
        </span>

        <v-chip v-else color="grey" size="small"> Non abonné </v-chip>
      </template>

      <template #[`item.statut_abonnement`]="{ item }">
        <v-chip
          v-if="item.abonnements?.length"
          :color="
            item.abonnements[0].statut === 'Actif'
              ? 'green'
              : item.abonnements[0].statut === 'En attente'
                ? 'orange'
                : 'red'
          "
          size="small"
        >
          {{ item.abonnements[0].statut }}
        </v-chip>

        <v-chip v-else color="grey" size="small"> Non abonné </v-chip>
      </template>

      <template #[`item.actions`]="{ item }">
        <v-btn icon variant="text" color="success" @click="ouvrirWhatsApp(item)">
          <v-icon>mdi-whatsapp</v-icon>
        </v-btn>
        <v-btn icon variant="text" color="info" @click="ouvrirHistorique(item)">
          <v-icon>mdi-history</v-icon>
        </v-btn>

        <v-btn icon variant="text" color="teal" @click="ouvrirHistoriquePaiements(item)">
          <v-icon>mdi-cash-multiple</v-icon>
        </v-btn>

        <v-btn v-if="canUpdate" icon variant="text" color="primary" @click="modifierClient(item)">
          <v-icon>mdi-pencil</v-icon>
        </v-btn>

        <v-btn v-if="canDelete" icon variant="text" color="error" @click="supprimerClient(item)">
          <v-icon>mdi-delete</v-icon>
        </v-btn>
      </template>
    </BaseTable>

    <BaseDialog
      v-model="dialogAjouter"
      :title="modeEdition ? 'Modifier le client' : 'Ajouter un client'"
    >
      <ClientForm ref="clientForm" v-model="client" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrerClient">
          {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogSupprimer" title="Supprimer un client">
      <p class="text-body-1">
        Voulez-vous vraiment supprimer le client :

        <strong> {{ clientASupprimer?.nom }} {{ clientASupprimer?.prenom }} </strong>
        ?
      </p>

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogSupprimer = false"> Annuler </v-btn>

        <v-btn color="error" @click="confirmerSuppression"> Supprimer </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogHistorique" title="Historique des renouvellements">
      <v-table>
        <thead>
          <tr>
            <th>Référence</th>
            <th>Type</th>
            <th>Ancienne expiration</th>
            <th>Nouvelle expiration</th>
            <th>Date de renouvellement</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="historique in historiqueRenouvellements" :key="historique.id">
            <td>{{ historique.reference }}</td>
            <td>{{ historique.type }}</td>
            <td>{{ historique.ancienne_date_fin }}</td>
            <td>{{ historique.nouvelle_date_fin }}</td>
            <td>{{ historique.date_renouvellement }}</td>
          </tr>

          <tr v-if="historiqueRenouvellements.length === 0">
            <td colspan="5" class="text-center">Aucun renouvellement trouvé.</td>
          </tr>
        </tbody>
      </v-table>

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogHistorique = false"> Fermer </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogHistoriquePaiements" title="Historique des paiements">
      <v-row class="mb-4">
        <v-col cols="12" md="4">
          <v-card color="blue-lighten-5" elevation="2">
            <v-card-text class="d-flex align-center">
              <v-icon color="blue" size="36" class="me-3"> mdi-cash-multiple </v-icon>

              <div>
                <div class="text-caption">Total facturé</div>

                <div class="text-h6 font-weight-bold">{{ Number(totalFacture).toFixed(2) }} DH</div>
              </div>
            </v-card-text>
          </v-card>
        </v-col>

        <v-col cols="12" md="4">
          <v-card color="green-lighten-5" elevation="2">
            <v-card-text class="d-flex align-center">
              <v-icon color="green" size="36" class="me-3"> mdi-check-circle </v-icon>

              <div>
                <div class="text-caption">Total payé</div>

                <div class="text-h6 font-weight-bold">{{ Number(totalPaye).toFixed(2) }} DH</div>
              </div>
            </v-card-text>
          </v-card>
        </v-col>

        <v-col cols="12" md="4">
          <v-card color="amber-lighten-5" elevation="2">
            <v-card-text class="d-flex align-center">
              <v-icon color="orange" size="36" class="me-3"> mdi-timer-sand </v-icon>

              <div>
                <div class="text-caption">Paiements en attente</div>

                <div class="text-h6 font-weight-bold">
                  {{ Number(totalEnAttente).toFixed(2) }} DH
                </div>
              </div>
            </v-card-text>
          </v-card>
        </v-col>

        <v-col cols="12" md="6">
          <v-card color="red-lighten-5" elevation="2">
            <v-card-text class="d-flex align-center">
              <v-icon color="red" size="36" class="me-3"> mdi-cash-refund </v-icon>

              <div>
                <div class="text-caption">Total remboursé</div>

                <div class="text-h6 font-weight-bold">
                  {{ Number(totalRembourse).toFixed(2) }} DH
                </div>
              </div>
            </v-card-text>
          </v-card>
        </v-col>

        <v-col cols="12" md="6">
          <v-card color="deep-orange-lighten-5" elevation="2">
            <v-card-text class="d-flex align-center">
              <v-icon color="deep-orange" size="36" class="me-3"> mdi-alert-circle </v-icon>

              <div>
                <div class="text-caption">Reste à payer</div>

                <div class="text-h6 font-weight-bold">{{ Number(resteAPayer).toFixed(2) }} DH</div>
              </div>
            </v-card-text>
          </v-card>
        </v-col>
      </v-row>
      <v-table>
        <thead>
          <tr>
            <th>Référence</th>
            <th>Abonnement</th>
            <th>Type</th>
            <th>Montant payé</th>
            <th>Mode</th>
            <th>Date</th>
            <th>Statut</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="paiement in historiquePaiements" :key="paiement.id">
            <td>{{ paiement.reference }}</td>
            <td>{{ paiement.abonnement_reference }}</td>
            <td>{{ paiement.abonnement_type }}</td>
            <td>{{ paiement.montant }} DH</td>
            <td>{{ paiement.mode_paiement }}</td>
            <td>{{ paiement.date_paiement }}</td>
            <td>{{ paiement.statut }}</td>
          </tr>

          <tr v-if="historiquePaiements.length === 0">
            <td colspan="7" class="text-center">Aucun paiement trouvé.</td>
          </tr>
        </tbody>
      </v-table>

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogHistoriquePaiements = false"> Fermer </v-btn>
      </template>
    </BaseDialog>
  </v-container>

  <BaseSnackbar v-model="snackbar" :message="snackbarMessage" :color="snackbarColor" />
</template>
