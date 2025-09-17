<!-- resources/js/components/Login.vue -->

<!-- // not working: This is a simple login form component -->

<template>
  <div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-2xl shadow-md w-96">
      <h2 class="text-2xl font-bold text-center mb-4">🔐 Login</h2>

      <form @submit.prevent="login">
        <div class="mb-4">
          <label class="block text-left font-medium">Email</label>
          <input
            v-model="email"
            type="email"
            required
            class="w-full border rounded px-3 py-2 mt-1"
          />
        </div>

        <div class="mb-4">
          <label class="block text-left font-medium">Password</label>
          <input
            v-model="password"
            type="password"
            required
            class="w-full border rounded px-3 py-2 mt-1"
          />
        </div>

        <button
          type="submit"
          class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600"
        >
          Login
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const email = ref('')
const password = ref('')

function login() {
  console.log('Logging in with', email.value, password.value)
  // Here you would call your Laravel API for authentication
}
</script>
