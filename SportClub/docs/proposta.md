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
| RF01 | O sistema deve permitir o cadastro de uma conta de usuário. | Cadastro; AuthController; User |
| RF02 | O sistema deve autenticar um usuário com e-mail e senha. | Login; AuthController; User |
| RF03 | O sistema deve permitir que um usuário encerre a própria sessão. | Menu da conta; AuthController; — |
| RF04 | O sistema deve permitir ao administrador cadastrar, listar, editar e excluir contas de usuários, removendo também os registros vinculados. | Usuários; PortalController; User |
| RF05 | O sistema deve permitir ao administrador cadastrar, listar, editar e excluir modalidades esportivas e os registros vinculados. | Modalidades; PortalController; Sport |
| RF06 | O sistema deve permitir ao administrador cadastrar, listar, editar e excluir atividades, podendo também cancelá-las para preservar o histórico. | Atividades; PortalController; Activity |
| RF07 | O sistema deve permitir que o aluno se inscreva em uma atividade aberta com vaga. | Atividades; PortalController; Activity/Participation |
| RF08 | O sistema deve permitir que o aluno cancele a própria inscrição. | Participação; PortalController; Participation |
| RF09 | O sistema deve permitir que o professor consulte participantes das atividades sob sua responsabilidade. | Participação; PortalController; Participation |
| RF10 | O sistema deve permitir que o professor registre a presença de cada inscrito. | Participação; PortalController; Participation |
| RF11 | O sistema deve permitir que o aluno registre interesse em uma modalidade esportiva. | Interesses; PortalController; Collaboration |
| RF12 | O sistema deve permitir que o aluno declare seu nível de experiência em uma modalidade. | Interesses; PortalController; Collaboration |
| RF13 | O sistema deve permitir que o aluno informe se pode ajudar colegas em uma modalidade. | Interesses; PortalController; Collaboration |
| RF14 | O sistema deve permitir que o professor crie grupos colaborativos vinculados a atividades. | Grupos; PortalController; Collaboration |
| RF15 | O sistema deve permitir que o professor adicione alunos a um grupo colaborativo. | Grupos; PortalController; Collaboration |
| RF16 | O sistema deve exibir indicadores de estudantes, modalidades, atividades futuras e inscrições ativas no painel. | Painel; PortalController; Participation |
| RF17 | O sistema deve permitir consultar alunos e interesses esportivos cadastrados. | Alunos/Interesses; PortalController; User/Collaboration |
| RF18 | O sistema deve permitir buscar atividades por título, modalidade ou local. | Atividades; PortalController; Activity |

## 5. Requisitos Não Funcionais

| Código | Requisito | Categoria |
|---|---|---|
| RNF01 | O sistema deve armazenar senhas usando `password_hash()` e conferi-las com `password_verify()`. | Segurança |
| RNF02 | O sistema deve executar consultas ao banco por prepared statements PDO. | Segurança |
| RNF03 | O sistema deve redirecionar para o login quando uma pessoa não autenticada abrir uma rota interna. | Segurança |
| RNF04 | O sistema deve verificar o perfil autorizado no servidor antes de executar cada operação restrita. | Segurança |
| RNF05 | O sistema deve exibir o painel e as listagens em até 3 segundos em uso local normal. | Desempenho |
| RNF06 | O sistema deve manter as telas utilizáveis em larguras de 360 px e 1280 px. | Usabilidade |
| RNF07 | O sistema deve validar cada formulário no navegador e novamente no Controller. | Confiabilidade |
| RNF08 | O sistema deve exibir mensagem amigável sem revelar erros brutos de PHP ou MySQL. | Confiabilidade |
| RNF09 | O sistema deve validar token CSRF em todo formulário que altera dados. | Segurança |
| RNF10 | O sistema deve escapar conteúdo dinâmico antes de inseri-lo no HTML. | Segurança |
| RNF11 | O sistema deve usar linguagem respeitosa que incentive estudantes iniciantes. | Inclusão |

