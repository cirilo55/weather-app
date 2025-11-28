# Exemplos de Uso da API Weather App

## Configuração da Chave da API

Antes de usar a aplicação, você precisa obter uma chave da API OpenWeatherMap:

1. Acesse: https://openweathermap.org/api
2. Crie uma conta gratuita (Free tier inclui 1000 calls/day)
3. Vá para "My API Keys" no seu painel
4. Copie sua chave da API
5. No arquivo `.env` do projeto, substitua:
   ```
   OPENWEATHERMAP_API_KEY=your_api_key_here
   ```
   por:
   ```
   OPENWEATHERMAP_API_KEY=sua_chave_aqui
   ```

## Executando a Aplicação

```bash
# 1. Navegue para o diretório
cd d:\agoraa\desafio\weather-app

# 2. Execute as migrações (se ainda não executou)
php artisan migrate

# 3. (Opcional) Criar dados de exemplo
php artisan db:seed --class=WeatherDataSeeder

# 4. Inicie o servidor
php artisan serve
```

## Usando a Interface Web

Acesse: http://127.0.0.1:8000

### Funcionalidades Disponíveis:

1. **Buscar por Cidade**: Digite uma cidade e clique em buscar
2. **Atualizar Cidades Populares**: Busca dados para cidades brasileiras
3. **Filtros**: Filtre por cidade e ordene por diferentes campos
4. **Geolocalização**: Use o botão "Usar Localização" (se disponível)

## Usando a API REST

### Obter todos os dados meteorológicos:
```
GET http://127.0.0.1:8000/weather/api
```

### Filtrar por cidade:
```
GET http://127.0.0.1:8000/weather/api?city=São Paulo
```

### Filtrar por país:
```
GET http://127.0.0.1:8000/weather/api?country=BR
```

## Exemplos com curl

```bash
# Buscar dados da API
curl "http://127.0.0.1:8000/weather/api"

# Filtrar por cidade
curl "http://127.0.0.1:8000/weather/api?city=São Paulo"

# Buscar dados por coordenadas via POST
curl -X POST "http://127.0.0.1:8000/weather/fetch-by-coordinates" \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: token_aqui" \
  -d '{"latitude": -23.5505, "longitude": -46.6333}'
```

## Comandos Úteis

```bash
# Buscar dados para cidades populares
php artisan weather:fetch-initial

# Buscar dados para cidades específicas
php artisan weather:fetch-initial --cities="Paris,London,Tokyo"

# Ver logs da aplicação
tail -f storage/logs/laravel.log

# Limpar cache
php artisan cache:clear
php artisan config:clear
```

## Estrutura de Resposta da API

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "city_name": "São Paulo",
      "country_code": "BR",
      "latitude": "-23.5505000",
      "longitude": "-46.6333000",
      "weather_main": "Clear",
      "weather_description": "clear sky",
      "weather_icon": "01d",
      "temperature": "25.50",
      "feels_like": "27.20",
      "temp_min": "22.00",
      "temp_max": "28.00",
      "pressure": 1013,
      "humidity": 65,
      "visibility": "10000.00",
      "wind_speed": "3.50",
      "wind_deg": 180,
      "cloudiness": 0,
      "weather_timestamp": "2025-11-25T19:24:49.000000Z",
      "created_at": "2025-11-25T20:24:49.000000Z",
      "updated_at": "2025-11-25T20:24:49.000000Z"
    }
  ],
  "first_page_url": "http://127.0.0.1:8000/weather/api?page=1",
  "from": 1,
  "last_page": 1,
  "last_page_url": "http://127.0.0.1:8000/weather/api?page=1",
  "links": [...],
  "next_page_url": null,
  "path": "http://127.0.0.1:8000/weather/api",
  "per_page": 10,
  "prev_page_url": null,
  "to": 1,
  "total": 1
}
```

## Troubleshooting

### Erro: "API key not found"
- Verifique se a chave está configurada no `.env`
- Confirme se não há espaços extras na chave
- Certifique-se de que a chave está ativa (pode demorar alguns minutos)

### Erro: "Database not found" 
- Execute: `php artisan migrate`
- Verifique se o arquivo `database/database.sqlite` existe

### Erro 500: Internal Server Error
- Verifique os logs: `storage/logs/laravel.log`
- Confirme as permissões das pastas `storage/` e `bootstrap/cache/`

### Rate Limiting da API
- O plano gratuito tem limite de 1000 calls/dia
- A aplicação implementa delay de 0.1s entre requisições

---

**Nota**: Esta é uma aplicação de demonstração. Para uso em produção, considere implementar cache, autenticação, e outras medidas de segurança.