<script setup lang="ts">
import type { Profile } from '~/types/portfolio'

const props = defineProps<{ profile: Profile }>()

const profilePhoto = computed(() => props.profile.photo || '/profile/haitsam-haidar.png')
const { theme, toggleTheme } = useTheme()
</script>

<template>
  <section id="home" class="relative isolate overflow-hidden bg-navy pb-20 pt-28 text-white md:pb-28 md:pt-36">
    <div aria-hidden="true" class="pointer-events-none absolute -right-36 -top-32 size-[30rem] rounded-full border-[4rem] border-biru-muda/10" />
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-48 left-1/3 size-96 rounded-full bg-navy-soft/70 blur-3xl" />

    <div class="section-shell relative grid items-center gap-12 md:grid-cols-[1.2fr_0.8fr]">
      <div>
        <div class="mb-4 flex flex-wrap items-center gap-3">
          <p class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-biru-muda">
            <span class="size-2 rounded-full bg-biru-muda" />
            Halo, saya
          </p>
          <button
            class="theme-toggle"
            type="button"
            role="switch"
            :aria-checked="theme === 'dark'"
            :aria-label="theme === 'dark' ? 'Aktifkan tema terang' : 'Aktifkan tema gelap'"
            @click="toggleTheme"
          >
            <span class="theme-toggle-thumb" :class="{ 'theme-toggle-thumb-dark': theme === 'dark' }" />
          </button>
        </div>
        <h1 class="max-w-3xl text-5xl font-bold leading-[1.04] tracking-tight sm:text-6xl lg:text-7xl">
          {{ props.profile.full_name }}
        </h1>
        <p class="mt-5 text-lg font-medium text-biru-muda sm:text-xl">
          {{ props.profile.major }}
        </p>
        <p class="mt-5 max-w-2xl text-base leading-7 text-white/75 sm:text-lg">
          {{ props.profile.tagline }}
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
          <a class="button-primary border-biru-muda bg-biru-muda text-navy hover:bg-white" href="#projects">
            Lihat proyek
          </a>
          <a class="inline-flex min-h-12 items-center justify-center rounded-full border border-white/40 px-5 font-semibold text-white transition hover:bg-white/10" href="#contact">
            Hubungi saya
          </a>
        </div>
        <p class="mt-6 text-sm text-white/60">Web Developer · Software Enthusiast</p>
      </div>

      <div class="mx-auto w-full max-w-sm">
        <div class="relative aspect-square rounded-[2rem] border border-white/20 bg-gradient-to-br from-biru-muda/25 via-navy-soft to-navy p-3 shadow-2xl shadow-black/20">
          <NuxtImg
            :src="profilePhoto"
            :alt="`Foto profil ${props.profile.full_name}`"
            width="480"
            height="480"
            format="webp"
            class="size-full rounded-[1.5rem] object-cover object-top"
          />
          <div class="absolute -bottom-4 -left-5 rounded-2xl border border-white/15 bg-white px-4 py-3 text-navy shadow-lg">
            <p class="text-xs font-semibold uppercase tracking-wider text-navy-soft">Fokus</p>
            <p class="mt-1 font-bold">Belajar & membangun</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>