## 6. Regras de Negócio

| Código | Regra | Justificativa |
|---|---|---|
| RN01 | Um aluno só pode ter uma inscrição ativa por atividade. | Evitar duplicação de vagas. |
| RN02 | A inscrição só pode ser confirmada se a atividade estiver aberta e houver vaga. | Respeitar capacidade e estado da atividade. |
| RN03 | Cada professor só pode editar atividades atribuídas a ele e marcar presença nos próprios treinos. | Delimitar responsabilidade. |
| RN04 | O aluno só pode cancelar inscrição e consultar participação da própria conta. | Proteger dados individuais. |
| RN05 | Cada aluno pode ter apenas um interesse por modalidade; nova declaração atualiza o registro existente. | Evitar duplicatas. |
| RN06 | Um grupo colaborativo deve estar ligado a uma atividade e supervisionado por professor/administrador. | Manter orientação adulta. |
| RN07 | Ao excluir uma conta, o sistema também exclui permanentemente os registros vinculados; o administrador não pode excluir a própria conta conectada. | Preservar integridade e histórico. |
| RN08 | A lotação conta apenas inscrições com status ativo. | Cancelamentos liberam vaga. |
| RN09 | Ao excluir uma modalidade, o sistema também exclui permanentemente suas atividades, inscrições, presenças, grupos e interesses vinculados. | Preservar vínculos e histórico. |
| RN10 | Ao excluir uma atividade, o sistema também exclui permanentemente as inscrições, presenças e grupos vinculados; o administrador pode cancelá-la para preservar o histórico. | Preservar inscrições, presenças e grupos. |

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
| RF01 | RF | `views/auth/register.php` | `controllers/AuthController.php` | `models/User.php` |
| RF02 | RF | `views/auth/login.php` | `controllers/AuthController.php` | `models/User.php` |
| RF03 | RF | `views/layout.php` | `controllers/AuthController.php` | — |
| RF04 | RF | `views/users/index.php` | `controllers/PortalController.php` | `models/User.php` |
| RF05 | RF | `views/sports/index.php` | `controllers/PortalController.php` | `models/Sport.php` |
| RF06 | RF | `views/activities/index.php` | `controllers/PortalController.php` | `models/Activity.php` |
| RF07 | RF | `views/activities/index.php` | `controllers/PortalController.php` | `models/Participation.php` |
| RF08 | RF | `views/participation/index.php` | `controllers/PortalController.php` | `models/Participation.php` |
| RF09 | RF | `views/participation/index.php` | `controllers/PortalController.php` | `models/Participation.php` |
| RF10 | RF | `views/participation/index.php` | `controllers/PortalController.php` | `models/Participation.php` |
| RF11 | RF | `views/interests/index.php` | `controllers/PortalController.php` | `models/Collaboration.php` |
| RF12 | RF | `views/interests/index.php` | `controllers/PortalController.php` | `models/Collaboration.php` |
| RF13 | RF | `views/interests/index.php` | `controllers/PortalController.php` | `models/Collaboration.php` |
| RF14 | RF | `views/groups/index.php` | `controllers/PortalController.php` | `models/Collaboration.php` |
| RF15 | RF | `views/groups/index.php` | `controllers/PortalController.php` | `models/Collaboration.php` |
| RF16 | RF | `views/dashboard.php` | `controllers/PortalController.php` | `models/Participation.php`, `models/Activity.php` |
| RF17 | RF | `views/students/index.php`, `views/interests/index.php` | `controllers/PortalController.php` | `models/User.php`, `models/Collaboration.php` |
| RF18 | RF | `views/activities/index.php` | `controllers/PortalController.php` | `models/Activity.php` |
| RNF01 | RNF | — | `controllers/AuthController.php` | `models/User.php` |
| RNF02 | RNF | — | — | `app/Core/Database.php`, `models/*.php` |
| RNF03 | RNF | — | `app/Core/Security.php`, `public/index.php` | — |
| RNF04 | RNF | — | `app/Core/Security.php`, `controllers/PortalController.php` | — |
| RNF05 | RNF | `views/dashboard.php` | `controllers/PortalController.php` | `models/Participation.php`, `models/Activity.php` |
| RNF06 | RNF | `public/assets/style.css` | — | — |
| RNF07 | RNF | formulários em `views/` | `controllers/AuthController.php`, `controllers/PortalController.php` | — |
| RNF08 | RNF | `views/layout.php` | `public/index.php` | — |
| RNF09 | RNF | formulários em `views/` | `app/Core/Security.php` | — |
| RNF10 | RNF | `views/*.php` | `app/Core/Security.php` | — |
| RNF11 | RNF | textos em `views/` | — | — |
| RN01 | RN | `views/activities/index.php` | `controllers/PortalController.php` | `models/Participation.php`, `database/sportclub_plus.sql` |
| RN02 | RN | `views/activities/index.php` | `controllers/PortalController.php` | `models/Participation.php`, `models/Activity.php` |
| RN03 | RN | `views/activities/index.php`, `views/participation/index.php` | `controllers/PortalController.php` | `models/Activity.php`, `models/Participation.php` |
| RN04 | RN | `views/participation/index.php` | `controllers/PortalController.php` | `models/Participation.php` |
| RN05 | RN | `views/interests/index.php` | `controllers/PortalController.php` | `models/Collaboration.php`, `database/sportclub_plus.sql` |
| RN06 | RN | `views/groups/index.php` | `controllers/PortalController.php` | `models/Collaboration.php` |
| RN07 | RN | `views/users/index.php` | `controllers/PortalController.php` | `models/User.php` |
| RN08 | RN | `views/activities/index.php` | `controllers/PortalController.php` | `models/Participation.php` |
| RN09 | RN | `views/sports/index.php` | `controllers/PortalController.php` | `models/Sport.php`, `database/sportclub_plus.sql` |
| RN10 | RN | `views/activities/index.php` | `controllers/PortalController.php` | `models/Activity.php`, `database/sportclub_plus.sql` |

