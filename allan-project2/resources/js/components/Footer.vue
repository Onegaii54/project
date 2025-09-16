<template>
  <footer class="bg-gray-200 text-center text-gray-700 py-4 mt-8 border-t">
    <p>&copy; {{ year }} My Vue App — dulong baba.</p>
  </footer>
</template>

<script setup>
const year = new Date().getFullYear();
</script>
