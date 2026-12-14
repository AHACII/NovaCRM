<script setup>
import { defineModel } from 'vue'

const notification = defineModel({
  type: Object,
  required: true,
})

const clientRules = [(v) => !!v || 'Le client est obligatoire']

const titreRules = [(v) => !!v || 'Le titre est obligatoire']

const messageRules = [(v) => !!v || 'Le message est obligatoire']

const typeRules = [(v) => !!v || 'Le type est obligatoire']

const dateRules = [(v) => !!v || 'La date est obligatoire']
</script>

<template>
  <v-form>
    <v-row>
      <v-col cols="12">
        <v-text-field
          v-model="notification.client_id"
          variant="outlined"
          density="comfortable"
          :rules="clientRules"
        >
          <template #label> ID du client <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-text-field
          v-model="notification.titre"
          variant="outlined"
          density="comfortable"
          :rules="titreRules"
        >
          <template #label> Titre <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-textarea
          v-model="notification.message"
          variant="outlined"
          density="comfortable"
          :rules="messageRules"
        >
          <template #label> Message <span style="color: red">*</span> </template>
        </v-textarea>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="notification.type"
          variant="outlined"
          density="comfortable"
          :items="['Expiration', 'Paiement', 'Renouvellement', 'Information']"
          :rules="typeRules"
        >
          <template #label> Type <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="notification.lu"
          label="Statut"
          variant="outlined"
          density="comfortable"
          :items="[
            { title: 'Lue', value: true },
            { title: 'Non lue', value: false },
          ]"
        />
      </v-col>

      <v-col cols="12">
        <v-text-field
          v-model="notification.date_notification"
          type="date"
          variant="outlined"
          density="comfortable"
          :rules="dateRules"
        >
          <template #label> Date de notification <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>
    </v-row>
  </v-form>
</template>
