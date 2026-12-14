<script setup>
import { ref } from 'vue'

const paiement = defineModel({
  type: Object,
  required: true,
})

defineProps({
  abonnements: {
    type: Array,
    default: () => [],
  },
})

const form = ref(null)

const abonnementRules = [(v) => !!v || "L'abonnement est obligatoire"]

const montantRules = [
  (v) => !!v || 'Le montant est obligatoire',
  (v) => Number(v) >= 0 || 'Le montant doit être positif',
]

const modePaiementRules = [(v) => !!v || 'Le mode de paiement est obligatoire']

const referenceRules = [(v) => !!v || 'La référence est obligatoire']

const datePaiementRules = [(v) => !!v || 'La date est obligatoire']

const statutRules = [(v) => !!v || 'Le statut est obligatoire']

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
          v-model="paiement.abonnement_id"
          variant="outlined"
          density="comfortable"
          :items="abonnements"
          item-title="reference"
          item-value="id"
          :rules="abonnementRules"
        >
          <template #label> Abonnement <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="paiement.montant"
          type="number"
          min="0"
          variant="outlined"
          density="comfortable"
          :rules="montantRules"
        >
          <template #label> Montant <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="paiement.mode_paiement"
          variant="outlined"
          density="comfortable"
          :items="['Espèces', 'Carte bancaire', 'Virement', 'PayPal']"
          :rules="modePaiementRules"
        >
          <template #label> Mode de paiement <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="paiement.reference"
          variant="outlined"
          density="comfortable"
          :rules="referenceRules"
        >
          <template #label> Référence <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="paiement.date_paiement"
          type="date"
          variant="outlined"
          density="comfortable"
          :rules="datePaiementRules"
        >
          <template #label> Date de paiement <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-select
          v-model="paiement.statut"
          variant="outlined"
          density="comfortable"
          :items="['Validé', 'En attente', 'Annulé', 'Remboursé']"
          :rules="statutRules"
        >
          <template #label> Statut <span style="color: red">*</span> </template>
        </v-select>
      </v-col>
    </v-row>
  </v-form>
</template>
