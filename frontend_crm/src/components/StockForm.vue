<script setup>
import { ref } from 'vue'

const stock = defineModel({
  type: Object,
  required: true,
})

defineProps({
  fournisseurs: {
    type: Array,
    default: () => [],
  },
})

const form = ref(null)

const fournisseurRules = [
  (v) => !!v || 'Le fournisseur est obligatoire',
]

const typeRules = [
  (v) => !!v || "Le type d'abonnement est obligatoire",
]

const coutRules = [
  (v) => !!v || 'Le coût est obligatoire',
  (v) => Number(v) >= 0 || 'Le coût doit être positif',
]

const prixRules = [
  (v) => !!v || 'Le prix est obligatoire',
  (v) => Number(v) >= 0 || 'Le prix doit être positif',
]

const stockRules = [
  (v) => !!v || 'La quantité est obligatoire',
  (v) => Number(v) >= 0 || 'La quantité doit être positive',
]

const validate = () => form.value.validate()

defineExpose({
  validate,
})
</script>

<template>
  <v-form ref="form">

    <v-row>

      <v-col cols="12">
        <v-select
          v-model="stock.fournisseur_id"
          :items="fournisseurs"
          item-title="nom"
          item-value="id"
          variant="outlined"
          density="comfortable"
          :rules="fournisseurRules"
        >
          <template #label>
            Fournisseur <span style="color:red">*</span>
          </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="stock.type"
          :items="[
            'Netflix',
            'Spotify',
            'Disney+',
            'IPTV',
            'Office 365',
            'Antivirus'
          ]"
          variant="outlined"
          density="comfortable"
          :rules="typeRules"
        >
          <template #label>
            Type d'abonnement <span style="color:red">*</span>
          </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="stock.quantite_stock"
          type="number"
          min="0"
          variant="outlined"
          density="comfortable"
          :rules="stockRules"
        >
          <template #label>
            Quantité en stock <span style="color:red">*</span>
          </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="stock.cout"
          type="number"
          min="0"
          variant="outlined"
          density="comfortable"
          :rules="coutRules"
        >
          <template #label>
            Coût <span style="color:red">*</span>
          </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="stock.prix"
          type="number"
          min="0"
          variant="outlined"
          density="comfortable"
          :rules="prixRules"
        >
          <template #label>
            Prix <span style="color:red">*</span>
          </template>
        </v-text-field>
      </v-col>

    </v-row>

  </v-form>
</template>