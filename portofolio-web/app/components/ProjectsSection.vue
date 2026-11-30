<script setup lang="ts">
import type { Project } from '~/types/portfolio'

const props = defineProps<{ projects: Project[] }>()

const categories = [
  { value: 'all', label: 'Semua' },
  { value: 'proyek-sekolah', label: 'Proyek sekolah' },
  { value: 'praktik', label: 'Praktik' },
  { value: 'dokumentasi', label: 'Dokumentasi' },
]

const activeCategory = ref('all')
const selectedProject = ref<Project | null>(null)
const dialog = ref<HTMLElement | null>(null)
const previousFocus = ref<HTMLElement | null>(null)

const visibleProjects = computed(() =>
  activeCategory.value === 'all'
    ? props.projects
    : props.projects.filter((project) => project.category === activeCategory.value),
)

const categoryLabel = (category: string) =>
  categories.find((item) => item.value === category)?.label ?? category

const closeProject = () => {
  selectedProject.value = null
}

const handleDialogKeydown = (event: KeyboardEvent) => {
  if (event.key === 'Escape') {
    closeProject()
    return
  }

  if (event.key !== 'Tab' || !dialog.value) {
    return
  }

  const focusable = [...dialog.value.querySelectorAll<HTMLElement>('a[href], button:not([disabled])')]
  const first = focusable[0]
  const last = focusable.at(-1)

  if (event.shiftKey && document.activeElement === first) {
    event.preventDefault()
    last?.focus()
  } else if (!event.shiftKey && document.activeElement === last) {
    event.preventDefault()
    first?.focus()
  }
}

watch(selectedProject, async (project) => {
  if (!import.meta.client) {
    return
  }

  if (project) {
    previousFocus.value = document.activeElement instanceof HTMLElement
      ? document.activeElement
      : null
    document.body.style.overflow = 'hidden'
    await nextTick()
    dialog.value?.focus()
  } else {
    document.body.style.overflow = ''
    previousFocus.value?.focus()
  }
})

onBeforeUnmount(() => {
  if (import.meta.client) {
    document.body.style.overflow = ''
  }
})
</script>

<template>
  <section id="projects" class="scroll-mt-20 bg-white py-20 md:py-24">
    <div class="section-shell">
      <div class="max-w-3xl">
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.18em] text-navy-soft">Karya dan proses belajar</p>
        <h2 class="section-title">My projects</h2>
        <p class="section-copy mt-5">Beberapa proyek yang pernah dan sedang saya kerjakan.</p>
      </div>

      <div class="mt-8 flex flex-wrap gap-2" aria-label="Filter kategori proyek">
        <button
          v-for="category in categories"
          :key="category.value"
          class="rounded-full border px-4 py-2 text-sm font-semibold transition"
          :class="activeCategory === category.value
            ? 'border-navy bg-navy text-white'
            : 'border-slate-200 bg-white text-navy hover:border-navy'"
          type="button"
          :aria-pressed="activeCategory === category.value"
          @click="activeCategory = category.value"
        >
          {{ category.label }}
        </button>
      </div>

      <div v-if="visibleProjects.length" class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <article v-for="project in visibleProjects" :key="project.slug" class="card reveal-card overflow-hidden">
          <div class="aspect-video overflow-hidden bg-gradient-to-br from-navy to-navy-soft">
            <NuxtImg
              v-if="project.image"
              :src="project.image"
              :alt="`Gambar proyek ${project.title}`"
              width="720"
              height="420"
              loading="lazy"
              format="webp"
              class="size-full object-cover"
            />
            <div v-else class="flex size-full items-center justify-center px-6 text-center text-2xl font-bold text-biru-muda">
              {{ project.title }}
            </div>
          </div>
          <div class="p-5">
            <div class="flex items-center justify-between gap-3 text-xs font-semibold uppercase tracking-wide text-navy-soft">
              <span>{{ categoryLabel(project.category) }}</span>
              <span v-if="project.year">{{ project.year }}</span>
            </div>
            <h3 class="mt-3 text-xl font-bold">{{ project.title }}</h3>
            <p class="mt-2 line-clamp-3 leading-6 text-slate-600">{{ project.description }}</p>
            <div class="mt-4 flex flex-wrap gap-2">
              <span v-for="tech in project.tech_stack" :key="tech" class="rounded-full bg-biru-tipis px-3 py-1 text-xs font-medium text-navy">
                {{ tech }}
              </span>
            </div>
            <button class="mt-5 text-sm font-bold text-navy underline decoration-biru-muda decoration-2 underline-offset-4" type="button" @click="selectedProject = project">
              Lihat detail
            </button>
          </div>
        </article>
      </div>
      <p v-else class="card mt-7 p-6 text-slate-600">
        Belum ada proyek untuk kategori ini. Tambahkan karya nyata melalui data proyek di API.
      </p>
    </div>

    <Teleport to="body">
      <div
        v-if="selectedProject"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-navy/75 p-4 backdrop-blur-sm"
        @click.self="closeProject"
      >
        <section
          ref="dialog"
          class="card my-auto w-full max-w-2xl overflow-hidden outline-none"
          role="dialog"
          aria-modal="true"
          aria-labelledby="project-dialog-title"
          tabindex="-1"
          @keydown="handleDialogKeydown"
        >
          <div class="flex items-start justify-between gap-4 border-b border-slate-100 p-5 sm:p-7">
            <div>
              <p class="text-sm font-semibold text-navy-soft">{{ categoryLabel(selectedProject.category) }}</p>
              <h3 id="project-dialog-title" class="mt-2 text-2xl font-bold">{{ selectedProject.title }}</h3>
            </div>
            <button class="button-secondary size-10 min-h-10 shrink-0 p-0" type="button" aria-label="Tutup detail proyek" @click="closeProject">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="space-y-5 p-5 sm:p-7">
            <NuxtImg
              v-if="selectedProject.image"
              :src="selectedProject.image"
              :alt="`Gambar proyek ${selectedProject.title}`"
              width="1000"
              height="560"
              loading="lazy"
              format="webp"
              class="max-h-80 w-full rounded-xl object-cover"
            />
            <p class="leading-7 text-slate-700">{{ selectedProject.description }}</p>
            <div v-if="selectedProject.tech_stack.length" class="flex flex-wrap gap-2">
              <span v-for="tech in selectedProject.tech_stack" :key="tech" class="rounded-full bg-biru-tipis px-3 py-1 text-sm font-medium">
                {{ tech }}
              </span>
            </div>
            <div class="flex flex-wrap gap-3">
              <a v-if="selectedProject.demo_url" class="button-primary" :href="selectedProject.demo_url" target="_blank" rel="noopener noreferrer">
                Buka demo
              </a>
              <a v-if="selectedProject.repo_url" class="button-secondary" :href="selectedProject.repo_url" target="_blank" rel="noopener noreferrer">
                Lihat repositori
              </a>
            </div>
          </div>
        </section>
      </div>
    </Teleport>
  </section>
</template>