# Integra Tech: gestão psicossocial escolar
Arquitetura **MVC** própria em PHP (fácil de explicar: Model = dados, View = telas, Controller = regras, `public/index.php` = roteador).
Front-end: **Bootstrap 5**, **Bootstrap Icons**, **Chart.js** e **VLibras** (acessibilidade em Libras), todos por CDN (precisa de internet).
## Instalação (XAMPP/WAMP ou PHP + MySQL)
1. Inicie o MySQL. 2. No terminal, na pasta do projeto: `php database/instalar.php` (se o root tiver senha: `php database/instalar.php SENHA`).
   Isso cria o banco, as tabelas, os dados de teste e o usuário MySQL **IntegraTech / Psico3457**, que o sistema usa no lugar do root (`app/config.php`).
   Sem terminal: importe `database/schema.sql` e rode `database/usuario.sql` no phpMyAdmin.
3. `php -S localhost:8000 -t public` e abra http://localhost:8000
## Logins (senha 123456: troque em "Alterar senha")
`admin`, `psicologo`, `assistente`, `gestor`, `escolar`.
## Permissões por perfil
| Perfil | Acessa |
|---|---|
| admin | Painel, agenda, relatórios, usuários, listas do sistema, histórico de alterações, backup |
| psicologo / assistente | Painel, estudantes, atendimentos, agenda, relatórios (leem só os registros técnicos da própria área) |
| gestor | Painel, agenda sem nomes, relatórios e CSV (dados agregados) |
| escolar | Painel e agenda sem nomes |
Qualquer URL restrita digitada sem permissão devolve a página 403; sem login, volta para o login.
## Segurança
Senhas com hash (password_hash/bcrypt) · política de senha forte (8+, letras e números) · bloqueio após 5 tentativas erradas em 10 min · CSRF em todo POST · consultas preparadas (SQL injection) · saída escapada (XSS) · cookies HttpOnly/SameSite · sessão expira em 30 min · cabeçalhos de segurança · histórico de ações e de alterações (antes/depois) · backup pelo painel do admin.
Para usar em produção: ative HTTPS (o cookie de sessão já vira "Secure" automaticamente) e troque as senhas de teste.
## Recursos
Listas editáveis pelo admin (categorias, tipos de ação, destinos) · encaminhamentos individuais com prazo e status · edição de atendimentos pelo autor com histórico antes/depois · Cadastro em 3 etapas · categorias com seleção múltipla · modalidade, tipo de ação, destino na rede e responsável · fluxo em 9 etapas com encerramento ou continuidade · protocolo de urgência · agenda · painel com gráficos · relatórios com filtro, CSV e impressão · gestão de usuários e de senhas.

