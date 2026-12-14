<script setup>
import { ref } from 'vue'

const fournisseur = defineModel({
  type: Object,
  required: true,
})

const form = ref(null)

const nomRules = [(v) => !!v || 'Le nom est obligatoire']

const telephoneRules = [(v) => !!v || 'Le téléphone est obligatoire']

const emailRules = [
  (v) => !!v || "L'email est obligatoire",
  (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || "L'email est invalide",
]

const creditRules = [
  (v) => v === null || v === '' || !isNaN(v) || 'Le crédit doit être un nombre',

  (v) => Number(v) >= 0 || 'Le crédit doit être supérieur ou égal à 0',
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
      <v-col cols="12">
        <v-text-field v-model="fournisseur.nom" variant="outlined" :rules="nomRules">
          <template #label> Nom <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field v-model="fournisseur.telephone" variant="outlined" :rules="telephoneRules">
          <template #label> Téléphone <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12" md="6">
        <v-text-field v-model="fournisseur.email" variant="outlined" :rules="emailRules">
          <template #label> Email <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>

      <v-col cols="12">
        <v-text-field
          v-model="fournisseur.credit_disponible"
          type="number"
          variant="outlined"
          :rules="creditRules"
        >
          <template #label> Crédit disponible <span style="color: red">*</span> </template>
        </v-text-field>
      </v-col>
    </v-row>
  </v-form>
</template>
