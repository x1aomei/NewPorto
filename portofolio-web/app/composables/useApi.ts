export const useApi = () => {
  const { public: publicConfig } = useRuntimeConfig()

  const get = async <T>(path: string): Promise<T> => {
    const response = await $fetch<{ data: T }>(path, {
      baseURL: publicConfig.apiBase,
      headers: { Accept: 'application/json' },
    })

    return response.data
  }

  const post = <T>(path: string, body: Record<string, string>): Promise<T> =>
    $fetch<T>(path, {
      baseURL: publicConfig.apiBase,
      method: 'POST',
      headers: { Accept: 'application/json' },
      body,
    })

  return { get, post }
}
