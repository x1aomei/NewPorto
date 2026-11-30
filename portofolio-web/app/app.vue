<template>
  <div class="min-h-screen">
    <NavBar />
    <NuxtPage />
    <FooterBar />
  </div>
</template>

<script setup lang="ts">
const { theme } = useTheme()

useHead(() => ({
  htmlAttrs: {
    'data-theme': theme.value,
  },
  meta: [
    {
      name: 'theme-color',
      content: theme.value === 'dark' ? '#ffffff' : '#0b1f4b',
    },
  ],
}))
</script>