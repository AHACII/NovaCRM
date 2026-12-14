<script setup>
import { computed, onMounted, ref } from 'vue'

import AppPageHeader from '@/components/AppPageHeader.vue'
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseDialog from '@/components/BaseDialog.vue'
import BaseSnackbar from '@/components/BaseSnackbar.vue'
import StockForm from '@/components/StockForm.vue'

import stockService from '@/services/stockService'
import fournisseurService from '@/services/fournisseurService'

import { usePermissions } from '@/composables/usePermissions'

const { hasPermission } = usePermissions()

const canCreate = computed(() => hasPermission('stock.create'))
const canUpdate = computed(() => hasPermission('stock.update'))
const canDelete = computed(() => hasPermission('stock.delete'))

const stocks = ref([])
const fournisseurs = ref([])

const search = ref('')

const dialogAjouter = ref(false)
const dialogSupprimer = ref(false)

const stock = ref({})
const stockId = ref(null)

const stockASupprimer = ref(null)

const isEdit = ref(false)

const stockForm = ref(null)

const dialogAlimenter = ref(false)

const quantiteAjout = ref(0)

const snackbar = ref(false)
const snackbarMessage = ref('')
const snackbarColor = ref('success')

const headers = [
  {
    title: 'Fournisseur',
    key: 'fournisseur.nom',
  },
  {
    title: "Type d'abonnement",
    key: 'type',
  },
  {
    title: 'Coût',
    key: 'cout',
  },
  {
    title: 'Prix',
    key: 'prix',
  },
  {
    title: 'Stock',
    key: 'quantite_stock',
  },
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
    align: 'center',
  },
]

const initialiserStock = () => {
  stock.value = {
    fournisseur_id: '',
    type: '',
    cout: '',
    prix: '',
    quantite_stock: '',
  }
}
const ouvrirAjout = () => {
  initialiserStock()

  stockId.value = null

  isEdit.value = false

  dialogAjouter.value = true
}
const ouvrirAlimentation = (item) => {
  stockASupprimer.value = item

  stockId.value = item.id

  quantiteAjout.value = ''

  dialogAlimenter.value = true
}

const ouvrirModification = async (item) => {
  try {
    stock.value = await stockService.getById(item.id)

    stockId.value = item.id

    isEdit.value = true

    dialogAjouter.value = true
  } catch (error) {
    console.error(error)
  }
}
const ouvrirSuppression = (item) => {
  stockASupprimer.value = item
  stockId.value = item.id
  dialogSupprimer.value = true
}
const supprimer = async () => {
  try {
    await stockService.remove(stockId.value)

    snackbarMessage.value = 'Stock supprimé avec succès'
    snackbarColor.value = 'success'
    snackbar.value = true

    dialogSupprimer.value = false

    await chargerStocks()
  } catch (error) {
    console.error(error)

    snackbarMessage.value = error.response?.data?.message ?? "Une erreur s'est produite"

    snackbarColor.value = 'error'
    snackbar.value = true
  }
}
const enregistrer = async () => {
  const result = await stockForm.value.validate()

  if (!result.valid) {
    return
  }

  try {
    if (isEdit.value) {
      await stockService.update(stockId.value, stock.value)

      snackbarMessage.value = 'Stock modifié avec succès'
    } else {
      await stockService.create(stock.value)

      snackbarMessage.value = 'Stock ajouté avec succès'
    }

    snackbarColor.value = 'success'

    snackbar.value = true

    dialogAjouter.value = false

    await chargerStocks()
  } catch (error) {
    console.error(error)

    snackbarMessage.value = error.response?.data?.message ?? "Une erreur s'est produite"

    snackbarColor.value = 'error'

    snackbar.value = true
  }
}

const alimenter = async () => {
  try {
    await stockService.alimenter(stockId.value, Number(quantiteAjout.value))

    snackbarMessage.value = 'Stock alimenté avec succès'
    snackbarColor.value = 'success'
    snackbar.value = true

    dialogAlimenter.value = false

    quantiteAjout.value = 0

    await chargerStocks()
  } catch (error) {
    console.error(error)

    snackbarMessage.value = error.response?.data?.message ?? "Une erreur s'est produite"

    snackbarColor.value = 'error'
    snackbar.value = true
  }
}

