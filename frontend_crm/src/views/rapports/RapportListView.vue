<script setup>
import { ref, onMounted } from 'vue'

import AppPageHeader from '@/components/AppPageHeader.vue'
import rapportService from '@/services/rapportService'

const rapport = ref({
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

const typeRapport = ref('benefices')

const typesRapports = [
  {
    title: 'Rapport des bénéfices',
    value: 'benefices',
  },
  {
    title: 'Rapport des ventes',
    value: 'ventes',
  },
  {
    title: 'Rapport des clients actifs',
    value: 'clients-actifs',
  },
  {
    title: 'Rapport des renouvellements',
    value: 'renouvellements',
  },
  {
    title: 'Rapport des abonnements expirés',
    value: 'abonnements-expires',
  },
  {
    title: 'Rapport des paiements revendeurs',
    value: 'paiements-revendeurs',
  },
  {
    title: 'Rapport des paiements fournisseurs',
    value: 'paiements-fournisseurs',
  },
]

const chargerRapport = async () => {
  try {
    rapport.value = await rapportService.getDashboard()
  } catch (error) {
    console.error('Erreur lors du chargement du rapport :', error)
  }
}

const formatMontant = (montant) => {
  return Number(montant).toLocaleString('fr-FR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })
}

const telecharger = (blob, nomFichier) => {
  const url = window.URL.createObjectURL(blob)

  const lien = document.createElement('a')

  lien.href = url
  lien.download = nomFichier

  document.body.appendChild(lien)

  lien.click()

  lien.remove()

  window.URL.revokeObjectURL(url)
}

const exporterPdf = async () => {
  try {
    const response = await rapportService.exportPdf(typeRapport.value)

    telecharger(
      response.data,
      `${typeRapport.value}.pdf`,
    )
  } catch (error) {
    console.error(error)
  }
}

const exporterExcel = async () => {
  try {
    const response = await rapportService.exportExcel(typeRapport.value)

    telecharger(
      response.data,
      `${typeRapport.value}.xlsx`,
    )
  } catch (error) {
    console.error(error)
  }
}

onMounted(() => {
  chargerRapport()
})
</script>

<template>
  <v-container fluid class="pa-6">

    <AppPageHeader
      title="Rapports"
      subtitle="Consultez les statistiques et exportez vos rapports."
    />

    <v-card
      elevation="2"
      rounded="lg"
    >

      <v-card-title class="d-flex justify-space-between align-center flex-wrap">

        <span class="text-h6 font-weight-bold">

          Tableau de bord

        </span>

        <div
          class="d-flex align-center ga-3 flex-wrap"
        >

          <v-select
            v-model="typeRapport"
            :items="typesRapports"
            item-title="title"
            item-value="value"
            label="Type de rapport"
            density="comfortable"
            variant="outlined"
            hide-details
            style="min-width:300px"
          />

          <v-btn
            color="red-darken-2"
            prepend-icon="mdi-file-pdf-box"
            @click="exporterPdf"
          >
            PDF
          </v-btn>

          <v-btn
            color="green-darken-2"
            prepend-icon="mdi-file-excel"
            @click="exporterExcel"
          >
            Excel
          </v-btn>

        </div>

      </v-card-title>

      <v-divider />

      <v-card-text>

        <h3 class="text-primary mb-4">
          Statistiques générales
        </h3>

        <v-table density="comfortable">

          <tbody>

            <tr>
              <td>Total des clients</td>
              <td class="text-right font-weight-bold">
                {{ rapport.total_clients }}
              </td>
            </tr>

            <tr>
              <td>Abonnements actifs</td>
              <td class="text-right font-weight-bold">
                {{ rapport.abonnements_actifs }}
              </td>
            </tr>

            <tr>
              <td>Abonnements expirés</td>
              <td class="text-right font-weight-bold">
                {{ rapport.abonnements_expires }}
              </td>
            </tr>

            <tr>
              <td>Expirant dans 7 jours</td>
              <td class="text-right font-weight-bold">
                {{ rapport.abonnements_expirant_bientot }}
              </td>
            </tr>

          </tbody>

        </v-table>

        <v-divider class="my-6" />

        <h3 class="text-primary mb-4">
          Situation financière
        </h3>

        <v-table density="comfortable">

          <tbody>

            <tr>
              <td>Revenus</td>
              <td class="text-right font-weight-bold">
                {{ formatMontant(rapport.revenus) }} DH
              </td>
            </tr>

            <tr>
              <td>Coûts</td>
              <td class="text-right font-weight-bold">
                {{ formatMontant(rapport.couts) }} DH
              </td>
            </tr>

            <tr>
              <td>Bénéfices</td>
              <td class="text-right font-weight-bold text-success">
                {{ formatMontant(rapport.benefices) }} DH
              </td>
            </tr>

          </tbody>

        </v-table>

        <v-divider class="my-6" />

        <h3 class="text-primary mb-4">
          Crédits
        </h3>

        <v-table density="comfortable">

          <tbody>

            <tr>
              <td>Crédit revendeurs</td>
              <td class="text-right font-weight-bold">
                {{ formatMontant(rapport.credit_revendeurs) }} DH
              </td>
            </tr>

            <tr>
              <td>Crédit fournisseurs</td>
              <td class="text-right font-weight-bold">
                {{ formatMontant(rapport.credit_fournisseurs) }} DH
              </td>
            </tr>

          </tbody>

        </v-table>

      </v-card-text>

    </v-card>

  </v-container>
</template>

<style scoped>
.text-primary{
    color:#304FFE;
}
</style>