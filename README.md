# Alerta de Passagens (Laravel)

Aplicação Laravel 13 para criar alertas de preço de passagens.

## Requisitos

- PHP 8.3+ com extensões SQLite, OpenSSL, cURL, Fileinfo e Mbstring
- Composer 2+

## Instalação e execução

No PowerShell, na pasta do projeto:

```powershell
composer install
Copy-Item .env.example .env # apenas na primeira execução
php artisan key:generate
php artisan migrate
php artisan serve
```

Abra http://localhost:8000. O ambiente local já usa SQLite, e-mails no log e o provedor de preços simulado (`fake`). Os e-mails de desenvolvimento ficam em `storage/logs/laravel.log`.

Para consultar preços reais, configure `FLIGHTS_PROVIDER=travelpayouts` e `TRAVELPAYOUTS_TOKEN` no `.env`.

## Rodando a checagem

- Manual: `php artisan flights:check` (ou `--alert=ID`)
- Automática (a cada 4h): em produção, adicione ao cron:
  `* * * * * cd /caminho/do/projeto && php artisan schedule:run >> /dev/null 2>&1`
- Testes: `php artisan test`

## Estrutura

- `Services/Flights/FlightPriceProvider` — contrato da fonte de preços (troque a API sem mexer no resto)
- `Services/AlertEvaluator` — regra de aviso + anti-spam (testada)
- `Console/Commands/CheckPrices` — job: agrupa consultas iguais, grava histórico, envia e-mails
- `Http/Controllers/AlertController` — criar, ver (por token) e cancelar alertas
