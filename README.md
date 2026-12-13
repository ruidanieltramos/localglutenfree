# LocalGlutenFree

Aplicação Web de estabelecimentos com opções sem glúten, certificados pela Associação Portuguesa de Celíacos, em vários distritos de Portugal

## Sobre o projeto

O LocalGlutenFree é um projeto desenvolvido, com o objetivo de ajudar pessoas com doença celíaca a descobrir estabelecimentos certificados pela Associação Portuguesa de Celíacos, de forma a que consigam fazer refeições fora de casa, em segurança

## Funcionalidades

- Página inicial
- Lista de Estabelecimentos
- Filtro de Estabelecimentos por Distrito
- Página Individual de cada Estabelecimento
- Listagem de Distritos
- Página Individual de cada Distrito
- Componentes Blade reutilizáveis
- Página "Error 404" personalizada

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

- **distritos:** guarda os distritos disponíveis
- **estabelecimentos:** guarda os dados dos estabelecimentos e em que distrito estão localizados

Foram criados Models, Migrations e Seeders para gerir os dados e as relações entre as tabelas

## Dados de exemplo

A aplicação inclui três distritos:

- Porto
- Lisboa
- Aveiro

Os Seeders inserem 10 estabelecimentos

## Instalação e execução

### 1. Clonar o repositório

git clone https://github.com/ruidanieltramos/localglutenfree.git
cd localglutenfree

### 2. Instalar as dependências

composer install

### 3. Configurar o ficheiro de ambiente

Copiar o ficheiro `.env.example` para `.env`:

cp .env.example .env

### 4. Gerar a chave da aplicação

php artisan key:generate

### 5. Configurar a base de dados

Criar uma base de dados MySQL com o nome `localglutenfree`

No ficheiro `.env`, configurar:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=localglutenfree
DB_USERNAME=root
DB_PASSWORD=

### 6. Executar migrations e seeders

php artisan migrate:fresh --seed

### 7. Iniciar o servidor

php artisan serve

## Utilização de ferramentas de Inteligência Artificial

ChatGPT: Ajuda na compreensão de conceitos, resolução de problemas e revisões de funcionalidades.

## Autor

Rui Ramos - A22507483 - CTeSP de Desenvolvimento Web e Dispositivos Móveis