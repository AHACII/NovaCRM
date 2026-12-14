<script setup>
import { ref, onMounted } from 'vue'

import dashboardService from '@/services/dashboardService'

const dashboard = ref({
  total_clients: 0,
  abonnements_actifs: 0,
  abonnements_expires: 0,
  abonnements_expirant_bientot: 0,
  revenus: 0,
  couts: 0,
  benefices: 0,
  credit_revendeurs: 0,
  credit_fournisseurs: 0,
})

const revenusParMois = ref([])

const abonnementsParType = ref([])
const renouvellementsParMois = ref([])
const modesPaiement = ref([])

const optionsRevenus = ref({
  chart: {
    id: 'revenus-par-mois',
    toolbar: {
      show: false,
    },
  },

  xaxis: {
    type: 'category',
    categories: [],
  },

  stroke: {
    curve: 'smooth',
  },

  dataLabels: {
    enabled: false,
  },

  markers: {
    size: 5,
  },

  title: {
    text: 'Revenus par mois',
    align: 'left',
  },
})

const optionsAbonnements = ref({
  labels: [],
  legend: {
    position: 'bottom',
  },
  title: {
    text: 'Abonnements par type',
    align: 'left',
  },
})

const optionsRenouvellements = ref({
  chart: {
    toolbar: {
      show: false,
    },
  },
  xaxis: {
    categories: [],
  },
  yaxis: {
    min: 0,
    tickAmount: 4,
    labels: {
      formatter: (value) => Math.round(value),
    },
  },
  stroke: {
    curve: 'smooth',
  },
  dataLabels: {
    enabled: false,
  },
  title: {
    text: 'Renouvellements par mois',
    align: 'left',
  },
})

const optionsModesPaiement = ref({
  labels: [],
  legend: {
    position: 'bottom',
  },
  title: {
    text: 'Modes de paiement',
    align: 'left',
  },
})

const chargerDashboard = async () => {
  try {
    dashboard.value = await dashboardService.getDashboard()
  } catch (error) {
    console.error('Erreur lors du chargement du dashboard :', error)
  }
}

const chargerRevenusParMois = async () => {
  try {
    const data = await dashboardService.getRevenusParMois()

    const mois = [
      'Jan',
      'Fév',
      'Mar',
      'Avr',
      'Mai',
      'Juin',
      'Juil',
      'Août',
      'Sep',
      'Oct',
      'Nov',
      'Déc',
    ]

    optionsRevenus.value.xaxis.categories = data.map((item) => mois[item.mois - 1])

    revenusParMois.value = [
      {
        name: 'Revenus',
        data: data.map((item) => Number(item.total)),
      },
    ]
  } catch (error) {
    console.error(error)
  }
}

const chargerAbonnementsParType = async () => {
  const data = await dashboardService.getAbonnementsParType()

  optionsAbonnements.value = {
    ...optionsAbonnements.value,
    labels: data.map((item) => item.type),
  }

  abonnementsParType.value = data.map((item) => Number(item.total))
}

const chargerRenouvellementsParMois = async () => {
  const data = await dashboardService.getRenouvellementsParMois()

  const mois = [
    'Jan',
    'Fév',
    'Mar',
    'Avr',
    'Mai',
    'Juin',
    'Juil',
    'Août',
    'Sep',
    'Oct',
    'Nov',
    'Déc',
  ]

  optionsRenouvellements.value.xaxis.categories = data.map((item) => mois[item.mois - 1])

  renouvellementsParMois.value = [
    {
      name: 'Renouvellements',
      data: data.map((item) => Number(item.total)),
    },
  ]
}

const chargerModesPaiement = async () => {
  const data = await dashboardService.getModesPaiement()

  optionsModesPaiement.value = {
    ...optionsModesPaiement.value,
    labels: data.map((item) => item.mode_paiement),
  }

  modesPaiement.value = data.map((item) => Number(item.total))
}

