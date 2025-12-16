########################
# Base image
########################
FROM node:22-alpine AS base

# Expose as build arg so we can override at build-time
ARG PORT=3000

WORKDIR /src

########################
# Dependencies (shared)
########################
FROM base AS deps

# We install dev deps here so they are available for both dev + build
ENV NODE_ENV=development

# Install dependencies separately for better Docker layer caching
COPY --link package.json package-lock.json ./
RUN npm ci

########################
# Development image
########################
FROM base AS development

ENV NODE_ENV=development

# Reuse node_modules from deps stage (Linux-compatible deps in container)
COPY --from=deps /src/node_modules /src/node_modules

# Source code will be bind-mounted in dev, so no COPY here.
# Example run:
#   docker build --target dev -t nuxt-app-dev .
#   docker run --rm -it \
#     -p 3000:3000 -p 24678:24678 \
#     -v .:/src \
#     -v nuxt_node_modules:/src/node_modules \
#     nuxt-app-dev
#
# Nuxt 4 still uses "npm run dev" by default
CMD [ "npm", "run", "dev" ]

########################
# Build stage (production)
########################
FROM base AS build

ENV NODE_ENV=production

# Reuse dependencies
COPY --from=deps /src/node_modules /src/node_modules

# Now copy the full source tree to build the app
COPY --link . .

# Nuxt 4 build (usually "nuxt build" under the hood)
RUN npm run build

########################
# Production runtime
########################
FROM base AS prod

ENV NODE_ENV=production
ENV PORT=$PORT

# Copy only the built output – small, clean runtime image
COPY --from=build /src/.output /src/.output
# Optional, only if you rely on unbundled dependencies:
# COPY --from=build /src/node_modules /src/node_modules

EXPOSE 3000
CMD [ "node", ".output/server/index.mjs" ]
