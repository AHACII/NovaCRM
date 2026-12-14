<script setup>
import { useRoute } from 'vue-router'

import { useDisplay } from 'vuetify'

import { usePermissions } from '@/composables/usePermissions'

const route = useRoute()

const display = useDisplay()

const { hasPermission } = usePermissions()

const drawer = defineModel({
  type: Boolean,
  default: true,
})

const fermerDrawer = () => {
  if (display.mobile.value) {
    drawer.value = false
  }
}

const menuItems = [
  {
    title: 'Dashboard',
    icon: 'mdi-view-dashboard-outline',
    to: '/',
    permission: 'dashboard.view',
  },
  {
    title: 'Clients',
    icon: 'mdi-account-group-outline',
    to: '/clients',
    permission: 'client.view',
  },
  {
    title: 'Revendeurs',
    icon: 'mdi-account-tie-outline',
    to: '/revendeurs',
    permission: 'revendeur.view',
  },
  {
    title: 'Fournisseurs',
    icon: 'mdi-office-building-outline',
    to: '/fournisseurs',
    permission: 'fournisseur.view',
  },
  {
    title: 'Abonnements',
    icon: 'mdi-package-variant-closed',
    to: '/abonnements',
    permission: 'abonnement.view',
  },
  {
    title: 'Stocks',
    icon: 'mdi-package-variant',
    to: '/stocks',
    permission: 'stock.view',
  },
  {
    title: 'Paiements',
    icon: 'mdi-credit-card-outline',
    to: '/paiements',
    permission: 'paiement.view',
  },
  {
    title: 'Rapports',
    icon: 'mdi-chart-line',
    to: '/rapports',
    permission: 'rapport.view',
  },
  {
    title: 'Utilisateurs',
    icon: 'mdi-account-cog-outline',
    to: '/utilisateurs',
    permission: 'user.view',
  },
  {
    title: 'Rôles',
    icon: 'mdi-shield-account-outline',
    to: '/roles',
    permission: 'user.view',
  },
  {
    title: 'Relances WhatsApp',
    icon: 'mdi-whatsapp',
    to: '/relance-whatsapp',
    permission: 'whatsapp.send',
  },
]

const menuItemsAutorises = menuItems.filter((item) => hasPermission(item.permission))
</script>

<template>
  <v-navigation-drawer
    v-model="drawer"
    :temporary="$vuetify.display.mobile"
    width="260"
    elevation="2"
  >
    <v-list nav density="comfortable">
      <v-list-item
        v-for="item in menuItemsAutorises"
        :key="item.title"
        :to="item.to"
        :prepend-icon="item.icon"
        :title="item.title"
        rounded="lg"
        :active="route.path === item.to"
        active-color="#304FFE"
        @click="fermerDrawer"
      />
    </v-list>
  </v-navigation-drawer>
</template>

<style scoped>
.v-navigation-drawer {
  border-right: 1px solid #eeeeee;
}

.v-list {
  padding-top: 50px;
}

.v-list-item {
  margin: 4px 10px;
  transition: 0.25s;
}

.v-list-item:hover {
  background: #eef2ff;
}
</style>
