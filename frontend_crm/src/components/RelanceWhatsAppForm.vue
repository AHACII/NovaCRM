<script setup>
import { defineModel, ref } from 'vue'
const form = ref(null)

const relance = defineModel({
  type: Object,
  required: true,
})

const clientRules = [(v) => !!v || 'Le client est obligatoire']

const abonnementRules = [(v) => !!v || "L'abonnement est obligatoire"]

const modeleMessageRules = [(v) => !!v || 'Le modèle de message est obligatoire']

const dateEnvoiRules = [(v) => !!v || "La date d'envoi est obligatoire"]

const statutRules = [(v) => !!v || 'Le statut est obligatoire']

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
      <v-col cols="12">
        <v-text-field
          v-model="relance.client_id"
          variant="outlined"
          density="comfortable"
          :rules="clientRules"
        >
          <template #label> ID du client <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-text-field
          v-model="relance.abonnement_id"
          variant="outlined"
          density="comfortable"
          :rules="abonnementRules"
        >
          <template #label> ID de l'abonnement <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-text-field
          v-model="relance.modele_message_id"
          variant="outlined"
          density="comfortable"
          :rules="modeleMessageRules"
        >
          <template #label> ID du modèle de message <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-text-field
          v-model="relance.date_envoi"
          type="datetime-local"
          variant="outlined"
          density="comfortable"
          :rules="dateEnvoiRules"
        >
          <template #label> Date d'envoi <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-select
          v-model="relance.statut"
          variant="outlined"
          density="comfortable"
          :items="['En attente', 'Envoyée', 'Échec']"
          :rules="statutRules"
        >
          <template #label> Statut <span style="color: red">*</span> </template>
        </v-select>
      </v-col>
    </v-row>
  </v-form>
</template>
