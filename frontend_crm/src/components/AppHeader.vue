<script setup>
import { ref, onMounted } from 'vue'

import notificationService from '@/services/notificationService'

import { useRouter } from 'vue-router'

import { useDisplay } from 'vuetify'

const display = useDisplay()

import LogoNovaCRM from './LogoNovaCRM.vue'
import authService from '@/services/authService'

const emit = defineEmits(['toggle-sidebar'])

const router = useRouter()

const dialogDeconnexion = ref(false)

const menuNotifications = ref(false)

const nombreNotifications = ref(0)

const notifications = ref([])

const allerDashboard = () => {
  router.push({ name: 'dashboard' })
}

const chargerNombreNotifications = async () => {
  try {
    notifications.value = await notificationService.getAll()

    nombreNotifications.value = notifications.value.filter(
      (notification) => !notification.lu,
    ).length
  } catch (error) {
    console.error('Erreur lors du chargement des notifications :', error)
  }
}

onMounted(() => {
  chargerNombreNotifications()
})

const ouvrirConfirmation = () => {
  dialogDeconnexion.value = true
}

const annulerDeconnexion = () => {
  dialogDeconnexion.value = false
}

const voirToutesNotifications = () => {
  menuNotifications.value = false

  router.push('/notifications')
}

const seDeconnecter = async () => {
  try {
    await authService.logout()
  } catch (error) {
    console.error(error)
  }

  localStorage.removeItem('token')

  dialogDeconnexion.value = false

  router.push('/login')
}
</script>

<template>
  <v-app-bar elevation="2" color="white">
    <v-app-bar-nav-icon v-if="display.mobile.value" class="mr-2" @click="emit('toggle-sidebar')" />
    <div class="logo-container" @click="allerDashboard">
      <LogoNovaCRM width="150" />
    </div>

    <v-spacer />

    <v-menu v-model="menuNotifications" location="bottom end" :close-on-content-click="false">
      <template #activator="{ props }">
        <v-btn v-bind="props" icon size="40">
          <v-badge
            :content="nombreNotifications"
            :model-value="nombreNotifications > 0"
            color="error"
          >
            <v-icon icon="mdi-bell-outline" size="20" />
          </v-badge>
        </v-btn>
      </template>

      <v-card width="380" rounded="lg">
        <v-card-title class="font-weight-bold"> Notifications </v-card-title>

        <v-divider />

        <v-list-item
          v-for="notification in notifications
            .sort((a, b) => new Date(b.date_notification) - new Date(a.date_notification))
            .slice(0, 5)"
          :key="notification.id"
        >
          <v-chip
            size="small"
            class="mb-2"
            :color="
              notification.type === 'Paiement'
                ? 'green'
                : notification.type === 'Expiration'
                  ? 'red'
                  : notification.type === 'Renouvellement'
                    ? 'orange'
                    : 'blue'
            "
          >
            {{ notification.type }}
          </v-chip>

          <v-list-item-title class="font-weight-medium">
            {{ notification.titre }}
          </v-list-item-title>

          <v-list-item-subtitle>
            {{ notification.client?.nom }}
            {{ notification.client?.prenom }}
          </v-list-item-subtitle>

          <v-list-item-subtitle class="text-grey">
            {{ notification.date_notification }}
          </v-list-item-subtitle>

          <v-divider class="mt-3" />
        </v-list-item>

        <v-divider />

        <v-card-actions>
          <v-btn variant="text" color="primary" block @click="voirToutesNotifications">
            Voir toutes les notifications
            <v-icon end> mdi-arrow-right </v-icon>
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-menu>

    <v-btn
      v-if="!display.mobile.value"
      color="error"
      variant="text"
      prepend-icon="mdi-logout"
      @click="ouvrirConfirmation"
    >
      Déconnexion
    </v-btn>

    <v-btn v-else icon color="error" @click="ouvrirConfirmation">
      <v-icon>mdi-logout</v-icon>
    </v-btn>

    <v-dialog v-model="dialogDeconnexion" max-width="420">
      <v-card rounded="lg">
        <v-card-title class="text-h6"> Déconnexion </v-card-title>

        <v-card-text> Êtes-vous sûr de vouloir vous déconnecter ? </v-card-text>

        <v-card-actions>
          <v-spacer />

          <v-btn variant="text" @click="annulerDeconnexion"> Non </v-btn>

          <v-btn color="error" @click="seDeconnecter"> Oui </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-app-bar>
</template>

<style scoped>
.v-app-bar {
  padding: 10px 20px;
}
</style>
.logo-container { margin-left: 16px; } @media (max-width: 960px) { .logo-container { margin-left:
8px; } } .logo-container { margin-left: 16px; cursor: pointer; } @media (max-width: 960px) {
.logo-container { margin-left: 8px; } }
