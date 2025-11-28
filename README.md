# Weather App - Aplicação Laravel para Dados Meteorológicos

Esta é uma aplicação web desenvolvida em PHP usando o framework Laravel que consome a API pública da OpenWeatherMap para exibir dados meteorológicos de forma organizada.

## 🌟 Funcionalidades

- **Busca por Cidade**: Busque dados meteorológicos de qualquer cidade do mundo
- **Dados Populares**: Carregue dados de cidades populares brasileiras automaticamente
- **Interface Responsiva**: Design moderno com Bootstrap 5
- **Filtros e Ordenação**: Filtre por cidade e ordene por diferentes parâmetros
- **API REST**: Endpoint para consumir dados em formato JSON
- **Geolocalização**: Use sua localização atual para buscar dados meteorológicos
- **Persistência**: Todos os dados são armazenados no banco de dados

## 🚀 Tecnologias Utilizadas

- **PHP 8.1+**
- **Laravel 12.x**
- **SQLite** (configurável para MySQL)
- **Bootstrap 5**
- **Font Awesome**
- **OpenWeatherMap API**

## 📋 Pré-requisitos

- PHP 8.1 ou superior
- Composer
- Extensões PHP: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath
- Chave da API OpenWeatherMap (gratuita)

## 🔧 Instalação e Configuração

### 1. Clone/Download do Projeto

O projeto já está configurado em: `d:\agoraa\desafio\weather-app`

### 2. Instalar Dependências

```bash
cd d:\agoraa\desafio\weather-app
composer install
```

### 3. Configurar Ambiente

O arquivo `.env` já está configurado com SQLite. Para usar MySQL, edite:

```env
# Configuração do Banco (SQLite - já configurado)
DB_CONNECTION=sqlite

# Para MySQL (descomente e configure):
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=weather_app
# DB_USERNAME=root
# DB_PASSWORD=

# Configuração da API OpenWeatherMap (OBRIGATÓRIO)
OPENWEATHERMAP_API_KEY=your_api_key_here
OPENWEATHERMAP_BASE_URL=https://api.openweathermap.org/data/2.5
```

### 4. Obter Chave da API OpenWeatherMap

1. Acesse: https://openweathermap.org/api
2. Crie uma conta gratuita
3. Obtenha sua chave da API
4. Substitua `your_api_key_here` no arquivo `.env`

### 5. Executar Migrações

```bash
php artisan migrate
```

### 6. Iniciar Servidor

```bash
php artisan serve
```

A aplicação estará disponível em: http://127.0.0.1:8000

## 🗃️ Estrutura do Banco de Dados

### Tabela: weather_data

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | Chave primária |
| city_name | varchar(255) | Nome da cidade |
| country_code | varchar(2) | Código do país |
| latitude | decimal(10,7) | Latitude |
| longitude | decimal(10,7) | Longitude |
| weather_main | varchar(255) | Condição principal (Clear, Clouds, etc.) |
| weather_description | varchar(255) | Descrição detalhada |
| weather_icon | varchar(10) | Código do ícone |
| temperature | decimal(5,2) | Temperatura em Celsius |
| feels_like | decimal(5,2) | Sensação térmica |
| temp_min | decimal(5,2) | Temperatura mínima |
| temp_max | decimal(5,2) | Temperatura máxima |
| pressure | int | Pressão atmosférica (hPa) |
| humidity | int | Umidade (%) |
| visibility | decimal(8,2) | Visibilidade (metros) |
| wind_speed | decimal(5,2) | Velocidade do vento (m/s) |
| wind_deg | int | Direção do vento (graus) |
| cloudiness | int | Cobertura de nuvens (%) |
| weather_timestamp | timestamp | Data/hora dos dados meteorológicos |
| created_at | timestamp | Data de criação do registro |
| updated_at | timestamp | Data de atualização do registro |

## 🛣️ Rotas da API

### Web Routes
- `GET /` - Dashboard principal
- `POST /weather/fetch-by-city` - Buscar por cidade
- `POST /weather/fetch-by-coordinates` - Buscar por coordenadas
- `POST /weather/fetch-popular` - Buscar cidades populares
- `DELETE /weather/{id}` - Deletar registro

### API Routes
- `GET /weather/api` - Dados em formato JSON

## 🎯 Como Usar

### 1. Buscar Dados por Cidade
1. Digite o nome da cidade no campo de busca
2. Clique em buscar
3. Os dados serão salvos no banco e exibidos

### 2. Carregar Cidades Populares
- Clique em "Atualizar Cidades Populares" para carregar dados de cidades brasileiras

### 3. Usar Localização Atual
- Clique em "Usar Localização" para buscar dados da sua localização

### 4. Filtrar e Ordenar
- Use os filtros para buscar cidades específicas
- Ordene por temperatura, umidade, etc.

## 🔧 Comandos Artisan Disponíveis

### Buscar Dados Iniciais
```bash
# Buscar dados para cidades populares
php artisan weather:fetch-initial

# Buscar dados para cidades específicas
php artisan weather:fetch-initial --cities="São Paulo,Rio de Janeiro,Brasília"
```

## 📝 Licença

Este projeto é open-source e está disponível sob a MIT License.

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
