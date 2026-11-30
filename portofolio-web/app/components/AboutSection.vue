<script setup lang="ts">
import type { Profile } from '~/types/portfolio'

const props = defineProps<{ profile: Profile }>()

const birthDate = computed(() => {
  if (!props.profile.birth_date) {
    return null
  }

  const parsedDate = new Date(`${props.profile.birth_date}T00:00:00`)

  return Number.isNaN(parsedDate.getTime())
    ? null
    : new Intl.DateTimeFormat('id-ID', { dateStyle: 'long' }).format(parsedDate)
})

const cards = computed(() => [
  { title: 'Minat', text: props.profile.interest },
  { title: 'Bakat', text: props.profile.talent },
  { title: 'Cita-cita', text: props.profile.ambition },
].filter((card) => card.text))
</script>

<template>
  <section id="about" class="scroll-mt-20 bg-white py-20 md:py-24">
    <div class="section-shell">
      <div class="max-w-3xl">
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.18em] text-navy-soft">Kenali saya</p>
        <h2 class="section-title">About me</h2>
        <p class="section-copy mt-5">{{ props.profile.bio }}</p>
      </div>

      <div class="mt-12 grid gap-10 md:grid-cols-[0.8fr_1.2fr]">
        <div class="card h-fit p-6 sm:p-8">
          <h3 class="text-lg font-bold">Biodata</h3>
          <dl class="mt-5 space-y-4 text-sm">
            <div>
              <dt class="font-semibold text-navy-soft">Nama</dt>
              <dd class="mt-1">{{ props.profile.full_name }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-navy-soft">Bidang</dt>
              <dd class="mt-1">{{ props.profile.major }}</dd>
            </div>
            <div v-if="props.profile.birth_place">
              <dt class="font-semibold text-navy-soft">Tempat lahir</dt>
              <dd class="mt-1">{{ props.profile.birth_place }}</dd>
            </div>
            <div v-if="birthDate">
              <dt class="font-semibold text-navy-soft">Tanggal lahir</dt>
              <dd class="mt-1">{{ birthDate }}</dd>
            </div>
          </dl>
        </div>

        <div>
          <h3 class="text-lg font-bold">Riwayat pendidikan</h3>
          <ol v-if="props.profile.education.length" class="mt-5 space-y-5 border-l-2 border-biru-muda pl-6">
            <li v-for="(school, index) in props.profile.education" :key="`${index}-${school}`" class="relative">
              <span class="absolute -left-[2.05rem] top-1 size-3 rounded-full border-2 border-white bg-navy ring-2 ring-biru-muda" />
              <p class="font-semibold">{{ school }}</p>
            </li>
          </ol>
          <p v-else class="section-copy mt-4">Riwayat pendidikan belum ditambahkan.</p>
        </div>
      </div>

      <div v-if="cards.length" class="mt-10 grid gap-4 md:grid-cols-3">
        <article v-for="(card, index) in cards" :key="card.title" class="card reveal-card p-6">
          <span class="text-sm font-bold tracking-widest text-navy-soft">0{{ index + 1 }}</span>
          <h3 class="mt-4 text-lg font-bold">{{ card.title }}</h3>
          <p class="mt-2 leading-7 text-slate-600">{{ card.text }}</p>
        </article>
      </div>
    </div>
  </section>
</template>