const formatMontant = (montant) => {
  return Number(montant).toLocaleString('fr-FR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })
}

onMounted(() => {
  chargerDashboard()
  chargerRevenusParMois()
  chargerAbonnementsParType()
  chargerRenouvellementsParMois()
  chargerModesPaiement()
})
</script>

<template>
  <v-container fluid class="pa-6">
  
    <div class="mb-6">
      <h1 class="text-h4 font-weight-bold">Tableau de bord</h1>

      <p class="text-grey">Bienvenue sur NovaCRM</p>
    </div>

    <v-row>
      <v-col cols="12" md="6" lg="4">
        <v-card class="dashboard-card" elevation="3" rounded="lg">
          <div class="card-top"></div>

          <v-card-text>
            <div class="d-flex justify-space-between align-center">
              <div class="card-title">Clients</div>

              <v-icon size="32" color="primary"> mdi-account-group </v-icon>
            </div>

            <div class="card-value">
              {{ dashboard.total_clients }}
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6" lg="4">
        <v-card class="dashboard-card" elevation="3" rounded="lg">
          <div class="card-top"></div>

          <v-card-text>
            <div class="d-flex justify-space-between align-center">
              <div class="card-title">Abonnements actifs</div>

              <v-icon size="32" color="primary"> mdi-calendar-check </v-icon>
            </div>

            <div class="card-value">
              {{ dashboard.abonnements_actifs }}
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6" lg="4">
        <v-card class="dashboard-card" elevation="3" rounded="lg">
          <div class="card-top"></div>

          <v-card-text>
            <div class="d-flex justify-space-between align-center">
              <div class="card-title">Abonnements expirés</div>

              <v-icon size="32" color="error"> mdi-calendar-remove </v-icon>
            </div>

            <div class="card-value">
              {{ dashboard.abonnements_expires }}
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6" lg="4">
        <v-card class="dashboard-card" elevation="3" rounded="lg">
          <div class="card-top"></div>

          <v-card-text>
            <div class="d-flex justify-space-between align-center">
              <div class="card-title">Revenus</div>

              <v-icon size="32" color="success"> mdi-cash </v-icon>
            </div>

            <div class="card-value">{{ formatMontant(dashboard.revenus) }} DH</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" md="6" lg="4">
        <v-card class="dashboard-card" elevation="3" rounded="lg">
          <div class="card-top"></div>

          <v-card-text>
            <div class="d-flex justify-space-between align-center">
              <div class="card-title">Expirant dans 7 jours</div>

              <v-icon size="32" color="warning"> mdi-calendar-clock </v-icon>
            </div>

            <div class="card-value">
              {{ dashboard.abonnements_expirant_bientot }}
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6" lg="4">
        <v-card class="dashboard-card" elevation="3" rounded="lg">
          <div class="card-top"></div>

          <v-card-text>
            <div class="d-flex justify-space-between align-center">
              <div class="card-title">Coûts</div>

              <v-icon size="32" color="deep-orange"> mdi-cash-minus </v-icon>
            </div>

            <div class="card-value">{{ formatMontant(dashboard.couts) }} DH</div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6" lg="4">
        <v-card class="dashboard-card" elevation="3" rounded="lg">
          <div class="card-top"></div>

          <v-card-text>
            <div class="d-flex justify-space-between align-center">
              <div class="card-title">Bénéfices</div>

              <v-icon size="32" color="success"> mdi-chart-line </v-icon>
            </div>

            <div class="card-value">{{ formatMontant(dashboard.benefices) }} DH</div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6" lg="4">
        <v-card class="dashboard-card" elevation="3" rounded="lg">
          <div class="card-top"></div>

          <v-card-text>
            <div class="d-flex justify-space-between align-center">
              <div class="card-title">Crédit revendeurs</div>

              <v-icon size="32" color="indigo"> mdi-account-cash </v-icon>
            </div>

            <div class="card-value">{{ formatMontant(dashboard.credit_revendeurs) }} DH</div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6" lg="4">
        <v-card class="dashboard-card" elevation="3" rounded="lg">
          <div class="card-top"></div>

          <v-card-text>
            <div class="d-flex justify-space-between align-center">
              <div class="card-title">Crédit fournisseurs</div>

              <v-icon size="32" color="cyan-darken-2"> mdi-cash-fast </v-icon>
            </div>

            <div class="card-value">{{ formatMontant(dashboard.credit_fournisseurs) }} DH</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
    <v-row class="mt-4">
      <v-col cols="12">
        <v-card elevation="3" rounded="lg">
          <v-card-text>
            <VueApexChart
              type="bar"
              height="350"
              :options="optionsRevenus"
              :series="revenusParMois"
            />
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
    <v-row class="mt-4">
      <v-col cols="12" md="6">
        <v-card elevation="3" rounded="lg">
          <v-card-text>
            <VueApexChart
              type="donut"
              height="350"
              :options="optionsAbonnements"
              :series="abonnementsParType"
            />
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6">
        <v-card elevation="3" rounded="lg">
          <v-card-text>
            <VueApexChart
              type="line"
              height="350"
              :options="optionsRenouvellements"
              :series="renouvellementsParMois"
            />
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <v-row class="mt-4">
      <v-col cols="12">
        <v-card elevation="3" rounded="lg">
          <v-card-text>
            <VueApexChart
              type="donut"
              height="350"
              :options="optionsModesPaiement"
              :series="modesPaiement"
            />
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<style scoped>
.dashboard-card {
  transition: all 0.25s ease;
}

.dashboard-card:hover {
  transform: translateY(-5px);
}

.card-top {
  height: 5px;
  background: #304ffe;
}

.card-title {
  color: #304ffe;
  font-weight: 600;
  font-size: 16px;
}

.card-value {
  margin-top: 15px;
  font-size: 42px;
  font-weight: bold;
}
</style>
