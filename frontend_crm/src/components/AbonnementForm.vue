<script setup>
import { ref } from 'vue'

const abonnement = defineModel({
  type: Object,
  required: true,
})
const typesAbonnement = [
  'Netflix',
  'Spotify',
  'IPTV',
  'Disney+',
  'Prime Video',
  'YouTube Premium',
  'Canal+',
  'DAZN',
  'Office 365',
  'Antivirus',
  'Autre',
]
defineProps({
  clients: {
    type: Array,
    default: () => [],
  },

  revendeurs: {
    type: Array,
    default: () => [],
  },

  fournisseurs: {
    type: Array,
    default: () => [],
  },
})

const form = ref(null)

const requiredRule = [(v) => !!v || 'Ce champ est obligatoire']

const montantRules = [
  (v) => !!v || 'Ce champ est obligatoire',
  (v) => Number(v) >= 0 || 'Le montant doit être positif',
]

const validate = async () => {
  return await form.value.validate()
}

defineExpose({
  validate,
})
</script>

<template>
  <v-form ref="form">
    <v-row>
      <v-col cols="12" md="6">
        <v-text-field
          v-model="abonnement.reference"
          variant="outlined"
          density="comfortable"
          :rules="requiredRule"
        >
          <template #label> Référence <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="abonnement.type"
          variant="outlined"
          density="comfortable"
          :items="typesAbonnement"
          :rules="requiredRule"
        >
          <template #label> Type <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="abonnement.date_debut"
          type="date"
          variant="outlined"
          density="comfortable"
          :rules="requiredRule"
        >
          <template #label> Date de début <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="abonnement.date_fin"
          type="date"
          variant="outlined"
          density="comfortable"
          :rules="requiredRule"
        >
          <template #label> Date de fin <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="abonnement.cout"
          type="number"
          min="0"
          variant="outlined"
          density="comfortable"
          :rules="montantRules"
        >
          <template #label> Coût <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="abonnement.prix"
          type="number"
          min="0"
          variant="outlined"
          density="comfortable"
          :rules="montantRules"
        >
          <template #label> Prix <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="abonnement.statut"
          variant="outlined"
          density="comfortable"
          :items="['Actif', 'Expiré', 'Suspendu']"
          :rules="requiredRule"
        >
          <template #label> Statut <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="abonnement.client_id"
          variant="outlined"
          density="comfortable"
          :items="clients"
          item-title="nom"
          item-value="id"
          :rules="requiredRule"
        >
          <template #label> Client <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="abonnement.revendeur_id"
          variant="outlined"
          density="comfortable"
          :items="revendeurs"
          item-title="nom"
          item-value="id"
          :rules="requiredRule"
        >
          <template #label> Revendeur <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="abonnement.fournisseur_id"
          variant="outlined"
          density="comfortable"
          :items="fournisseurs"
          item-title="nom"
          item-value="id"
          :rules="requiredRule"
        >
          <template #label> Fournisseur <span style="color: red">*</span> </template>
        </v-select>
      </v-col>
    </v-row>
  </v-form>
</template>
