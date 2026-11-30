<script setup lang="ts">
import type { Skill } from '~/types/portfolio'

const props = defineProps<{ skills: Skill[] }>()

const labels: Record<string, string> = {
  pemrograman: 'Pemrograman',
  website: 'Pembuatan website',
  aplikasi: 'Aplikasi',
  database: 'Database',
  'sistem operasi': 'Sistem operasi',
}

const categoryOrder = ['pemrograman', 'website', 'aplikasi', 'database', 'sistem operasi']

const groups = computed(() => {
  const categories = [...new Set([...categoryOrder, ...props.skills.map((skill) => skill.category)])]

  return categories
    .map((category) => ({
      category,
      label: labels[category] ?? category,
      skills: props.skills.filter((skill) => skill.category === category),
    }))
    .filter((group) => group.skills.length > 0)
})
</script>

<template>
  <section id="skills" class="skills-section scroll-mt-20 py-20 md:py-24">
    <div class="section-shell">
      <div class="max-w-3xl">
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.18em] text-navy-soft">Yang sedang saya pelajari</p>
        <h2 class="section-title">My skills</h2>
        <p class="section-copy mt-5">
          Angka level awal merupakan contoh dari modul. Sesuaikan dengan kemampuan sebenarnya sebelum portofolio dipublikasikan.
        </p>
      </div>

      <div v-if="groups.length" class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <article v-for="group in groups" :key="group.category" class="card reveal-card p-5 sm:p-6">
          <div class="flex items-center gap-3">
            <span class="flex size-11 items-center justify-center rounded-xl bg-biru-tipis text-lg font-bold text-navy" aria-hidden="true">
              {{ group.label.slice(0, 1) }}
            </span>
            <h3 class="font-bold">{{ group.label }}</h3>
          </div>
          <ul class="mt-6 space-y-4">
            <li v-for="skill in group.skills" :key="skill.id">
              <div class="flex justify-between gap-3 text-sm">
                <span class="font-medium">{{ skill.name }}</span>
                <span>{{ skill.level }}%</span>
              </div>
              <div
                class="mt-2 h-2 overflow-hidden rounded-full bg-biru-tipis"
                role="progressbar"
                :aria-label="`${skill.name} ${skill.level}%`"
                aria-valuemin="0"
                aria-valuemax="100"
                :aria-valuenow="skill.level"
              >
                <div
                  class="h-full rounded-full bg-navy"
                  :style="{ width: `${Math.min(100, Math.max(0, skill.level))}%` }"
                />
              </div>
            </li>
          </ul>
        </article>
      </div>
      <p v-else class="card mt-8 p-6 text-slate-600">Data keahlian belum ditambahkan.</p>
    </div>
  </section>
</template>