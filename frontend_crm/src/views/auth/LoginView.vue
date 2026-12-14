<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

import authService from '@/services/authService'

const router = useRouter()

const email = ref('')
const password = ref('')
const showPassword = ref(false)

const form = ref(null)

const emailRules = [
  (v) => !!v || "L'email est obligatoire",
  (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || "L'email est invalide",
]

const passwordRules = [(v) => !!v || 'Le mot de passe est obligatoire']

const seConnecter = async () => {
  const result = await form.value.validate()

  if (!result.valid) {
    return
  }

  try {
    const response = await authService.login(email.value, password.value)

    console.log(response)
    console.log(response.user)
    console.log(response.user.permissions)

    localStorage.setItem('token', response.token)

    localStorage.setItem('user', JSON.stringify(response.user))

    localStorage.setItem('permissions', JSON.stringify(response.user.permissions))

    router.push('/')
  } catch (error) {
    console.error(error)
    alert('Email ou mot de passe incorrect.')
  }
}
</script>

<template>
  <v-container fluid class="login-page d-flex align-center justify-center">
    <v-card width="500" rounded="xl" elevation="12" class="login-card">
      <v-card-text class="pa-10">
        <div class="text-center mb-8">
          <v-avatar color="primary" size="70" class="mb-5">
            <v-icon size="38" color="white"> mdi-account-tie </v-icon>
          </v-avatar>

          <h1 class="text-h3 font-weight-bold text-primary">NovaCRM</h1>

          <div class="text-grey text-subtitle-1 mt-3">Gestion des abonnements</div>

          <div class="text-grey-darken-1 mt-2">Connectez-vous pour accéder à votre espace CRM.</div>
        </div>

        <v-form ref="form">
          <v-text-field
            v-model="email"
            :rules="emailRules"
            label="Adresse e-mail"
            prepend-inner-icon="mdi-email-outline"
            variant="outlined"
            density="comfortable"
            class="mb-4"
          />

          <v-text-field
            v-model="password"
            :rules="passwordRules"
            label="Mot de passe"
            :type="showPassword ? 'text' : 'password'"
            prepend-inner-icon="mdi-lock-outline"
            :append-inner-icon="showPassword ? 'mdi-eye-off' : 'mdi-eye'"
            @click:append-inner="showPassword = !showPassword"
            variant="outlined"
            density="comfortable"
          />

          <v-btn
            block
            size="x-large"
            color="primary"
            class="mt-8"
            prepend-icon="mdi-login"
            @click="seConnecter"
          >
            Se connecter
          </v-btn>
        </v-form>
      </v-card-text>
    </v-card>
  </v-container>
</template>

<style scoped>
.login-page {
  min-height: 100vh;

  background:
    radial-gradient(circle at top right, #dbeafe 0%, transparent 35%),
    radial-gradient(circle at bottom left, #e0e7ff 0%, transparent 35%),
    linear-gradient(135deg, #f8fbff 0%, #eef4ff 100%);
}

.login-card {
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.6);
  transition: 0.3s;
}

.login-card:hover {
  transform: translateY(-3px);
}

.v-btn {
  letter-spacing: 1px;
  font-weight: 600;
}
</style>
