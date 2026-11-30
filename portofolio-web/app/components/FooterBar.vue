<script setup lang="ts">
const year = new Date().getFullYear()
</script>

<template>
  <footer class="bg-navy py-8 text-white">
    <div class="section-shell flex flex-col items-center justify-between gap-3 text-center sm:flex-row sm:text-left">
      <a href="#home" class="font-semibold tracking-tight">Haitsam Haidar</a>
      <p class="text-sm text-white/70">© {{ year }} My Digital Portfolio. Dibuat dengan Nuxt.</p>
      <a class="text-sm text-biru-muda hover:underline" href="#home">Kembali ke atas ↑</a>
    </div>
  </footer>
</template>
