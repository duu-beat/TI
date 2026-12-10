# Auditoria arquitetural, UX e desempenho

**Data:** 10 de dezembro de 2026  
**Branch analisada:** `main`  
**Commit analisado:** `a4cbf15`  
**Escopo:** aplicação Laravel, rotas, backend, banco, views Blade, experiência por perfil, acessibilidade, testes e operação.

## Diagnóstico executivo

O projeto está em um estágio funcional avançado. A base já tem separação por perfis, policies, middleware, Actions, Services, Enums, SoftDeletes, inventário rastreável, QR Code, termos digitais, SLA, escalonamento, relatórios, notificações e 150 rotas registradas.

O principal limite atual não é falta de funcionalidades. É a falta de uma camada de padronização e otimização que acompanhe o crescimento do sistema. A aplicação acumulou muitas telas e fluxos em Blade, mas ainda não possui um design system aplicado de forma consistente, uma estratégia clara para tabelas e filtros densos, nem uma política uniforme para carregamento assíncrono, estados de interface e tradução.

A recomendação é interromper a expansão de funcionalidades por uma etapa curta de estabilização de experiência e desempenho. Essa etapa deve reduzir duplicação visual, medir consultas reais, limitar carregamentos sem paginação, consolidar mensagens e criar testes de navegação visual para os fluxos críticos.

## O que já está bem resolvido

- A autorização está distribuída entre middleware e policies específicas para chamados, ativos, fornecedores, localizações, visitas, relatórios, conhecimento, tags, checklists e notificações.
- O domínio de chamados está separado em Actions, Services, Events, Observers, Requests e Enums.
- O inventário tem recursos acima do básico: histórico de movimentações, QR Code, fornecedor, filial, setor, garantia, contrato, importação CSV, termo digital e assinatura.
- O projeto já possui índices relevantes para chamados, notificações, anexos, visitas, conhecimento e inventário.
- A suíte atual cobre autenticação, autorização, segurança, chamados, anexos, inventário, QR Code, termos, fornecedores, relatórios e páginas públicas.
- A auditoria mobile recente confirmou ausência de overflow global nas páginas capturadas em 393 × 852 px e 768 × 1024 px.
- O locale não foi alterado automaticamente e a integração existente com o GitHub está associada ao perfil `duu-beat`.

## Inventário técnico analisado

- 150 rotas web e de API listadas pelo Laravel.
- 147 views Blade.
- 255 arquivos PHP em aplicação, rotas, configuração, banco e testes.
- 44 migrations.
- 41 arquivos de teste.
- 31 controllers, incluindo áreas Pública, Cliente, Admin e Master.
- Frontend baseado em Blade, Tailwind, Alpine.js, Livewire e Vite.
- Scheduler registrado para executar `tickets:escalate-overdue` a cada 15 minutos.
- API pública ainda limitada à rota padrão `api/user`.

## Achados confirmados por prioridade

### P0 — estabilização antes de novas funcionalidades

#### 1. Existem carregamentos sem limite em telas administrativas

**Evidência:** `Admin/CannedResponseController` usa `CannedResponse::orderBy(...)->get()`. `Admin/ChecklistController` carrega todos os modelos com `latest()->get()`. `Admin/InventoryLocationController` carrega filiais e setores completos. `Admin/SupplierController` carrega todos os fornecedores. `Admin/ReportController` carrega todos os administradores e usa `get()` em exportações. `Admin/TicketController` carrega até 500 chamados em uma operação.

**Impacto:** o tempo de resposta e o consumo de memória crescem junto com a base. Uma tela rápida com poucos dados pode ficar lenta quando a empresa tiver milhares de chamados, respostas, fornecedores ou modelos.

**Recomendação:** definir paginação para listas visuais, `limit` para selects e buscas assíncronas para usuários, fornecedores e localizações. Exportações devem usar `lazyById()` ou `chunkById()` e selecionar apenas as colunas necessárias. O limite de 500 chamados deve ser uma decisão explícita de produto, não uma proteção acidental.

