<template>
  <div>
        <div>
            <router-view /> <!-- 👈 This is where pages will load -->
        </div>
    <Navbar />

    <main class="p-6 text-center">
      <h1 class="text-3xl font-bold text-blue-600">
        🎉 Hello from Vue inside Laravel!
      </h1>
        <v-app>
    <v-app-bar color="primary" dark>
      <v-app-bar-title>My Vuetify App</v-app-bar-title>
    </v-app-bar>
  </v-app>
    </main>
    <main class="p-6 text-center">
      <h1 class="text-3xl font-bold text-blue-600">
        🎉 You clicked me {{ count }} times.
      </h1>
        <v-btn
                color="primary"
                class="rounded-xl font-bold"
                @click="count++">
            <slot>Click moko</slot>
        </v-btn>
    </main>
<Footer />
  </div>
</template>

<script setup>
import { ref } from 'vue';
import Navbar from './components/Navbar.vue';
import Footer from './components/Footer.vue';

const count = ref(0);
</script>
