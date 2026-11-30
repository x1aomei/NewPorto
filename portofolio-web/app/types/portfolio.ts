export interface Profile {
  full_name: string
  major: string
  tagline: string
  bio: string | null
  birth_place: string | null
  birth_date: string | null
  education: string[]
  interest: string | null
  talent: string | null
  ambition: string | null
  photo: string | null
  email: string | null
  contact_emails: string[]
}

export interface Skill {
  id: number
  name: string
  category: string
  level: number
  icon: string | null
}

export interface Project {
  id: number
  title: string
  slug: string
  description: string
  category: string
  image: string | null
  tech_stack: string[]
  demo_url: string | null
  repo_url: string | null
  year: number | null
}

export interface Experience {
  id: number
  title: string
  organization: string
  type: string
  start_date: string | null
  end_date: string | null
  description: string | null
}

export interface Certificate {
  id: number
  title: string
  issuer: string | null
  type: string
  issued_at: string | null
  image: string | null
}

export interface PortfolioData {
  profile: Profile
  skills: Skill[]
  projects: Project[]
  experiences: Experience[]
  certificates: Certificate[]
}
