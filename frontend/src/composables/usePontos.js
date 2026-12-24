import { onMounted, ref } from 'vue'
import { listarPontos } from '../services/api'

export function usePontos() {
  const pontos = ref([])
  const aCarregar = ref(false)
  const erro = ref('')

  async function carregar() {
    aCarregar.value = true
    erro.value = ''

    try {
      pontos.value = await listarPontos()
    } catch (e) {
      erro.value = e.message || 'Não foi possível carregar os pontos de venda.'
      pontos.value = []
    } finally {
      aCarregar.value = false
    }
  }

  onMounted(carregar)

  return {
    pontos,
    aCarregar,
    erro,
    carregar,
  }
}
