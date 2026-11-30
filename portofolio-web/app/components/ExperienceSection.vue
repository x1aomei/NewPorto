<script setup lang="ts">
import type { Experience } from '~/types/portfolio'

const props = defineProps<{ experiences: Experience[] }>()

const formatDate = (date: string | null) => {
  if (!date) {
    return null
  }

  const parsedDate = new Date(`${date}T00:00:00`)

  return Number.isNaN(parsedDate.getTime())
    ? null
    : new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' }).format(parsedDate)
}

const dateRange = (experience: Experience) => {
  const start = formatDate(experience.start_date)
  const end = formatDate(experience.end_date)

  if (!start && !end) {
    return null
  }

  return `${start ?? 'Tanggal mulai belum diisi'} — ${end ?? 'Sekarang'}`
}
</script>

<template>
  <section id="experience" class="scroll-mt-20 bg-biru-tipis py-20 md:py-24">
    <div class="section-shell">
      <div class="max-w-3xl">
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.18em] text-navy-soft">Pengalaman belajar</p>
        <h2 class="section-title">My experience</h2>
        <p class="section-copy mt-5">Pengalaman organisasi, pelatihan, kegiatan, atau praktik kerja.</p>
      </div>

      <ol v-if="props.experiences.length" class="mt-10 space-y-6 border-l-2 border-biru-muda pl-6">
        <li v-for="experience in props.experiences" :key="experience.id" class="relative">
          <span class="absolute -left-[2.05rem] top-1 size-3 rounded-full border-2 border-white bg-navy ring-2 ring-biru-muda" />
          <article class="card p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
              <div>
                <h3 class="text-lg font-bold">{{ experience.title }}</h3>
                <p class="mt-1 font-medium text-navy-soft">{{ experience.organization }}</p>
              </div>
              <span class="rounded-full bg-biru-tipis px-3 py-1 text-xs font-bold capitalize text-navy">
                {{ experience.type }}
              </span>
            </div>
            <p v-if="dateRange(experience)" class="mt-3 text-sm text-slate-500">{{ dateRange(experience) }}</p>
            <p v-if="experience.description" class="mt-3 leading-7 text-slate-600">{{ experience.description }}</p>
          </article>
        </li>
      </ol>
      <p v-else class="card mt-8 p-6 text-slate-600">
        Belum ada pengalaman yang ditambahkan. Isi dengan pengalaman nyata agar informasinya akurat.
      </p>
    </div>
  </section>
</template>