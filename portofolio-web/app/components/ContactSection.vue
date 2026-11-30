<script setup lang="ts">
import type { Profile } from '~/types/portfolio'
import { useApi } from '~/composables/useApi'

defineProps<{ profile: Profile }>()

type ContactField = 'name' | 'email' | 'subject' | 'body'
type FormStatus = 'idle' | 'submitting' | 'success' | 'error'

const api = useApi()
const form = reactive<Record<ContactField, string>>({
  name: '',
  email: '',
  subject: '',
  body: '',
})
const errors = ref<Record<string, string[]>>({})
const status = ref<FormStatus>('idle')

const firstError = (field: ContactField) => errors.value[field]?.[0]

const clearError = (field: ContactField) => {
  delete errors.value[field]
  if (status.value === 'error') {
    status.value = 'idle'
  }
}

const validationErrors = (error: unknown): Record<string, string[]> => {
  if (typeof error !== 'object' || error === null || !('data' in error)) {
    return {}
  }

  const data = error.data
  if (typeof data !== 'object' || data === null || !('errors' in data)) {
    return {}
  }

  const responseErrors = data.errors
  if (typeof responseErrors !== 'object' || responseErrors === null) {
    return {}
  }

  return Object.fromEntries(
    Object.entries(responseErrors).filter((entry): entry is [string, string[]] =>
      Array.isArray(entry[1]) && entry[1].every((message) => typeof message === 'string'),
    ),
  )
}

const submit = async () => {
  status.value = 'submitting'
  errors.value = {}

  try {
    await api.post<{ message: string }>('/messages', { ...form })
    Object.assign(form, { name: '', email: '', subject: '', body: '' })
    status.value = 'success'
  } catch (error: unknown) {
    errors.value = validationErrors(error)
    status.value = 'error'
  }
}
</script>

<template>
  <section id="contact" class="scroll-mt-20 bg-biru-tipis py-20 md:py-24">
    <div class="section-shell grid gap-10 md:grid-cols-[0.85fr_1.15fr]">
      <div>
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.18em] text-navy-soft">Mari terhubung</p>
        <h2 class="section-title">Contact me</h2>
        <p class="section-copy mt-5">
          Terbuka untuk magang, kolaborasi proyek, dan diskusi seputar teknologi.
        </p>
        <div class="mt-7 rounded-2xl border border-biru-muda/70 bg-white p-5">
          <p class="text-sm font-semibold text-navy-soft">Email profesional</p>
          <ul v-if="profile.contact_emails.length" class="mt-2 space-y-2">
            <li v-for="email in profile.contact_emails" :key="email">
              <a
                class="break-all font-semibold text-navy underline decoration-biru-muda decoration-2 underline-offset-4"
                :href="`mailto:${email}`"
              >
                {{ email }}
              </a>
            </li>
          </ul>
          <p v-else class="mt-2 text-sm text-slate-600">Email belum ditambahkan.</p>
        </div>
        <p class="mt-5 text-sm leading-6 text-slate-600">
          Jangan kirim atau publikasikan data pribadi sensitif melalui formulir ini.
        </p>
      </div>

      <form class="card space-y-5 p-5 sm:p-7" @submit.prevent="submit">
        <div>
          <label class="mb-2 block text-sm font-semibold" for="contact-name">Nama</label>
          <input
            id="contact-name"
            v-model="form.name"
            class="form-field"
            :aria-invalid="Boolean(firstError('name'))"
            :aria-describedby="firstError('name') ? 'contact-name-error' : undefined"
            autocomplete="name"
            maxlength="100"
            required
            @input="clearError('name')"
          >
          <p v-if="firstError('name')" id="contact-name-error" class="mt-1 text-sm text-red-700">
            {{ firstError('name') }}
          </p>
        </div>

        <div>
          <label class="mb-2 block text-sm font-semibold" for="contact-email">Email</label>
          <input
            id="contact-email"
            v-model="form.email"
            class="form-field"
            type="email"
            :aria-invalid="Boolean(firstError('email'))"
            :aria-describedby="firstError('email') ? 'contact-email-error' : undefined"
            autocomplete="email"
            maxlength="150"
            required
            @input="clearError('email')"
          >
          <p v-if="firstError('email')" id="contact-email-error" class="mt-1 text-sm text-red-700">
            {{ firstError('email') }}
          </p>
        </div>

        <div>
          <label class="mb-2 block text-sm font-semibold" for="contact-subject">
            Subjek <span class="font-normal text-slate-500">(opsional)</span>
          </label>
          <input
            id="contact-subject"
            v-model="form.subject"
            class="form-field"
            :aria-invalid="Boolean(firstError('subject'))"
            :aria-describedby="firstError('subject') ? 'contact-subject-error' : undefined"
            maxlength="150"
            @input="clearError('subject')"
          >
          <p v-if="firstError('subject')" id="contact-subject-error" class="mt-1 text-sm text-red-700">
            {{ firstError('subject') }}
          </p>
        </div>

        <div>
          <label class="mb-2 block text-sm font-semibold" for="contact-body">Pesan</label>
          <textarea
            id="contact-body"
            v-model="form.body"
            class="form-field min-h-32 resize-y"
            :aria-invalid="Boolean(firstError('body'))"
            :aria-describedby="firstError('body') ? 'contact-body-error' : undefined"
            maxlength="2000"
            required
            rows="5"
            @input="clearError('body')"
          />
          <p v-if="firstError('body')" id="contact-body-error" class="mt-1 text-sm text-red-700">
            {{ firstError('body') }}
          </p>
        </div>

        <p v-if="status === 'success'" class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-900" role="status">
          Pesan berhasil dikirim. Terima kasih sudah menghubungi saya.
        </p>
        <p v-else-if="status === 'error'" class="rounded-lg bg-red-50 p-3 text-sm text-red-900" role="alert">
          {{ Object.keys(errors).length ? 'Periksa kembali isian yang ditandai.' : 'Pesan gagal dikirim. Periksa koneksi API dan coba lagi.' }}
        </p>

        <button class="button-primary w-full disabled:cursor-not-allowed disabled:opacity-60" type="submit" :disabled="status === 'submitting'">
          {{ status === 'submitting' ? 'Mengirim...' : 'Kirim pesan' }}
        </button>
      </form>
    </div>
  </section>
</template>