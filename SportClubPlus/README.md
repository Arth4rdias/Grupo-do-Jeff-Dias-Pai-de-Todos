# SportClub+ Escolar

Sistema web escolar para organizar modalidades esportivas, atividades, inscrições e participação dos estudantes.

## Requisitos

- PHP 8.1+ com extensões PDO, PDO MySQL e mbstring
- MySQL 8+ ou MariaDB compatível
- Apache (XAMPP) ou servidor embutido do PHP

## Instalação local

1. Copie a pasta `SportClubPlus` para `htdocs` (XAMPP) ou configure o document root para `public/`.
2. Importe `database/sportclub_plus.sql` pelo phpMyAdmin ou cliente MySQL.
3. Ajuste usuário e senha em `config/config.php`.
4. Aponte o navegador para `http://localhost/SportClubPlus/public/` (XAMPP) ou rode, na raiz, `php -S localhost:8000 -t public`.
5. Crie a primeira conta pela tela de cadastro e escolha o perfil Administrador. O formulário só permite essa opção quando ainda não existe usuário; depois disso, novas contas são de aluno. Professores e administradores podem ser criados por um administrador na seção Usuários.

## Perfis

- **Administrador:** usuários, modalidades, atividades, grupos e relatórios.
- **Professor:** atividades sob sua responsabilidade, inscrições, presença e grupos.
- **Aluno:** consulta atividades, faz/cancela inscrição, registra interesse e acompanha sua participação.

O projeto usa MVC; `public/index.php` é o ponto de entrada, Controllers autorizam e validam, Models usam PDO, e Views renderizam HTML sem SQL. Toda consulta parametriza valores, formulários de alteração usam CSRF e as senhas são armazenadas com `password_hash()`.

## Escopo

O sistema não realiza avaliação clínica, diagnóstico ou recomendação médica. Dados de participação e interesse servem à organização escolar. Personalize as credenciais do banco antes de publicar em qualquer servidor.