const chargerStocks = async () => {
  try {
    stocks.value = await stockService.getAll()
  } catch (error) {
    console.error(error)
  }
}

const chargerFournisseurs = async () => {
  try {
    fournisseurs.value = await fournisseurService.getAll()
  } catch (error) {
    console.error(error)
  }
}

const filteredStocks = computed(() => {
  return stocks.value.filter((item) =>
    `${item.fournisseur?.nom ?? ''}
     ${item.type ?? ''}`
      .toLowerCase()
      .includes(search.value.toLowerCase()),
  )
})

onMounted(async () => {
  await Promise.all([chargerStocks(), chargerFournisseurs()])
})
</script>

<template>
  <v-container fluid class="pa-6">
    <AppPageHeader
      title="Stocks"
      subtitle="Gestion du stock des abonnements"
      button-text="Ajouter un stock"
      :show-button="canCreate"
      @add="ouvrirAjout"
    />

    <BaseSearch v-model="search" placeholder="Rechercher un stock..." class="mb-6" />

    <div class="d-flex align-center ga-3 mb-5">
      <v-chip color="green" size="small" variant="flat"> Stock suffisant (> 10) </v-chip>

      <v-chip color="orange" size="small" variant="flat"> Stock faible (1 à 10) </v-chip>

      <v-chip color="red" size="small" variant="flat"> Rupture de stock (0) </v-chip>
    </div>

    <BaseTable :headers="headers" :items="filteredStocks">
      <template #item.fournisseur.nom="{ item }">
        {{ item.fournisseur?.nom }}
      </template>

      <template #item.cout="{ item }"> {{ item.cout }} DH </template>

      <template #item.prix="{ item }"> {{ item.prix }} DH </template>

      <template #item.quantite_stock="{ item }">
        <v-chip
          :color="
            item.quantite_stock === 0 ? 'red' : item.quantite_stock <= 10 ? 'orange' : 'green'
          "
          variant="flat"
          size="small"
        >
          {{ item.quantite_stock }}
        </v-chip>
      </template>

      <template #item.actions="{ item }">
        <div class="d-flex justify-center">
          <v-btn
            v-if="canUpdate"
            icon="mdi-package-variant-plus"
            color="success"
            variant="text"
            size="small"
            @click="ouvrirAlimentation(item)"
          />
          <v-btn
            v-if="canUpdate"
            icon="mdi-pencil"
            color="primary"
            variant="text"
            size="small"
            @click="ouvrirModification(item)"
          />
          <v-btn
            v-if="canDelete"
            icon="mdi-delete"
            color="error"
            variant="text"
            size="small"
            @click="ouvrirSuppression(item)"
          />
        </div>
      </template>
    </BaseTable>

    <BaseDialog v-model="dialogAjouter" :title="isEdit ? 'Modifier un stock' : 'Ajouter un stock'">
      <StockForm ref="stockForm" v-model="stock" :fournisseurs="fournisseurs" />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAjouter = false"> Annuler </v-btn>

        <v-btn color="#304FFE" @click="enregistrer">
          {{ isEdit ? 'Modifier' : 'Enregistrer' }}
        </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogSupprimer" title="Supprimer un stock">
      <p class="text-body-1">
        Voulez-vous vraiment supprimer le stock
        <strong>{{ stockASupprimer?.type }}</strong> ?
      </p>
      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogSupprimer = false"> Annuler </v-btn>

        <v-btn color="error" @click="supprimer"> Supprimer </v-btn>
      </template>
    </BaseDialog>

    <BaseDialog v-model="dialogAlimenter" title="Alimenter le stock">
      <v-text-field
        v-model="quantiteAjout"
        label="Quantité à ajouter"
        type="number"
        min="1"
        variant="outlined"
      />

      <template #actions>
        <v-spacer />

        <v-btn variant="text" @click="dialogAlimenter = false"> Annuler </v-btn>

        <v-btn color="success" @click="alimenter"> Ajouter </v-btn>
      </template>
    </BaseDialog>

    <BaseSnackbar v-model="snackbar" :message="snackbarMessage" :color="snackbarColor" />
  </v-container>
</template>
