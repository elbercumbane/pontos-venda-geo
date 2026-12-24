<script setup>
import { onMounted, ref } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

const mapaEl = ref(null)

onMounted(() => {
  const mapa = L.map(mapaEl.value).setView([-25.9692, 32.5732], 12)

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution:
      '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(mapa)
})
</script>

<template>
  <div ref="mapaEl" class="mapa"></div>
</template>

<style scoped>
.mapa {
  width: 100%;
  height: 100%;
  min-height: 480px;
}
</style>
