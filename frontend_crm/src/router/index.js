import { createRouter, createWebHistory } from 'vue-router'

import LoginView from '@/views/auth/LoginView.vue'

import MainLayout from '@/layouts/MainLayout.vue'

import DashboardView from '@/views/dashboard/DashboardView.vue'
import ClientListView from '@/views/clients/ClientListView.vue'
import RevendeurListView from '@/views/revendeurs/RevendeurListView.vue'
import FournisseurListView from '@/views/fournisseurs/FournisseurListView.vue'
import AbonnementListView from '@/views/abonnements/AbonnementListView.vue'
import StockListView from '@/views/stock/StockListView.vue'
import PaiementListView from '@/views/paiements/PaiementListView.vue'
import RapportListView from '@/views/rapports/RapportListView.vue'
import UtilisateurListView from '@/views/utilisateurs/UtilisateurListView.vue'
import NotificationListView from '@/views/notifications/NotificationListView.vue'
import RelanceWhatsAppListView from '@/views/relancewhatsapp/RelanceWhatsAppListView.vue'
import RoleListView from '@/views/roles/RoleListView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),

  routes: [
    {
      path: '/login',
      name: 'login',
      component: LoginView,
      meta: {
        requiresAuth: false,
      },
    },

    {
      path: '/',
      component: MainLayout,
      meta: {
        requiresAuth: true,
      },

      children: [
        {
          path: '',
          name: 'dashboard',
          component: DashboardView,
          meta: {
            permission: 'dashboard.view',
          },
        },
        {
          path: 'clients',
          name: 'clients',
          component: ClientListView,
          meta: {
            permission: 'client.view',
          },
        },
        {
          path: 'revendeurs',
          name: 'revendeurs',
          component: RevendeurListView,
          meta: {
            permission: 'revendeur.view',
          },
        },
        {
          path: 'fournisseurs',
          name: 'fournisseurs',
          component: FournisseurListView,
          meta: {
            permission: 'fournisseur.view',
          },
        },
        {
          path: 'abonnements',
          name: 'abonnements',
          component: AbonnementListView,
          meta: {
            permission: 'abonnement.view',
          },
        },
        {
  path: 'stocks',
  name: 'stocks',
  component: StockListView,
  meta: {
    permission: 'stock.view',
  },
},
        {
          path: 'paiements',
          name: 'paiements',
          component: PaiementListView,
          meta: {
            permission: 'paiement.view',
          },
        },
        {
          path: 'rapports',
          name: 'rapports',
          component: RapportListView,
          meta: {
            permission: 'rapport.view',
          },
        },
        {
          path: 'utilisateurs',
          name: 'utilisateurs',
          component: UtilisateurListView,
          meta: {
            permission: 'user.view',
          },
        },
        {
          path: 'notifications',
          name: 'notifications',
          component: NotificationListView,
          meta: {
            permission: 'notification.view',
          },
        },
        {
          path: 'relance-whatsapp',
          name: 'relance-whatsapp',
          component: RelanceWhatsAppListView,
          meta: {
            permission: 'whatsapp.send',
          },
        },
        {
          path: 'roles',
          name: 'roles',
          component: RoleListView,
          meta: {
            permission: 'user.view',
          },
        },
      ],
    },
  ],
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')

  const permissions = JSON.parse(
    localStorage.getItem('permissions') || '[]'
  )

  if (to.meta.requiresAuth && !token) {
    return next('/login')
  }

  if (to.path === '/login' && token) {
    return next('/')
  }

  const requiredPermission = to.meta.permission

  if (
    requiredPermission &&
    !permissions.includes(requiredPermission)
  ) {
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    localStorage.removeItem('permissions')

    return next('/login')
  }

  return next()
})

export default router