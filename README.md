# ConectaSocial

Plataforma web desenvolvida como Projeto Integrador (Programação Web - EAD) voltada à captação, triagem automatizada e compartilhamento de voluntários entre Organizações Não Governamentais (ONGs).

## Tecnologias Utilizadas
- **Front-end:** HTML5, CSS3, Bootstrap 5, JavaScript
- **Back-end:** PHP 8 (PDO)
- **Banco de Dados:** MySQL

## Estrutura de Arquivos
- `database.sql`: Script de criação do banco de dados e tabelas relacionais.
- `conexao.php`: Configuração de conexão segura com o MySQL via PDO.
- `index.php`: Página inicial e autenticação de usuários (Voluntários e ONGs).
- `cadastro.php`: Cadastro unificado com registro de consentimento LGPD.
- `painel_ong.php`: Lógica de compartilhamento de voluntários aprovados entre ONGs parceiras.

## Como Executar
1. Importe o arquivo `database.sql` no seu servidor MySQL.
2. Configure as credenciais de acesso no arquivo `conexao.php`.
3. Coloque os arquivos no diretório raiz do seu servidor Apache (XAMPP, WAMP, Laragon, etc.) e acesse `index.php` pelo navegador.
