<script setup>
import { ref, computed, onMounted } from 'vue'

import notificationService from '@/services/notificationService'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import NotificationForm from '@/components/NotificationForm.vue'
import BaseSnackbar from '@/components/BaseSnackbar.vue'

import { usePermissions } from '@/composables/usePermissions'

const { hasPermission } = usePermissions()

const canCreate = computed(() => hasPermission('notification.create'))
const canUpdate = computed(() => hasPermission('notification.update'))
const canDelete = computed(() => hasPermission('notification.delete'))

const search = ref('')

const type = ref('Tous')

const statut = ref('Tous')

const dialogAjouter = ref(false)

const notificationId = ref(null)

const modeEdition = ref(false)

const dialogSupprimer = ref(false)

const notificationASupprimer = ref(null)

const notificationForm = ref(null)

const snackbar = ref(false)

const snackbarMessage = ref('')

const snackbarColor = ref('success')

const notification = ref({
  client_id: null,
  titre: '',
  message: '',
  type: 'Information',
  lu: false,
  date_notification: '',
})

const notifications = ref([])

const headers = [
  { title: 'Client', key: 'client' },
  { title: 'Titre', key: 'titre' },
  { title: 'Type', key: 'type' },
  { title: 'Date', key: 'date_notification' },
  { title: 'Statut', key: 'lu' },
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
    align: 'center',
  },
]

const initialiserNotification = () => {
  notification.value = {
    client_id: null,
    titre: '',
    message: '',
    type: 'Information',
    lu: false,
    date_notification: '',
  }
}

const chargerNotifications = async () => {
  const result = await notificationForm.value.validate()

  if (!result.valid) {
    return
  }
  try {
    notifications.value = await notificationService.getAll()
  } catch (error) {
    console.error('Erreur lors du chargement des notifications :', error)
  }
}

onMounted(() => {
  chargerNotifications()
})

const notificationsFiltrees = computed(() => {
  let liste = [...notifications.value]

  if (search.value) {
    liste = liste.filter((notification) =>
      `${notification.titre ?? ''} ${notification.client?.nom ?? ''} ${notification.client?.prenom ?? ''}`
        .toLowerCase()
        .includes(search.value.toLowerCase()),
    )
  }

  if (type.value !== 'Tous') {
    liste = liste.filter((notification) => notification.type === type.value)
  }

  if (statut.value !== 'Tous') {
    liste = liste.filter((notification) =>
      statut.value === 'Lues' ? notification.lu : !notification.lu,
    )
  }

  return liste
})

const ajouterNotification = () => {
  modeEdition.value = false

  notificationId.value = null

  initialiserNotification()

  dialogAjouter.value = true
}

const modifierNotification = (item) => {
  notificationId.value = item.id

  notification.value = JSON.parse(JSON.stringify(item))

  modeEdition.value = true

  dialogAjouter.value = true
}

const supprimerNotification = (item) => {
  notificationASupprimer.value = item

  dialogSupprimer.value = true
}

const confirmerSuppression = async () => {
  try {
    await notificationService.remove(notificationASupprimer.value.id)

    await chargerNotifications()

    dialogSupprimer.value = false

    notificationASupprimer.value = null

    snackbarMessage.value = 'Notification supprimée avec succès'

    snackbarColor.value = 'success'

    snackbar.value = true
  } catch (error) {
    console.error('Erreur lors de la suppression de la notification :', error)

    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const enregistrerNotification = async () => {
  try {
    if (modeEdition.value) {
      await notificationService.update(notificationId.value, notification.value)

      snackbarMessage.value = 'Notification modifiée avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    } else {
      await notificationService.create(notification.value)

      snackbarMessage.value = 'Notification ajoutée avec succès'

      snackbarColor.value = 'success'

      snackbar.value = true
    }

    await chargerNotifications()

    dialogAjouter.value = false

    modeEdition.value = false

    notificationId.value = null

    initialiserNotification()
  } catch (error) {
    console.error("Erreur lors de l'enregistrement de la notification :", error)

    snackbarMessage.value = "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}
</script>
<template>
  <v-container fluid class="pa-6">
    <AppPageHeader
      title="Notifications"
      subtitle="Gestion des notifications"
      button-text="Ajouter une notification"
      :show-button="canCreate"
      @add="ajouterNotification"
    />

    <BaseSearch v-model="search" placeholder="Rechercher une notification..." class="mb-6" />

    <v-row class="mb-4">
      <v-col cols="12" md="6">
        <v-select
          v-model="type"
          label="Filtrer par type"
          variant="outlined"
          density="comfortable"
          :items="['Tous', 'Expiration', 'Paiement', 'Renouvellement', 'Information']"
        />
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="statut"
          label="Filtrer par statut"
          variant="outlined"
          density="comfortable"
          :items="['Tous', 'Lues', 'Non lues']"
        />
      </v-col>
    </v-row>

    <BaseTable :headers="headers" :items="notificationsFiltrees">
      <template #[`item.client`]="{ item }">
        {{ item.client?.nom }} {{ item.client?.prenom }}
      </template>

      <template #[`item.type`]="{ item }">
        <v-chip
          :color="
            item.type === 'Expiration'
              ? 'red'
              : item.type === 'Paiement'
                ? 'green'
                : item.type === 'Renouvellement'
                  ? 'orange'
                  : 'blue'
          "
          size="small"
        >
          {{ item.type }}
        </v-chip>
      </template>

      <template #[`item.lu`]="{ item }">
        <v-chip :color="item.lu ? 'green' : 'orange'" size="small">
          {{ item.lu ? 'Lue' : 'Non lue' }}
        </v-chip>
      </template>

      <template #[`item.actions`]="{ item }">
        <v-btn
          v-if="canUpdate"
          icon
          variant="text"
          color="primary"
          @click="modifierNotification(item)"
        >
          <v-icon>mdi-pencil</v-icon>
        </v-btn>

        <v-btn
          v-if="canDelete"
          icon
          variant="text"
          color="error"
          @click="supprimerNotification(item)"
        >
          <v-icon>mdi-delete</v-icon>
        </v-btn>
      </template>
    </BaseTable>

    <BaseDialog
      v-model="dialogAjouter"
      :title="modeEdition ? 'Modifier la notification' : 'Ajouter une notification'"
    >
      <NotificationForm ref="notificationForm" v-model="notification" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrerNotification">
          {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogSupprimer" title="Supprimer une notification">
      <p class="text-body-1">
        Voulez-vous vraiment supprimer la notification :

        <strong>
          {{ notificationASupprimer?.titre }}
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
