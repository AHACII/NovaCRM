<script setup>
import { ref } from 'vue'

const utilisateur = defineModel({
  type: Object,
  required: true,
})

const props = defineProps({
  edition: {
    type: Boolean,
    default: false,
  },
})

const form = ref(null)

const nomRules = [(v) => !!v || 'Le nom est obligatoire']

const prenomRules = [(v) => !!v || 'Le prénom est obligatoire']

const emailRules = [
  (v) => !!v || "L'email est obligatoire",
  (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || "L'email est invalide",
]

const passwordRules = [
  (v) => {
    if (props.edition && !v) {
      return true
    }

    return !!v || 'Le mot de passe est obligatoire'
  },
  (v) => {
    if (props.edition && !v) {
      return true
    }

    return v.length >= 6 || 'Minimum 6 caractères'
  },
]

const roleRules = [(v) => !!v || 'Le rôle est obligatoire']

const statutRules = [(v) => v !== null || 'Le statut est obligatoire']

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
          v-model="utilisateur.nom"
          variant="outlined"
          density="comfortable"
          :rules="nomRules"
        >
          <template #label> Nom <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field
          v-model="utilisateur.prenom"
          variant="outlined"
          density="comfortable"
          :rules="prenomRules"
        >
          <template #label> Prénom <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-text-field
          v-model="utilisateur.email"
          variant="outlined"
          density="comfortable"
          :rules="emailRules"
        >
          <template #label> Email <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-text-field
          v-model="utilisateur.password"
          type="password"
          variant="outlined"
          density="comfortable"
          :rules="passwordRules"
          :hint="edition ? 'Laisser vide pour conserver le mot de passe actuel.' : ''"
          persistent-hint
        >
          <template #label> Mot de passe <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="utilisateur.role"
          variant="outlined"
          density="comfortable"
          :items="['Administrateur', 'Gestionnaire', 'Commercial']"
          :rules="roleRules"
        >
          <template #label> Rôle <span style="color: red">*</span> </template>
        </v-select>
      </v-col>

      <v-col cols="12" md="6">
        <v-select
          v-model="utilisateur.actif"
          variant="outlined"
          density="comfortable"
          :items="[
            { title: 'Actif', value: true },
            { title: 'Inactif', value: false },
          ]"
          item-title="title"
          item-value="value"
          :rules="statutRules"
        >
          <template #label> Statut <span style="color: red">*</span> </template>
        </v-select>
      </v-col>
    </v-row>
  </v-form>
</template>
