<script setup lang="ts">
import { previewPortfolio } from '~/data/previewPortfolio'
import { useApi } from '~/composables/useApi'
import type { PortfolioData } from '~/types/portfolio'

const api = useApi()

const { data, error, pending, refresh } = await useAsyncData<PortfolioData>(
  'portfolio-content',
  async () => {
    const [profile, skills, projects, experiences, certificates] = await Promise.all([
      api.get<PortfolioData['profile']>('/profile'),
      api.get<PortfolioData['skills']>('/skills'),
      api.get<PortfolioData['projects']>('/projects'),
      api.get<PortfolioData['experiences']>('/experiences'),
      api.get<PortfolioData['certificates']>('/certificates'),
    ])

    return { profile, skills, projects, experiences, certificates }
  },
)

const portfolio = computed(() => {
  if (!data.value) {
    return previewPortfolio
  }

  const previewProjectsBySlug = new Map(
    previewPortfolio.projects.map((project) => [project.slug, project]),
  )
  const apiProjectsBySlug = new Map(
    data.value.projects.map((project) => [project.slug, project]),
  )

  const mergedProjects = previewPortfolio.projects.map((previewProject) => {
    const apiProject = apiProjectsBySlug.get(previewProject.slug)

    return apiProject
      ? {
          ...previewProject,
          ...apiProject,
          image: apiProject.image ?? previewProject.image,
        }
      : previewProject
  })

  for (const apiProject of data.value.projects) {
    if (!previewProjectsBySlug.has(apiProject.slug)) {
      mergedProjects.push(apiProject)
    }
  }

  const skillKey = (skill: PortfolioData['skills'][number]) => skill.name.trim().toLowerCase()
  const previewSkillsByKey = new Map(
    previewPortfolio.skills.map((skill) => [skillKey(skill), skill]),
  )
  const apiSkillsByKey = new Map(
    data.value.skills.map((skill) => [skillKey(skill), skill]),
  )

  const mergedSkills = previewPortfolio.skills.map((previewSkill) => {
    const apiSkill = apiSkillsByKey.get(skillKey(previewSkill))

    return apiSkill
      ? {
          ...previewSkill,
          ...apiSkill,
        }
      : previewSkill
  })

  for (const apiSkill of data.value.skills) {
    if (!previewSkillsByKey.has(skillKey(apiSkill))) {
      mergedSkills.push(apiSkill)
    }
  }

  const experienceKey = (experience: PortfolioData['experiences'][number]) =>
    `${experience.title}:${experience.organization}`
  const previewExperiencesByKey = new Map(
    previewPortfolio.experiences.map((experience) => [experienceKey(experience), experience]),
  )
  const apiExperiencesByKey = new Map(
    data.value.experiences.map((experience) => [experienceKey(experience), experience]),
  )

  const mergedExperiences = previewPortfolio.experiences.map((previewExperience) => {
    const apiExperience = apiExperiencesByKey.get(experienceKey(previewExperience))

    return apiExperience
      ? {
          ...previewExperience,
          ...apiExperience,
          description: apiExperience.description ?? previewExperience.description,
        }
      : previewExperience
  })

  for (const apiExperience of data.value.experiences) {
    if (!previewExperiencesByKey.has(experienceKey(apiExperience))) {
      mergedExperiences.push(apiExperience)
    }
  }

  return {
    ...data.value,
    profile: {
      ...data.value.profile,
      birth_place: previewPortfolio.profile.birth_place,
      birth_date: previewPortfolio.profile.birth_date,
      interest: previewPortfolio.profile.interest,
      talent: previewPortfolio.profile.talent,
      ambition: previewPortfolio.profile.ambition,
      contact_emails: previewPortfolio.profile.contact_emails,
    },
    skills: mergedSkills,
    projects: mergedProjects,
    experiences: mergedExperiences,
  }
})

useSeoMeta({
  title: () => `${portfolio.value.profile.full_name} | My Digital Portfolio`,
  description: () => portfolio.value.profile.tagline,
  ogTitle: () => `${portfolio.value.profile.full_name} | My Digital Portfolio`,
  ogDescription: () => portfolio.value.profile.tagline,
  ogImage: '/og-image.svg',
  twitterCard: 'summary_large_image',
})
</script>

<template>
  <main>
    <div
      v-if="error"
      class="border-b border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950"
      role="alert"
    >
      <div class="section-shell flex flex-wrap items-center justify-between gap-3">
        <p>
          API belum terhubung. Konten contoh sedang ditampilkan; jalankan Laravel dan migrasi
          database untuk memuat data portofolio.
        </p>
        <button class="font-semibold underline underline-offset-4" type="button" @click="refresh()">
          Coba lagi
        </button>
      </div>
    </div>
    <p v-else-if="pending" class="sr-only" role="status">Memuat data portofolio...</p>

    <HeroSection :profile="portfolio.profile" />
    <AboutSection :profile="portfolio.profile" />
    <SkillsSection :skills="portfolio.skills" />
    <ProjectsSection :projects="portfolio.projects" />
    <ExperienceSection :experiences="portfolio.experiences" />
    <CertificatesSection :certificates="portfolio.certificates" />
    <ContactSection :profile="portfolio.profile" />
  </main>
</template>
