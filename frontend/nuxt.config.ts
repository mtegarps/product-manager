export default defineNuxtConfig({
  devtools: { enabled: true },

  runtimeConfig: {
    // PRIVATE — only accessible server-side (SSR/Nitro)
    // Override with: API_INTERNAL_URL env var
    apiInternalUrl: 'http://localhost:4000',

    public: {
      // PUBLIC — accessible in browser too
      // Override with: NUXT_PUBLIC_API_BASE_URL env var
      apiBaseUrl: 'http://localhost:4000',
    },
  },

  app: {
    head: {
      title: 'ProductHub',
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
      ],
    },
  },

  compatibilityDate: '2024-04-03',
})
