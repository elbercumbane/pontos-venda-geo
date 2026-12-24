<script setup>
import MapaPontos from './components/MapaPontos.vue'
import { usePontos } from './composables/usePontos'

const { pontos, aCarregar, erro } = usePontos()
</script>

<template>
  <h1>Pontos de venda</h1>
  <p v-if="aCarregar" class="estado">A carregar...</p>
  <p v-else-if="erro" class="estado erro">{{ erro }}</p>
  <MapaPontos :pontos="pontos" />
</template>
