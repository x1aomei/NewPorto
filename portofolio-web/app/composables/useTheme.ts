export type PortfolioTheme = 'light' | 'dark'

export const useTheme = () => {
  const theme = useCookie<PortfolioTheme>('portfolio-theme', {
    default: () => 'light',
    maxAge: 60 * 60 * 24 * 365,
    sameSite: 'lax',
  })

  const toggleTheme = () => {
    theme.value = theme.value === 'light' ? 'dark' : 'light'
  }

  return { theme, toggleTheme }
}
