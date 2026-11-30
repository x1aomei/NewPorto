<script setup lang="ts">
import type { Certificate } from '~/types/portfolio'

const props = defineProps<{ certificates: Certificate[] }>()
const selectedCertificate = ref<Certificate | null>(null)

const categories = [
  { value: 'sertifikat', label: 'Sertifikat' },
  { value: 'prestasi', label: 'Prestasi' },
  { value: 'penghargaan', label: 'Penghargaan' },
]

const categoryLabel = (category: string) =>
  categories.find((item) => item.value === category)?.label ?? category

const formatDate = (date: string | null) => {
  if (!date) {
    return null
  }

  const parsedDate = new Date(`${date}T00:00:00`)

  return Number.isNaN(parsedDate.getTime())
    ? null
    : new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' }).format(parsedDate)
}

const closeOnEscape = (event: KeyboardEvent) => {
  if (event.key === 'Escape') {
    selectedCertificate.value = null
  }
}

onMounted(() => window.addEventListener('keydown', closeOnEscape))
onBeforeUnmount(() => window.removeEventListener('keydown', closeOnEscape))
</script>

<template>
  <section id="certificates" class="scroll-mt-20 bg-white py-20 md:py-24">
    <div class="section-shell">
      <div class="max-w-3xl">
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.18em] text-navy-soft">Pencapaian</p>
        <h2 class="section-title">Certificates & achievements</h2>
        <p class="section-copy mt-5">Sertifikat, prestasi, dan penghargaan yang dapat dibagikan secara publik.</p>
      </div>

      <div v-if="props.certificates.length" class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <article v-for="certificate in props.certificates" :key="certificate.id" class="card reveal-card overflow-hidden">
          <button
            v-if="certificate.image"
            class="block aspect-[4/3] w-full overflow-hidden bg-biru-tipis"
            type="button"
            :aria-label="`Perbesar gambar ${certificate.title}`"
            @click="selectedCertificate = certificate"
          >
            <NuxtImg
              :src="certificate.image"
              :alt="`Gambar ${categoryLabel(certificate.type)}: ${certificate.title}`"
              width="720"
              height="540"
              loading="eager"
              format="webp"
              class="size-full object-cover transition duration-300 hover:scale-[1.03]"
            />
          </button>
          <div class="p-5">
            <span class="rounded-full bg-biru-tipis px-3 py-1 text-xs font-bold text-navy">
              {{ categoryLabel(certificate.type) }}
            </span>
            <h3 class="mt-4 text-lg font-bold">{{ certificate.title }}</h3>
            <p v-if="certificate.issuer" class="mt-1 text-sm text-slate-600">{{ certificate.issuer }}</p>
            <p v-if="formatDate(certificate.issued_at)" class="mt-2 text-xs text-slate-500">
              {{ formatDate(certificate.issued_at) }}
            </p>
          </div>
        </article>
      </div>
      <p v-else class="card mt-8 p-6 text-slate-600">
        Belum ada sertifikat atau pencapaian yang ditambahkan.
      </p>
    </div>

    <Teleport to="body">
      <div
        v-if="selectedCertificate?.image"
        class="fixed inset-0 z-50 flex items-center justify-center bg-navy/85 p-4"
        role="dialog"
        aria-modal="true"
        aria-label="Pratinjau sertifikat"
        @click.self="selectedCertificate = null"
      >
        <div class="relative max-h-full max-w-5xl">
          <button
            class="absolute -right-2 -top-2 z-10 flex size-11 items-center justify-center rounded-full bg-white text-2xl text-navy shadow-lg"
            type="button"
            aria-label="Tutup pratinjau sertifikat"
            @click="selectedCertificate = null"
          >
            ×
          </button>
          <NuxtImg
            :src="selectedCertificate.image"
            :alt="`Gambar sertifikat ${selectedCertificate.title}`"
            width="1200"
            height="900"
            class="max-h-[85vh] w-auto rounded-xl object-contain"
          />
        </div>
      </div>
    </Teleport>
  </section>
</template>