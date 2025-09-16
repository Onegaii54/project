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


      <p class="mt-4">
        This is rendered by <strong>App.vue</strong>.
      </p>
    <v-btn class="mt-4" color="success" @click="count++">
        You clicked me {{ count }} times.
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