Um requisito pode atravessar View, Controller e Model. Regras e permissões são conferidas no servidor.

## 9. Protótipo das três telas

1. **Login/cadastro:** marca SportClub+, mensagem acolhedora, campos de e-mail e senha e ação de criar conta. Implementado em `views/auth/login.php` e `views/auth/register.php`.
2. **Painel principal:** saudação, indicadores para equipe escolar e cartões de atividades com modalidade, data, local, professor e vagas. Implementado em `views/dashboard.php`.
3. **Processo principal — atividade e inscrição:** lista de treinos e, para o aluno, botão “Quero participar”; para professor/admin, formulário de organização da atividade. Implementado em `views/activities/index.php`.

As telas reais do sistema estão em `views/`; o apêndice visual deste PDF também inclui um protótipo para cada uma das três telas exigidas.

## 10. Divisão de tarefas

| Integrante | Responsabilidade inicial | Requisitos com responsável direto |
|---|---|---|
| Adrian | Documentação, requisitos, escopo, protótipo e integração. | RNF05, RNF06 |
| Dias | Cadastro, consulta, edição e exclusão de usuários e registros vinculados; validações e autenticação. | RF01–RF04, RNF01–RNF04, RNF07–RNF10, RN04, RN07 |
| Vasco | Modalidades, atividades e inscrições. | RF05–RF08, RF18, RN01, RN02, RN08–RN10 |
| João | Professores/treinadores, atribuição e supervisão de grupos. | RF14, RF15, RN03, RN06 |
| Victor Hugo | Interesses, presença, participação, grupos e consultas. | RF09–RF13, RF16, RF17, RNF11, RN05 |

Responsabilidades podem ser ajustadas pelo grupo conforme a implementação.

## 11. Repositório

Link do GitHub: **[Inserir link do repositório do grupo]**




