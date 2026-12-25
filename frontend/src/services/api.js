const MENSAGEM_SERVIDOR =
  'Não foi possível contactar o servidor. Confirma que o backend está ligado.'

async function pedir(url, opcoes = {}) {
  let resposta

  try {
    resposta = await fetch(url, {
      ...opcoes,
      headers: {
        Accept: 'application/json',
        ...(opcoes.headers || {}),
      },
    })
  } catch {
    throw new Error(MENSAGEM_SERVIDOR)
  }

  return resposta
}

function servidorIndisponivel(resposta) {
  if ([502, 503, 504].includes(resposta.status)) {
    return true
  }

  const tipo = resposta.headers.get('content-type') || ''
  return !resposta.ok && !tipo.includes('application/json')
}

export async function listarPontos() {
  const resposta = await pedir('/api/pontos')

  if (servidorIndisponivel(resposta) || !resposta.ok) {
    throw new Error(
      servidorIndisponivel(resposta)
        ? MENSAGEM_SERVIDOR
        : 'Não foi possível carregar os pontos de venda.'
    )
  }

  return resposta.json()
}

export async function listarProximos({ lat, lng, raioKm, categoria }) {
  const params = new URLSearchParams({
    lat: String(lat),
    lng: String(lng),
    raio_km: String(raioKm),
  })

  if (categoria) {
    params.set('categoria', categoria)
  }

  const resposta = await pedir(`/api/pontos/proximos?${params}`)

  if (servidorIndisponivel(resposta) || !resposta.ok) {
    throw new Error(
      servidorIndisponivel(resposta)
        ? MENSAGEM_SERVIDOR
        : 'Não foi possível pesquisar pontos por raio.'
    )
  }

  return resposta.json()
}

export async function listarCobertura() {
  const resposta = await pedir('/api/cobertura')

  if (servidorIndisponivel(resposta) || !resposta.ok) {
    throw new Error(
      servidorIndisponivel(resposta)
        ? MENSAGEM_SERVIDOR
        : 'Não foi possível carregar a cobertura por bairro.'
    )
  }

  return resposta.json()
}

export async function criarPonto(dados) {
  const resposta = await pedir('/api/pontos', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(dados),
  })

  const corpo = await resposta.json().catch(() => ({}))

  if (resposta.status === 422) {
    const erro = new Error('Validação falhou.')
    erro.status = 422
    erro.errors = corpo.errors || {}
    throw erro
  }

  if (servidorIndisponivel(resposta) || !resposta.ok) {
    throw new Error(
      servidorIndisponivel(resposta)
        ? MENSAGEM_SERVIDOR
        : 'Não foi possível guardar o ponto de venda.'
    )
  }

  return corpo
}
