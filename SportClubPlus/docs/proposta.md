# Proposta de Projeto — SportClub+ Escolar

## 1. Identificação

**Sistema:** SportClub+ Escolar  
**Área:** saúde, esporte, atividade física e integração estudantil  
**Turma:** 2º DS — Noturno  
**Integrantes:** Adrian, Dias, Vasco, João e Victor Hugo  
**Produto:** plataforma web para organizar atividades esportivas da escola, facilitar inscrições e aproximar estudantes iniciantes e experientes com orientação de professores.

## 2. Problema, solução e usuários

Alguns estudantes gostariam de praticar esportes, mas deixam de participar por falta de experiência, insegurança ou receio de não acompanhar os colegas. A escola também pode ter dificuldade para divulgar modalidades, organizar treinos, controlar inscrições e acompanhar a participação.

O SportClub+ Escolar reúne modalidades, atividades e inscrições em um ambiente único. Professores organizam treinos e registram presença; estudantes descobrem opções, informam seus interesses esportivos e acompanham sua participação. Grupos de aprendizagem permitem que estudantes experientes apoiem iniciantes sob supervisão docente.

Os usuários são alunos, professores de Educação Física/treinadores e administradores escolares. O sistema apoia organização e integração; não realiza diagnóstico nem avaliação clínica.

## 3. Escopo

**Incluído:** autenticação por perfil; gestão de contas de alunos e professores; modalidades; atividades e capacidade; inscrições e cancelamentos; presença; interesses e nível de experiência declarado; grupos colaborativos supervisionados; painel e consultas.

**Fora do escopo:** prontuário, diagnóstico, recomendação médica, notas escolares, pagamentos, comunicação externa e aplicativo nativo.

## 4. Requisitos Funcionais

| Código | Requisito | Camada/telas principais |
|---|---|---|
| RF01 | O sistema deve permitir cadastro, login e logout de usuários. | Login/cadastro; AuthController; User |
| RF02 | O sistema deve permitir ao administrador cadastrar, consultar, editar e desativar contas de alunos e professores. | Usuários; PortalController; User |
| RF03 | O sistema deve permitir cadastrar, consultar, editar e excluir modalidades; modalidades usadas em atividades devem ser arquivadas. | Modalidades; PortalController; Sport |
| RF04 | O sistema deve permitir cadastrar, listar, editar e cancelar atividades esportivas. | Atividades; PortalController; Activity |
| RF05 | O sistema deve permitir que alunos se inscrevam e cancelem a própria inscrição em atividades abertas com vaga. | Atividades/Participação; PortalController; Participation |
| RF06 | O sistema deve permitir que professores consultem participantes de atividades sob sua responsabilidade. | Participação; PortalController; Participation |
| RF07 | O sistema deve permitir ao professor registrar e atualizar presença dos inscritos em suas atividades. | Participação; PortalController; Participation |
| RF08 | O sistema deve permitir que alunos registrem modalidade de interesse, nível de experiência e disponibilidade para ajudar colegas. | Interesses; PortalController; Collaboration |
| RF09 | O sistema deve permitir que professores/admin criem grupos vinculados a atividades e adicionem estudantes como participantes ou apoiadores. | Grupos; PortalController; Collaboration |
| RF10 | O sistema deve exibir indicadores de estudantes, modalidades, atividades futuras e inscrições ativas. | Painel; PortalController; Participation |
| RF11 | O sistema deve permitir consultar alunos e interesses esportivos cadastrados. | Alunos/Interesses; PortalController; User/Collaboration |
| RF12 | O sistema deve permitir buscar atividades por título, modalidade ou local. | Atividades; PortalController; Activity |

## 5. Requisitos Não Funcionais

| Código | Requisito | Categoria |
|---|---|---|
| RNF01 | Senhas devem ser gravadas com `password_hash()` e verificadas com `password_verify()`. | Segurança |
| RNF02 | Todas as consultas devem usar PDO prepared statements para valores variáveis. | Segurança |
| RNF03 | A tentativa de abrir página interna sem sessão deve redirecionar para login; cada operação deve verificar o perfil no servidor. | Segurança |
| RNF04 | Em uso local normal, o painel com indicadores e as listagens devem responder em até 3 segundos. | Desempenho |
| RNF05 | As telas devem permanecer utilizáveis em largura de 360 px e em desktop de 1280 px, sem rolagem horizontal da página. | Usabilidade |
| RNF06 | Formulários devem validar no navegador e no Controller; mensagens não devem revelar erros SQL/PHP. | Confiabilidade |
| RNF07 | Formulários de alteração devem validar token CSRF e textos exibidos devem ser escapados para HTML. | Segurança |
| RNF08 | A interface deve usar mensagens inclusivas e não constranger estudantes iniciantes. | Acessibilidade/inclusão |

## 6. Regras de Negócio

