import tailwindcss from '@tailwindcss/vite'

export default defineNuxtConfig({
  modules: ['@nuxt/image', '@nuxt/icon/module', '@nuxt/fonts'],
  css: ['~/assets/css/main.css'],
  vite: {
    plugins: [tailwindcss()],
  },
  runtimeConfig: {
    public: {
      apiBase: process.env.NUXT_PUBLIC_API_BASE || 'http://127.0.0.1:8000/api',
    },
  },
  app: {
    head: {
      htmlAttrs: { lang: 'id' },
      title: 'Haitsam Haidar | My Digital Portfolio',
      meta: [
        {
          name: 'description',
          content: 'Portofolio digital Haitsam Haidar, siswa Rekayasa Perangkat Lunak.',
        },
        { name: 'theme-color', content: '#0b1f4b' },
      ],
      link: [{ rel: 'icon', type: 'image/svg+xml', href: '/favicon.svg' }],
    },
  },
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
})
