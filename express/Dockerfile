FROM node:20-alpine
WORKDIR /app
COPY package*.json ./
# The entry point runs JavaScript directly.
RUN npm ci --omit=dev
COPY src src
COPY openapi.yaml .
USER node
EXPOSE 3000
CMD ["node", "src/app.js"]