| Código | Regra | Justificativa |
|---|---|---|
| RN01 | Um aluno só pode ter uma inscrição ativa por atividade. | Evitar duplicação de vagas. |
| RN02 | A inscrição só pode ser confirmada se a atividade estiver aberta e houver vaga. | Respeitar capacidade e estado da atividade. |
| RN03 | Cada professor só pode editar atividades atribuídas a ele e marcar presença nos próprios treinos. | Delimitar responsabilidade. |
| RN04 | O aluno só pode cancelar inscrição e consultar participação da própria conta. | Proteger dados individuais. |
| RN05 | Cada aluno pode ter apenas um interesse por modalidade; nova declaração atualiza o registro existente. | Evitar duplicatas. |
| RN06 | Um grupo colaborativo deve estar ligado a uma atividade e supervisionado por professor/administrador. | Manter orientação adulta. |
| RN07 | Uma conta com histórico não é apagada fisicamente; desativá-la bloqueia acesso e preserva inscrições e presenças. | Preservar integridade e histórico. |
| RN08 | A lotação conta apenas inscrições com status ativo. | Cancelamentos liberam vaga. |

## 7. Modelo de dados

| Tabela | Campos principais | Relacionamentos |
|---|---|---|
| `users` | id, name, email, password_hash, role, class_name, active, created_at | Um usuário professor organiza várias atividades; um aluno tem várias inscrições/interesses. |
| `sports` | id, name, description, active, created_by | Uma modalidade possui várias atividades e interesses. |
| `activities` | id, sport_id, teacher_id, title, details, activity_date, start_time, end_time, location, capacity, status | Uma atividade possui várias inscrições e pode ter grupos. |
| `enrollments` | id, activity_id, student_id, status, enrolled_at | Liga aluno à atividade; único por aluno/atividade. |
| `attendance` | id, enrollment_id, attended, note, marked_by, marked_at | Até uma presença por inscrição. |
| `interests` | id, student_id, sport_id, experience, wants_to_help, note | Único por aluno/modalidade. |
| `training_groups` | id, activity_id, teacher_id, name, description | Uma atividade pode ter grupos supervisionados. |
| `training_group_members` | group_id, student_id, is_mentor, joined_at | Relação N:N entre grupo e aluno. |

O banco inclui vários relacionamentos 1:N, como usuário-professor → atividades e atividade → inscrições. As chaves e índices estão no script `database/sportclub_plus.sql`.

## 8. Mapa requisito → MVC

| Requisito | Tipo | View | Controller | Model |
|---|---|---|---|---|
| RF01 | RF | `auth/login.php`, `auth/register.php` | `AuthController.php` | `User.php` |
| RF02 | RF | `users/index.php` | `PortalController.php` | `User.php` |
| RF03 | RF | `sports/index.php` | `PortalController.php` | `Sport.php` |
| RF04 | RF | `activities/index.php` | `PortalController.php` | `Activity.php` |
| RF05 | RF | `activities/index.php`, `participation/index.php` | `PortalController.php` | `Activity.php`, `Participation.php` |
| RF06–RF07 | RF | `participation/index.php` | `PortalController.php` | `Participation.php` |
| RF08 | RF | `interests/index.php` | `PortalController.php` | `Collaboration.php` |
| RF09 | RF | `groups/index.php` | `PortalController.php` | `Collaboration.php` |
| RF10 | RF | `dashboard.php` | `PortalController.php` | `Participation.php`, `Activity.php` |
| RF12 | RF | `activities/index.php` | `PortalController.php` | `Activity.php` |
| RNF01–RNF02 | RNF | — | `AuthController.php` | `User.php`, `Database.php` |
| RNF03, RNF06–RNF07 | RNF | formulários/layout | `Security.php`, `PortalController.php` | — |
| RNF04 | RNF | `dashboard.php` e Models | `PortalController.php` | `Participation.php`, `Activity.php` |
| RNF05, RNF08 | RNF | `public/assets/style.css`, todas as Views | — | — |
| RN01–RN02 | RN | mensagem no formulário | `PortalController.php` | `Participation.php`, `Activity.php` |
| RN03–RN04 | RN | telas filtradas por usuário | `Security.php`, `PortalController.php` | `Participation.php` |
| RN05–RN06 | RN | formulários de interesse/grupo | `PortalController.php` | `Collaboration.php` |
| RN07–RN08 | RN | usuários/atividades | `PortalController.php` | `User.php`, `Activity.php` |

Um requisito pode atravessar View, Controller e Model. Regras e permissões são conferidas no servidor.

## 9. Protótipo das três telas

1. **Login/cadastro:** marca SportClub+, mensagem acolhedora, campos de e-mail e senha e ação de criar conta. Implementado em `auth/login.php` e `auth/register.php`.
2. **Painel principal:** saudação, indicadores para equipe escolar e cartões de atividades com modalidade, data, local, professor e vagas. Implementado em `dashboard.php`.
3. **Processo principal — atividade e inscrição:** lista de treinos e, para o aluno, botão “Quero participar”; para professor/admin, formulário de organização da atividade. Implementado em `activities/index.php`.

As próprias telas do sistema servem como protótipo navegável. Capturas podem ser adicionadas ao PDF após execução local.

## 10. Divisão de tarefas

| Integrante | Responsabilidade inicial |
|---|---|
| Adrian | Documentação, requisitos, escopo e apoio à integração. |
| Dias | Cadastro, consulta, edição e desativação de alunos; validações. |
| Vasco | Modalidades, atividades e inscrições. |
| João | Contas de professores, atribuição e organização de atividades. |
| Victor Hugo | Interesses, grupos colaborativos, presença e consultas. |

Responsabilidades podem ser ajustadas pelo grupo conforme a implementação.

## 11. Repositório

Link do GitHub: **[Inserir link do repositório do grupo]**

