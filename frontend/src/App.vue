<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import FormPonto from './components/FormPonto.vue'
import MapaPontos from './components/MapaPontos.vue'
import { usePontos } from './composables/usePontos'
import { criarPonto, listarCobertura, listarProximos } from './services/api'

const { pontos, aCarregar, erro, carregar } = usePontos()

const formularioAberto = ref(false)
const clique = ref(null)
const errosForm = ref({})
const aGuardar = ref(false)
const erroGuardar = ref('')

const categoria = ref('')
const modoRaio = ref(false)
const armazem = ref(null)
const raioKm = ref(1)
const pontosRaio = ref([])
const aPesquisar = ref(false)
const erroRaio = ref('')
const cobertura = ref([])
const erroCobertura = ref('')
let pedidoRaio = 0

const coresPorCategoria = {
  mercearia: '#2f9e44',
  banca: '#f08c00',
  ambulante: '#1c7ed6',
  outro: '#868e96',
}

const pontosVisiveis = computed(() => {
  if (modoRaio.value) {
    return pontosRaio.value
  }

  if (!categoria.value) {
    return pontos.value
  }

  return pontos.value.filter((ponto) => ponto.categoria === categoria.value)
})

async function carregarCobertura() {
  erroCobertura.value = ''

  try {
    cobertura.value = await listarCobertura()
  } catch (e) {
    erroCobertura.value = e.message || 'Não foi possível carregar a cobertura por bairro.'
  }
}

async function pesquisarPorRaio() {
  const pedido = ++pedidoRaio

  if (!modoRaio.value || !armazem.value) {
    pontosRaio.value = []
    aPesquisar.value = false
    return
  }

  aPesquisar.value = true
  erroRaio.value = ''

  try {
    const resultado = await listarProximos({
      lat: armazem.value.latitude,
      lng: armazem.value.longitude,
      raioKm: raioKm.value,
      categoria: categoria.value,
    })

    if (pedido !== pedidoRaio) {
      return
    }

    pontosRaio.value = resultado
  } catch (e) {
    if (pedido !== pedidoRaio) {
      return
    }

    pontosRaio.value = []
    erroRaio.value = e.message || 'Não foi possível pesquisar pontos por raio.'
  } finally {
    if (pedido === pedidoRaio) {
      aPesquisar.value = false
    }
  }
}

function aoClicarMapa(coordenadas) {
  if (modoRaio.value) {
    armazem.value = coordenadas
    formularioAberto.value = false
    clique.value = null
    return
  }

  clique.value = coordenadas
  formularioAberto.value = true
  errosForm.value = {}
  erroGuardar.value = ''
}

function activarModoRaio() {
  modoRaio.value = true
  formularioAberto.value = false
  clique.value = null
  pontosRaio.value = []
}

function limparModo() {
  modoRaio.value = false
  armazem.value = null
  pontosRaio.value = []
  erroRaio.value = ''
  formularioAberto.value = false
  clique.value = null
}

function fecharFormulario() {
  formularioAberto.value = false
  clique.value = null
  errosForm.value = {}
  erroGuardar.value = ''
}

async function guardarPonto(dados) {
  if (aGuardar.value) {
    return
  }

  aGuardar.value = true
  errosForm.value = {}
  erroGuardar.value = ''

  try {
    await criarPonto(dados)
    fecharFormulario()
    await carregar()
    await carregarCobertura()
    await pesquisarPorRaio()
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

watch([modoRaio, armazem, raioKm, categoria], pesquisarPorRaio)

onMounted(carregarCobertura)
</script>

<template>
  <header class="topo">
    <h1>Pontos de venda</h1>
    <p class="estado">
      {{ modoRaio ? 'Clica no mapa para definir o armazém.' : 'Clica no mapa para adicionar um ponto.' }}
    </p>
  </header>

  <section class="controlos">
    <label>
      Categoria
      <select v-model="categoria">
        <option value="">Todas</option>
        <option value="mercearia">mercearia</option>
        <option value="banca">banca</option>
        <option value="ambulante">ambulante</option>
        <option value="outro">outro</option>
      </select>
    </label>

    <ul class="legenda">
      <li v-for="(cor, nome) in coresPorCategoria" :key="nome">
        <span class="bola" :style="{ background: cor }"></span>
        {{ nome }}
      </li>
    </ul>

    <div class="accoes">
      <button type="button" :disabled="modoRaio" @click="activarModoRaio">
        Pesquisa por raio
      </button>
      <button type="button" class="secundario" @click="limparModo">
        Limpar
      </button>
    </div>

    <label v-if="modoRaio">
      Raio (km)
      <select v-model.number="raioKm">
        <option :value="0.5">0.5</option>
        <option :value="1">1</option>
        <option :value="2">2</option>
        <option :value="5">5</option>
        <option :value="10">10</option>
      </select>
    </label>
  </section>

  <p v-if="aCarregar" class="estado">A carregar...</p>
  <p v-else-if="erro" class="estado erro">{{ erro }}</p>
  <p v-if="erroGuardar" class="estado erro">{{ erroGuardar }}</p>
  <p v-if="aPesquisar" class="estado">A pesquisar...</p>
  <p v-if="erroRaio" class="estado erro">{{ erroRaio }}</p>

  <FormPonto
    v-if="formularioAberto && clique"
    :latitude="clique.latitude"
    :longitude="clique.longitude"
    :erros="errosForm"
    :a-guardar="aGuardar"
    @guardar="guardarPonto"
    @cancelar="fecharFormulario"
  />

  <div class="conteudo">
    <MapaPontos
      :pontos="pontosVisiveis"
      :provisorio="modoRaio ? armazem : clique"
      :armazem="armazem"
      :raio-km="modoRaio ? raioKm : null"
      @clique="aoClicarMapa"
    />

    <aside class="paineis">
      <section v-if="modoRaio" class="painel">
        <h2>Pontos no raio</h2>
        <p v-if="!armazem">Clica no mapa para escolher o armazém.</p>
        <p v-else-if="aPesquisar">A pesquisar...</p>
        <p v-else-if="erroRaio">{{ erroRaio }}</p>
        <p v-else-if="pontosVisiveis.length === 0">Nenhum ponto neste raio.</p>
        <ol v-else>
          <li v-for="ponto in pontosVisiveis" :key="ponto.id">
            {{ ponto.nome }} — {{ ponto.distancia_km }} km
          </li>
        </ol>
      </section>

      <section class="painel">
        <h2>Cobertura por bairro</h2>
        <p v-if="erroCobertura" class="erro">{{ erroCobertura }}</p>
        <ul v-else>
          <li v-for="linha in cobertura" :key="linha.bairro">
            {{ linha.bairro }}: {{ linha.total }}
          </li>
        </ul>
      </section>
    </aside>
  </div>
</template>