**Teste obrigatório:** medir tempo, memória e quantidade de consultas com factories de 1 mil, 10 mil e 100 mil registros.

#### 2. A maior parte da interface está concentrada em views Blade muito extensas

**Evidência:** `admin/tickets/show.blade.php` possui aproximadamente 44 KB, `admin/dashboard.blade.php` 31 KB, `layouts/site.blade.php` 29 KB, `client/tickets/create.blade.php` 28 KB e `layouts/app.blade.php` 21 KB. Há outras views entre 16 KB e 27 KB.

**Impacto:** alterações pequenas ficam arriscadas, a revisão visual demora mais, e padrões diferentes podem surgir entre telas que deveriam funcionar da mesma maneira. O risco não é apenas estética: modais, formulários e estados de carregamento podem divergir em acessibilidade e comportamento.

**Recomendação:** extrair componentes semânticos por domínio, começando por cabeçalho de página, botão de ação, filtro, tabela responsiva, modal, alertas, badge de status, empty state, skeleton e paginação. A extração deve ser incremental, sem alterar rotas ou contratos.

**Teste obrigatório:** testes de renderização das páginas afetadas e captura visual antes/depois em desktop e mobile.

### P1 — alto impacto no uso diário

#### 3. Modais, alertas e mensagens ainda não seguem um padrão único

**Evidência:** há modais em fornecedores, localizações, tags, detalhes de chamados, Master, layouts e componentes. A correção recente de “Salvar Ativo” demonstrou que o mesmo catálogo podia ser reutilizado em contextos diferentes sem um rótulo genérico adequado. Controllers também alternam entre traduções e mensagens literais.

**Impacto:** o usuário pode encontrar botões com nomes incompatíveis, modais com dimensões e foco diferentes, mensagens em idiomas ou tons distintos e ações importantes em posições variadas.

**Recomendação:** criar um contrato visual para modal: título, descrição curta, foco inicial, `aria-labelledby`, `aria-describedby`, fechamento por Escape, retorno de foco, área de ações e comportamento em 393 px. Separar traduções de domínio de traduções de componentes. Migrar mensagens hardcoded dos controllers para catálogos sem alterar as chaves existentes.

#### 4. O frontend administrativo está visualmente denso

**Evidência:** o Admin reúne chamados, Kanban, relatórios, inventário, ativos, fornecedores, filiais, setores, garantias, contratos, visitas, Wiki, tags, checklists, respostas prontas e escalonamento. Algumas páginas concentram filtros, tabelas, ações e modais na mesma área.

**Impacto:** o usuário precisa decidir entre muitas ações ao mesmo tempo. Em celular, a rolagem horizontal das tabelas resolve o overflow, mas não resolve a carga cognitiva.

**Recomendação:** aplicar hierarquia de ações. Manter uma ação primária por tela, agrupar ações secundárias em menu, mover filtros avançados para painel recolhível, mostrar resumo antes da tabela e preservar filtros na URL. Em chamados, separar claramente “estado”, “próxima ação”, “histórico” e “dados técnicos”. Em ativos, separar identificação, responsabilidade, localização e documentos em abas ou seções progressivas.

#### 5. Falta uma estratégia consistente para estados de carregamento, vazio, erro e sucesso

**Evidência:** existem componentes de skeleton, empty state, flash notifications e uploader, mas as views grandes também contêm lógica própria de apresentação. A cobertura de testes é majoritariamente funcional e não comprova todos os estados visuais de cada módulo.

**Impacto:** algumas páginas podem parecer travadas, vazias ou inconsistentes durante consultas, filtros, upload, geração de PDF e operações demoradas.

