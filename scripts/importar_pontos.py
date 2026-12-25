#!/usr/bin/env python3
"""Limpa um CSV de pontos de venda e envia os válidos para a API."""

from __future__ import annotations

import argparse
import csv
import json
import sys
import urllib.error
import urllib.request
from pathlib import Path

LAT_MIN, LAT_MAX = -26.10, -25.75
LNG_MIN, LNG_MAX = 32.35, 32.75
CATEGORIAS = {"mercearia", "banca", "ambulante", "outro"}

RAIZ = Path(__file__).resolve().parent
CSV_PADRAO = RAIZ / "dados" / "pontos_sujos.csv"
REJEITADOS_PADRAO = RAIZ / "dados" / "rejeitados.csv"


def normalizar_espacos(valor: str) -> str:
    return " ".join(valor.split())


def parse_numero(valor: str) -> float | None:
    texto = valor.strip().replace(",", ".")
    if texto == "":
        return None
    try:
        return float(texto)
    except ValueError:
        return None


def parece_latitude(valor: float) -> bool:
    return LAT_MIN <= valor <= LAT_MAX


def parece_longitude(valor: float) -> bool:
    return LNG_MIN <= valor <= LNG_MAX


def limpar_linha(linha: dict[str, str]) -> tuple[dict, list[str]]:
    correcoes: list[str] = []

    nome = normalizar_espacos(linha.get("nome", ""))
    categoria_original = linha.get("categoria", "")
    categoria = normalizar_espacos(categoria_original).lower()
    bairro = normalizar_espacos(linha.get("bairro", ""))
    contacto = normalizar_espacos(linha.get("contacto", ""))
    latitude_txt = linha.get("latitude", "")
    longitude_txt = linha.get("longitude", "")

    if nome != linha.get("nome", "").strip() or "  " in linha.get("nome", ""):
        if nome != linha.get("nome", ""):
            correcoes.append("espaços no nome")
    if categoria != categoria_original.strip() or categoria_original.strip() != categoria_original:
        correcoes.append("categoria normalizada")
    elif categoria_original.strip() != categoria and categoria_original.strip() != "":
        correcoes.append("categoria normalizada")
    if bairro != linha.get("bairro", "") and bairro != "":
        correcoes.append("espaços no bairro")

    if "," in latitude_txt or "," in longitude_txt:
        correcoes.append("vírgula decimal")

    latitude = parse_numero(latitude_txt)
    longitude = parse_numero(longitude_txt)

    if (
        latitude is not None
        and longitude is not None
        and parece_longitude(latitude)
        and parece_latitude(longitude)
    ):
        latitude, longitude = longitude, latitude
        correcoes.append("coordenadas trocadas")

    ponto = {
        "nome": nome,
        "categoria": categoria,
        "bairro": bairro,
        "contacto": contacto or None,
        "latitude": latitude,
        "longitude": longitude,
        "origem": "csv",
    }

    # Unique, stable correction labels
    correcoes_unicas = list(dict.fromkeys(correcoes))
    return ponto, correcoes_unicas


def motivo_local(ponto: dict) -> str | None:
    if not ponto["nome"]:
        return "O nome é obrigatório."
    if not ponto["categoria"]:
        return "A categoria é obrigatória."
    if ponto["categoria"] not in CATEGORIAS:
        return "A categoria escolhida não é válida."
    if not ponto["bairro"]:
        return "O bairro é obrigatório."
    if ponto["contacto"] and len(ponto["contacto"]) > 30:
        return "O contacto não pode ter mais de 30 caracteres."
    if ponto["latitude"] is None or ponto["longitude"] is None:
        return "A latitude e a longitude são obrigatórias."
    if not parece_latitude(ponto["latitude"]) or not parece_longitude(ponto["longitude"]):
        return "O ponto tem de estar dentro dos limites de Maputo."
    if len(ponto["nome"]) > 255 or len(ponto["bairro"]) > 255:
        return "O nome ou o bairro excedem 255 caracteres."
    return None


def enviar(url: str, pontos: list[dict]) -> dict:
    pedido = urllib.request.Request(
        url,
        data=json.dumps({"pontos": pontos}).encode("utf-8"),
        headers={
            "Accept": "application/json",
            "Content-Type": "application/json",
        },
        method="POST",
    )
    try:
        with urllib.request.urlopen(pedido) as resposta:
            return json.loads(resposta.read().decode("utf-8"))
    except urllib.error.HTTPError as erro:
        detalhe = erro.read().decode("utf-8", errors="replace")
        raise SystemExit(f"A API recusou o pedido ({erro.code}): {detalhe}") from erro
    except urllib.error.URLError as erro:
        raise SystemExit(f"Não foi possível contactar a API: {erro.reason}") from erro


def gravar_rejeitados(caminho: Path, rejeitados: list[dict]) -> None:
    caminho.parent.mkdir(parents=True, exist_ok=True)
    with caminho.open("w", encoding="utf-8", newline="") as ficheiro:
        escritor = csv.DictWriter(ficheiro, fieldnames=["linha", "motivo"])
        escritor.writeheader()
        escritor.writerows(rejeitados)


def main() -> int:
    parser = argparse.ArgumentParser(description="Importa pontos de venda a partir de um CSV.")
    parser.add_argument("--csv", type=Path, default=CSV_PADRAO)
    parser.add_argument("--url", default="http://127.0.0.1:8000/api/pontos/importar")
    parser.add_argument("--rejeitados", type=Path, default=REJEITADOS_PADRAO)
    parser.add_argument("--dry-run", action="store_true", help="Limpa o CSV sem enviar para a API.")
    args = parser.parse_args()

    if not args.csv.exists():
        print(f"Ficheiro não encontrado: {args.csv}", file=sys.stderr)
        return 1

    lidas = 0
    corrigidas = 0
    rejeitados: list[dict] = []
    prontos: list[dict] = []
    linhas_prontas: list[int] = []

    with args.csv.open(encoding="utf-8", newline="") as ficheiro:
        leitor = csv.DictReader(ficheiro)
        for indice, linha in enumerate(leitor, start=2):
            lidas += 1
            ponto, correcoes = limpar_linha(linha)
            if correcoes:
                corrigidas += 1
                print(f"Linha {indice}: {', '.join(correcoes)}")

            motivo = motivo_local(ponto)
            if motivo:
                rejeitados.append({"linha": indice, "motivo": motivo})
                continue

            prontos.append(ponto)
            linhas_prontas.append(indice)

    importadas = 0
    if args.dry_run:
        print("Dry-run: nenhum ponto foi enviado para a API.")
    elif prontos:
        resultado = enviar(args.url, prontos)
        importadas = int(resultado.get("importados", 0))
        for rejeitado in resultado.get("rejeitados", []):
            indice_pedido = int(rejeitado["linha"]) - 1
            linha_csv = linhas_prontas[indice_pedido]
            rejeitados.append({"linha": linha_csv, "motivo": rejeitado["motivo"]})
    else:
        importadas = 0

    gravar_rejeitados(args.rejeitados, rejeitados)

    print(f"Lidas: {lidas}")
    print(f"Corrigidas: {corrigidas}")
    print(f"Importadas: {importadas}")
    print(f"Rejeitadas: {len(rejeitados)}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
