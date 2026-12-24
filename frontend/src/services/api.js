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