**Recomendação:** definir quatro estados obrigatórios para cada listagem e formulário: carregando, vazio, erro recuperável e sucesso. Usar o mesmo componente visual e mensagens orientadas à ação. Para operações demoradas, bloquear apenas o botão acionado e mostrar progresso, em vez de bloquear a página inteira.

### P2 — melhorias importantes de arquitetura e operação

#### 6. Notificações síncronas podem aumentar a latência das ações

**Evidência:** `CreateTicket` e `ReplyToTicket` obtêm administradores com `User::admins()->get()` e disparam notificações. O projeto possui Jobs, Reverb, Events e configuração de fila, mas o fluxo de produção ainda precisa de uma política operacional explícita para workers, retry e fila real.

**Impacto:** abrir um chamado ou responder pode ficar mais lento quando houver muitos administradores, envio de e-mail ou falha temporária de provedor.

**Recomendação:** tornar notificações e geração de documentos assíncronas quando não forem necessárias para concluir a resposta HTTP. Definir filas por prioridade, tentativas, backoff, `failed_jobs`, idempotência e monitoramento. O retorno ao usuário deve confirmar a operação principal sem esperar o envio de todos os avisos.

#### 7. O scheduler tem uma única rotina crítica e não há evidência de operação completa documentada

**Evidência:** `routes/console.php` agenda apenas `tickets:escalate-overdue` a cada 15 minutos. O projeto depende de scheduler, fila, e-mail e notificações, mas esses processos precisam ser tratados como parte do deploy.

**Impacto:** uma configuração incompleta pode fazer o sistema parecer funcional enquanto escalonamentos e avisos deixam de ocorrer silenciosamente.

**Recomendação:** criar checklist de operação com cron ou worker de scheduler, queue worker persistente, health check, alertas para `failed_jobs`, retenção de logs, backup e teste de e-mail. Adicionar comando de diagnóstico que informe se scheduler, filas, armazenamento e banco estão operacionais.

#### 8. A API ainda não acompanha a maturidade do domínio

**Evidência:** `routes/api.php` mantém essencialmente a rota `api/user`, enquanto o sistema possui chamados, inventário, notificações e conhecimento com regras de negócio relevantes.

**Impacto:** integrações futuras tendem a acessar a aplicação por telas ou soluções específicas, aumentando acoplamento e custo de manutenção.

**Recomendação:** não criar uma API genérica de uma vez. Começar por contratos versionados para consulta e atualização de chamados, consulta de ativos por QR Code e notificações. Usar Resources, FormRequests, policies, rate limit, paginação e documentação OpenAPI. Só liberar recursos necessários ao produto.

#### 9. A exclusão de usuários possui dependências relacionais sensíveis

**Evidência:** diversas tabelas referenciam `users` com `cascade`, `restrict` ou `set null`. Termos digitais usam `restrictOnDelete` para destinatário e emissor. Históricos de ativos também guardam usuários relacionados.

**Impacto:** exclusões físicas podem falhar ou exigir uma ordem de limpeza difícil. Isso é desejável para preservar histórico, mas precisa ser uma regra explícita do produto.

**Recomendação:** adotar desativação como operação padrão. Reservar exclusão física para rotinas administrativas controladas. Documentar quais entidades preservam histórico e criar um teste de integridade para cada papel de usuário.

## Recomendações por perfil

### Cliente

O fluxo do Cliente deve responder rapidamente a três perguntas: “o que está acontecendo?”, “qual é a próxima ação?” e “quando terei retorno?”. O dashboard deve priorizar chamados em andamento, pendências do cliente e botão de novo chamado. O histórico completo pode ficar atrás de filtros.

Na abertura de chamado, usar progressão em etapas curtas: problema, impacto, anexos e confirmação. O formulário atual é funcional, mas uma revisão futura deve reduzir texto simultâneo, indicar exemplos nos campos e mostrar uma revisão final antes do envio.

No detalhe do chamado, destacar status, prazo estimado, última resposta e ação esperada. Mensagens internas nunca devem aparecer por engano. A área de conhecimento deve oferecer busca simples, categorias e um CTA de abertura de chamado quando o artigo não resolver.

