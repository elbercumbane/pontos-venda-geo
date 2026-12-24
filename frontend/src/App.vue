<script setup>
import { ref } from 'vue'
import FormPonto from './components/FormPonto.vue'
import MapaPontos from './components/MapaPontos.vue'
import { usePontos } from './composables/usePontos'
import { criarPonto } from './services/api'

const { pontos, aCarregar, erro, carregar } = usePontos()

const formularioAberto = ref(false)
const clique = ref(null)
const errosForm = ref({})
const aGuardar = ref(false)
const erroGuardar = ref('')

function aoClicarMapa(coordenadas) {
  clique.value = coordenadas
  formularioAberto.value = true
  errosForm.value = {}
  erroGuardar.value = ''
}

function fecharFormulario() {
  formularioAberto.value = false
  clique.value = null
  errosForm.value = {}
  erroGuardar.value = ''
}

async function guardarPonto(dados) {
  aGuardar.value = true
  errosForm.value = {}
  erroGuardar.value = ''

  try {
    await criarPonto(dados)
    fecharFormulario()
    await carregar()
  } catch (e) {
    if (e.status === 422) {
      errosForm.value = e.errors
    } else {
      erroGuardar.value = e.message || 'Não foi possível guardar o ponto de venda.'
    }
  } finally {
    aGuardar.value = false
  }
}
</script>

<template>
  <h1>Pontos de venda</h1>
  <p class="estado">Clica no mapa para adicionar um ponto.</p>
  <p v-if="aCarregar" class="estado">A carregar...</p>
  <p v-else-if="erro" class="estado erro">{{ erro }}</p>
  <p v-if="erroGuardar" class="estado erro">{{ erroGuardar }}</p>

  <FormPonto
    v-if="formularioAberto && clique"
    :latitude="clique.latitude"
    :longitude="clique.longitude"
    :erros="errosForm"
    :a-guardar="aGuardar"
    @guardar="guardarPonto"
    @cancelar="fecharFormulario"
  />

  <MapaPontos
    :pontos="pontos"
    :provisorio="clique"
    @clique="aoClicarMapa"
  />
</template>
