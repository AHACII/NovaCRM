<script setup>
import { ref, computed, watch } from 'vue'

const client = defineModel({
  type: Object,
  required: true,
})

const form = ref(null)

const identifiantLabel = computed(() => {
  switch (client.value.type_identifiant) {
    case 'MAC':
      return 'Adresse MAC'
    case 'M3U':
      return 'Lien M3U'
    case 'Sans appareil':
      return "Nom de l'appareil"
    default:
      return "Valeur de l'identifiant"
  }
})

const identifiantPlaceholder = computed(() => {
  switch (client.value.type_identifiant) {
    case 'MAC':
      return 'Ex : 00:1A:2B:3C:4D:5E'
    case 'M3U':
      return 'https://...'
    case 'Sans appareil':
      return 'Ex : Smart TV Samsung'
    default:
      return ''
  }
})

watch(
  () => client.value.type_identifiant,
  (nouveau, ancien) => {
    if (ancien !== undefined) {
      client.value.valeur_identifiant = ''
    }
  },
)

const nomRules = [(v) => !!v || 'Le nom est obligatoire']

const prenomRules = [(v) => !!v || 'Le prénom est obligatoire']

const telephoneRules = [(v) => !!v || 'Le téléphone est obligatoire']

const emailRules = [
  (v) => !!v || "L'email est obligatoire",
  (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || "L'email est invalide",
]

const villeRules = [(v) => !!v || 'La ville est obligatoire']

const typeIdentifiantRules = [(v) => !!v || "Le type d'identifiant est obligatoire"]

const valeurIdentifiantRules = [
  (v) => !!v || "La valeur de l'identifiant est obligatoire",

  (v) => {
    if (client.value.type_identifiant === 'MAC') {
      return (
        /^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/.test(v) ||
        'Adresse MAC invalide. Exemple : 00:1A:2B:3C:4D:5E'
      )
    }

    if (client.value.type_identifiant === 'M3U') {
      return /^https?:\/\/.+/.test(v) || 'Lien M3U invalide. Exemple : https://...'
    }

    return true
  },
]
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
      <v-col cols="12" md="6">
        <v-text-field v-model="client.nom" variant="outlined" :rules="nomRules">
          <template #label> Nom <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field v-model="client.prenom" variant="outlined" :rules="prenomRules">
          <template #label> Prénom <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field v-model="client.telephone" variant="outlined" :rules="telephoneRules">
          <template #label> Téléphone <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field v-model="client.email" variant="outlined" :rules="emailRules">
          <template #label> Email <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="client.type_identifiant"
          variant="outlined"
          :items="['MAC', 'M3U', 'Sans appareil']"
          :rules="typeIdentifiantRules"
        >
          <template #label> Type d'identifiant <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-text-field
        v-model="client.valeur_identifiant"
        :placeholder="identifiantPlaceholder"
        variant="outlined"
        :rules="valeurIdentifiantRules"
      >
        <template #label> {{ identifiantLabel }} <span style="color: red">*</span> </template>
      </v-text-field>

      <v-col cols="12" md="6">
        <v-text-field v-model="client.ville" variant="outlined" :rules="villeRules">
          <template #label> Ville <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>
      <v-col cols="12" md="6">
        <v-select
          v-model="client.statut"
          variant="outlined"
          density="comfortable"
          :items="['Actif', 'Expiré', 'En attente']"
          :rules="statutRules"
        >
          <template #label> Statut <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-col cols="12">
        <v-textarea v-model="client.notes" label="Notes" variant="outlined" rows="3" />
      </v-col>
    </v-row>
  </v-form>
</template>
