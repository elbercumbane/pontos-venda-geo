<script setup>
import { onMounted, ref, watch } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

const props = defineProps({
  pontos: {
    type: Array,
    default: () => [],
  },
})

const mapaEl = ref(null)
let mapa = null
let camadaMarcadores = null

const coresPorCategoria = {
  mercearia: '#2f9e44',
  banca: '#f08c00',
  ambulante: '#1c7ed6',
  outro: '#868e96',
}

function desenharMarcadores() {
  if (!mapa || !camadaMarcadores) {
    return
  }

  camadaMarcadores.clearLayers()

  props.pontos.forEach((ponto) => {
    const cor = coresPorCategoria[ponto.categoria] || coresPorCategoria.outro

    L.circleMarker([ponto.latitude, ponto.longitude], {
      radius: 8,
      color: cor,
      fillColor: cor,
      fillOpacity: 0.85,
      weight: 2,
    })
      .bindPopup(
        `<strong>${ponto.nome}</strong><br>${ponto.categoria}<br>${ponto.bairro}`
      )
      .addTo(camadaMarcadores)
  })
}

onMounted(() => {
  mapa = L.map(mapaEl.value).setView([-25.9692, 32.5732], 12)

  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution:
      '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(mapa)

  camadaMarcadores = L.layerGroup().addTo(mapa)
  desenharMarcadores()
})

watch(() => props.pontos, desenharMarcadores)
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
