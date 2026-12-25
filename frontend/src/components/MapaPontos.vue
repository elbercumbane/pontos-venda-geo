<script setup>
import { onMounted, ref, watch } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

const props = defineProps({
  pontos: {
    type: Array,
    default: () => [],
  },
  provisorio: {
    type: Object,
    default: null,
  },
  armazem: {
    type: Object,
    default: null,
  },
  raioKm: {
    type: Number,
    default: null,
  },
})

const emit = defineEmits(['clique'])

const mapaEl = ref(null)
let mapa = null
let camadaMarcadores = null
let marcadorProvisorio = null
let circuloRaio = null

const coresPorCategoria = {
  mercearia: '#2f9e44',
  banca: '#f08c00',
  ambulante: '#1c7ed6',
  outro: '#868e96',
}

function criarPopup(ponto) {
  const conteudo = document.createElement('div')

  const nome = document.createElement('strong')
  nome.textContent = ponto.nome

  const categoria = document.createElement('div')
  categoria.textContent = ponto.categoria

  const bairro = document.createElement('div')
  bairro.textContent = ponto.bairro

  conteudo.append(nome, categoria, bairro)

  if (ponto.distancia_km !== undefined) {
    const distancia = document.createElement('div')
    distancia.textContent = `${ponto.distancia_km} km`
    conteudo.append(distancia)
  }

  return conteudo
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
      .bindPopup(criarPopup(ponto))
      .addTo(camadaMarcadores)
  })
}

function desenharProvisorio() {
  if (!mapa) {
    return
  }

  if (marcadorProvisorio) {
    mapa.removeLayer(marcadorProvisorio)
    marcadorProvisorio = null
  }

  if (!props.provisorio) {
    return
  }

  marcadorProvisorio = L.circleMarker(
    [props.provisorio.latitude, props.provisorio.longitude],
    {
      radius: 10,
      color: '#c2255c',
      fillColor: '#c2255c',
      fillOpacity: 0.7,
      weight: 2,
    }
  ).addTo(mapa)
}

function desenharRaio() {
  if (!mapa) {
    return
  }

  if (circuloRaio) {
    mapa.removeLayer(circuloRaio)
    circuloRaio = null
  }

  if (!props.armazem || !props.raioKm) {
    return
  }

  circuloRaio = L.circle([props.armazem.latitude, props.armazem.longitude], {
    radius: props.raioKm * 1000,
    color: '#c2255c',
    fillColor: '#c2255c',
    fillOpacity: 0.08,
    weight: 2,
  }).addTo(mapa)
}

onMounted(() => {
  mapa = L.map(mapaEl.value).setView([-25.9692, 32.5732], 12)

  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution:
      '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(mapa)

  camadaMarcadores = L.layerGroup().addTo(mapa)
  desenharMarcadores()
  desenharProvisorio()
  desenharRaio()

  mapa.on('click', (evento) => {
    emit('clique', {
      latitude: evento.latlng.lat,
      longitude: evento.latlng.lng,
    })
  })

  setTimeout(() => mapa.invalidateSize(), 0)
})

watch(() => props.pontos, desenharMarcadores)
watch(() => props.provisorio, desenharProvisorio)
watch(
  () => `${props.armazem?.latitude},${props.armazem?.longitude},${props.raioKm}`,
  desenharRaio
)
</script>

<template>
  <div ref="mapaEl" class="mapa"></div>
</template>

<style scoped>
.mapa {
  width: 100%;
  height: 100%;
  min-height: 320px;
}
</style>
