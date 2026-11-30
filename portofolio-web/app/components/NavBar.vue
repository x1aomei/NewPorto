<script setup lang="ts">
const isOpen = ref(false)

const links = [
  { label: 'Home', href: '#home' },
  { label: 'About', href: '#about' },
  { label: 'Skills', href: '#skills' },
  { label: 'Projects', href: '#projects' },
  { label: 'Experience', href: '#experience' },
  { label: 'Certificates', href: '#certificates' },
  { label: 'Contact', href: '#contact' },
]

const closeOnEscape = (event: KeyboardEvent) => {
  if (event.key === 'Escape') {
    isOpen.value = false
  }
}

onMounted(() => window.addEventListener('keydown', closeOnEscape))
onBeforeUnmount(() => window.removeEventListener('keydown', closeOnEscape))
</script>

<template>
  <header class="fixed inset-x-0 top-0 z-40 border-b border-white/10 bg-navy/95 text-white backdrop-blur">
    <nav class="section-shell flex min-h-16 items-center justify-between gap-6" aria-label="Navigasi utama">
      <a class="shrink-0 text-lg font-bold tracking-tight" href="#home" @click="isOpen = false">
        Haitsam<span class="text-biru-muda">.</span>
      </a>

      <ul class="hidden items-center gap-5 text-sm md:flex">
        <li v-for="link in links" :key="link.href">
          <a class="text-white/80 transition hover:text-biru-muda" :href="link.href">
            {{ link.label }}
          </a>
        </li>
      </ul>

      <button
        class="inline-flex size-11 items-center justify-center rounded-full border border-white/25 text-white transition hover:bg-white/10 md:hidden"
        type="button"
        :aria-expanded="isOpen"
        aria-controls="mobile-navigation"
        :aria-label="isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
        @click="isOpen = !isOpen"
      >
        <svg v-if="!isOpen" aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none">
          <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
        </svg>
        <svg v-else aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none">
          <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
        </svg>
      </button>
    </nav>

    <ul
      v-if="isOpen"
      id="mobile-navigation"
      class="space-y-1 border-t border-white/10 px-4 py-3 md:hidden"
    >
      <li v-for="link in links" :key="link.href">
        <a
          class="block rounded-lg px-3 py-2.5 text-white/90 hover:bg-white/10 hover:text-biru-muda"
          :href="link.href"
          @click="isOpen = false"
        >
          {{ link.label }}
        </a>
      </li>
    </ul>
  </header>
</template>