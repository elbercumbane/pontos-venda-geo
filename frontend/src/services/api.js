export async function listarPontos() {
  const resposta = await fetch('/api/pontos', {
    headers: {
      Accept: 'application/json',
    },
  })

  if (!resposta.ok) {
    throw new Error('Não foi possível carregar os pontos de venda.')
  }

  return resposta.json()
}

export async function criarPonto(dados) {
  const resposta = await fetch('/api/pontos', {
    method: 'POST',
    headers: {
      Accept: 'application/json',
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

  if (!resposta.ok) {
    throw new Error('Não foi possível guardar o ponto de venda.')
  }

  return corpo
}