### Admin

O Admin precisa ser orientado à fila de trabalho. O dashboard deve começar com “o que exige atenção agora”: chamados críticos, SLA próximo do vencimento, não atribuídos, aguardando cliente e visitas do dia. Métricas históricas devem ficar em uma seção secundária.

A tela de chamados deve permitir filtros persistentes, ações em lote seguras, atualização de status com confirmação contextual e uma visão rápida do cliente. O Kanban deve manter a rolagem horizontal, mas oferecer alternativa de lista para telas pequenas e grandes volumes.

O inventário deve usar busca progressiva para responsáveis, fornecedores e localizações. O cadastro de ativo pode ser dividido em identificação, aquisição, localização, responsabilidade, garantia, contrato e histórico. Isso reduz a sensação de formulário interminável sem remover campos.

Relatórios devem ter filtros salvos, período explícito, indicação de timezone e feedback sobre o escopo exportado. Exportação pesada deve ocorrer em fila, com notificação quando o arquivo estiver pronto.

### Master

O Master deve enxergar risco e saúde do sistema, não repetir o dashboard operacional do Admin. A primeira camada deve mostrar autenticação, falhas, filas, escalonamentos pendentes, usuários privilegiados e alterações sensíveis.

A gestão de usuários deve destacar ações de alto impacto, exigir confirmação clara e diferenciar desativar, excluir logicamente e alterar papel. A auditoria deve permitir filtrar por usuário, ação, recurso e período, além de mostrar o antes e o depois quando houver alteração de dados.

A tela de saúde precisa distinguir “serviço indisponível”, “serviço lento” e “serviço não configurado”. Um indicador verde sem verificar scheduler, fila, e-mail e armazenamento pode gerar falsa segurança.

## Design system recomendado

Criar um catálogo interno de componentes Blade com tokens de espaçamento, cores semânticas, raios, sombras, tipografia e estados de foco. O tema visual atual pode ser preservado. O objetivo é garantir que todas as telas usem os mesmos padrões.

Componentes prioritários:

- `page-header` com título, descrição e ação primária.
- `section-card` para agrupar conteúdo.
- `filter-bar` com filtros principais e painel avançado.
- `responsive-table` com cabeçalho acessível e alternativa mobile.
- `status-badge` baseado nos Enums do domínio.
- `modal-form` com gerenciamento de foco e erros.
- `confirm-action` para exclusões e mudanças de papel.
- `empty-state`, `loading-state` e `error-state`.
- `flash-message` com `aria-live` e fechamento acessível.
- `pagination` com texto traduzido e contexto de página.
- `file-uploader` com limites, progresso, preview e remoção.

Cada componente deve ter um teste de renderização e uma página de demonstração interna ou fixture visual. Isso reduz regressões futuras.

## Plano de execução sugerido

### Fase 1 — estabilização visual e contratos de interface

1. Inventariar todas as páginas por perfil e classificar cada uma como lista, dashboard, formulário, detalhe ou relatório.
2. Criar o contrato de page header, botões, flash messages, modal, tabela, filtros e empty state.
3. Migrar primeiro as telas com maior frequência: chamados Admin, detalhe de chamado, ativos, dashboard Admin, dashboard Cliente e perfil.
4. Corrigir traduções literais e mensagens inconsistentes sem alterar chaves existentes.
5. Criar testes de acessibilidade para foco, labels, teclado, modais e mensagens.

### Fase 2 — desempenho percebido e consultas

1. Instrumentar tempo de resposta, quantidade de consultas e memória nas páginas principais.
2. Paginar todas as listas visuais sem limite ou substituí-las por busca incremental.
3. Trocar exportações e cargas grandes por processamento em chunks ou filas.
4. Revisar `select` que carregam listas inteiras de usuários, fornecedores e localizações.
5. Confirmar índices com `EXPLAIN` em MySQL/MariaDB real.

