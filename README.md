# LocalGlutenFree

Aplicação web desenvolvida em Laravel para consultar estabelecimentos com opções sem glúten, organizados por distrito.

## Sobre o projeto

O LocalGlutenFree pretende facilitar a descoberta de restaurantes e outros estabelecimentos onde existem opções alimentares sem glúten.

O projeto foi desenvolvido no âmbito do curso CTeSP de Desenvolvimento Web e Dispositivos Móveis.

## Funcionalidades

- Página inicial.
- Listagem de estabelecimentos.
- Filtro de estabelecimentos por distrito.
- Página individual de cada estabelecimento.
- Listagem dos distritos disponíveis.
- Página individual de cada distrito, com os respetivos estabelecimentos.
- Componentes Blade reutilizáveis.
- Página personalizada para erros 404.

## Tecnologias utilizadas

- PHP 8.5
- Laravel 13.46
- MySQL / MariaDB
- HTML
- CSS
- Blade
- Git e GitHub

## Estrutura da base de dados

A aplicação utiliza duas tabelas principais:

- **distritos:** guarda os distritos disponíveis na aplicação.
- **estabelecimentos:** guarda os dados dos estabelecimentos e a respetiva associação a um distrito.

Foram criados Models, migrations e seeders para gerir os dados.

## Dados de exemplo

A aplicação inclui três distritos:

- Porto
- Lisboa
- Aveiro

Os seeders inserem 10 estabelecimentos de exemplo, distribuídos pelos três distritos.

Alguns dados são ilustrativos e deverão ser verificados antes de qualquer utilização real.

## Instalação e execução

### 1. Clonar o repositório

git clone URL_DO_REPOSITORIO
cd localglutenfree

### 2. Instalar as dependências

composer install

### 3. Configurar o ficheiro de ambiente

cp .env.example .env

### 4. Gerar a chave da aplicação

php artisan key:generate

### 5. Configurar a base de dados

No ficheiro `.env`, configurar a ligação à base de dados MySQL:
Criar previamente uma base de dados com o nome `localglutenfree`.

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=localglutenfree
DB_USERNAME=root
DB_PASSWORD=

### 6. Executar migrations e seeders

php artisan migrate:fresh --seed

Este comando cria as tabelas e insere os dados de exemplo

### 7. Iniciar o servidor

php artisan serve

## Autor

Rui Ramos - A22507483 - CTeSP Desenvolvimento Web e Dispositivos Móveis