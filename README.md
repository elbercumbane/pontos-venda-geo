# Pontos de venda em Maputo

Aplicação para mapear pontos de venda informais. O backend é Laravel e o frontend é Vue com Leaflet.

## Requisitos

- PHP 8.3 ou superior, com Composer
- Node.js 20.19 ou superior
- Python 3
- SQLite (já vem com o PHP habitual)

## Instalação

Na raiz do repositório:

```powershell
git clone https://github.com/elbercumbane/pontos-venda-geo.git
cd pontos-venda-geo
```

Backend:

```powershell
cd backend
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Noutro terminal, ainda com o backend a correr, importa o CSV:

```powershell
python scripts/importar_pontos.py
```

Frontend, noutro terminal:

```powershell
cd frontend
npm install
npm run dev
```

Abre `http://127.0.0.1:5173`. O Vite encaminha `/api` para `http://127.0.0.1:8000`.

Para gerar o frontend de produção:

```powershell
cd frontend
npm run build
```

## Testes

```powershell
cd backend
php artisan test
```

## Notas

- `php artisan migrate --seed` cria as tabelas e os 12 pontos de exemplo.
- O script de importação limpa o CSV, envia os pontos válidos e grava as rejeições em `scripts/dados/rejeitados.csv`.
- Se o backend estiver desligado, o frontend mostra: `Não foi possível contactar o servidor. Confirma que o backend está ligado.`