### Fase 3 — fluxo de trabalho

1. Redesenhar dashboards para priorizar pendências e próxima ação.
2. Adicionar filtros persistentes e visualizações lista/Kanban quando fizer sentido.
3. Implementar ações em lote com seleção, resumo e confirmação.
4. Melhorar feedback de operações demoradas e uploads.
5. Organizar exportações com histórico e status do processamento.

### Fase 4 — operação e integrações

1. Formalizar filas, scheduler, retry, failed jobs, e-mail e backups.
2. Criar health checks operacionais e alertas.
3. Versionar uma API pequena para chamados, ativos e QR Code.
4. Avaliar notificações via WhatsApp ou Telegram somente depois de definir provedor, consentimento, custos e LGPD.
5. Criar documentação de deploy para staging e produção.

## Matriz de testes necessária

| Área | Teste atual | Próximo teste recomendado |
| --- | --- | --- |
| Autenticação e 2FA | Feature | Browser mobile e recuperação de sessão |
| Chamados | Feature e segurança | Fluxo completo Cliente/Admin com estados de erro |
| Inventário | Feature | Massa grande, filtros, importação e concorrência |
| Modais | Regressões pontuais | Componente compartilhado, foco e Escape |
| Relatórios | Feature | Exportação grande, timeout e fila |
| Notificações | Feature | Falha de provedor, retry e duplicidade |
| Scheduler | Parcial | Execução idempotente e alerta de falha |
| Acessibilidade | Alguns testes de markup | Auditoria automatizada e teclado em todas as áreas |
| Mobile | Capturas manuais recentes | Matriz de páginas com estados vazio, erro e carregamento |
| Banco | SQLite de teste | MySQL/MariaDB com `EXPLAIN` e constraints reais |

## Critérios para considerar uma melhoria concluída

- Rotas existentes continuam funcionando.
- Policies e contratos de autorização continuam preservados.
- O locale não é alterado automaticamente.
- Desktop, 393 px e 768 px são testados quando houver impacto visual.
- A página tem estados de carregamento, vazio, erro e sucesso coerentes.
- O número de consultas e o tempo de resposta são medidos para alterações de desempenho.
- Testes direcionados e suíte completa passam.
- `php artisan view:cache`, `php artisan route:cache` e `git diff --check` passam quando aplicáveis.
- `npm run build` passa quando houver impacto no frontend.
- Documentação e changelog são atualizados antes do commit.

## Conclusão

O projeto não precisa de uma reescrita. Precisa de uma etapa de consolidação. A maior melhoria possível agora é transformar os padrões que já existem em componentes e contratos compartilhados, reduzir carregamentos sem limite e orientar cada tela para a decisão principal do usuário.

A ordem recomendada é: design system e densidade visual, consultas e listas grandes, estados de interface, operação de filas e scheduler, depois API e integrações externas. Essa sequência entrega fluidez sem colocar o backend atual em risco.

### Primeira melhoria executada

O dashboard e a listagem de chamados do Admin deixaram de aguardar artificialmente 500 ms e 400 ms antes de exibir conteúdo já renderizado pelo servidor. O skeleton foi preservado como fallback durante a inicialização do Alpine, mas deixou de atrasar a interação. A mudança não alterou rotas, controllers ou contratos de dados e foi coberta por regressão de markup.

Validação da etapa: 160 testes aprovados, 7 ignorados e 735 asserções; `php artisan view:cache` e `git diff --check` aprovados.

A auditoria automatizada por subagentes foi parcialmente interrompida por limite de créditos após quatro de oito frentes. Este documento foi complementado por inspeção direta do código, rotas, migrations, controllers, views, testes e configuração do projeto. Os pontos classificados como confirmados possuem evidência no repositório; validações de produção continuam dependentes de MySQL/MariaDB e de um browser com dados representativos.
