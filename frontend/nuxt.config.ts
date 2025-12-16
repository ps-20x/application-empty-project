// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  vite:
    process.env.NODE_ENV === "development"
      ? {
        server: {
          middlewareMode: true,
          allowedHosts: ["laravel.dev.test", "nuxt.dev.test"],
        },
      }
      : {},
})
