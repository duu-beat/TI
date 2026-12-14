# Estado atual do projeto

**Atualizado em:** 14 de dezembro de 2026
**Branch:** `main`  
**Último avanço validado:** revisão visual, responsiva e acessível da página de importação CSV

## Resumo

O sistema está em fase de **estabilização técnica**, com os principais fluxos funcionais implementados. O locale atual não foi alterado nesta etapa para preservar o ambiente de desenvolvimento existente.

## Validações do último avanço

- 166 testes aprovados.
- 814 asserções executadas.
- 7 testes ignorados por funcionalidades opcionais desabilitadas no ambiente de teste.
- Nenhuma falha, warning ou depreciação.
- Views Blade compiladas com sucesso.
- Rotas compiladas com sucesso.
- Build Vite concluído após as modernizações visuais das páginas públicas, das páginas jurídicas, da auditoria de acessibilidade do layout compartilhado e da rodada de tabelas operacionais.
- PHP 8.3, Composer, extensões Laravel e GD instalados no ambiente de validação.
- `composer install`, migrations SQLite de teste e `npm install` concluídos.
- O teste da Home foi ajustado para a URL `livewire/livewire.min.js` emitida pela versão atual do Livewire.
- A validação de duplicidade das regras foi corrigida para abranger a categoria genérica vazia.
- `config/filesystems.php` passou a usar uma URL padrão segura quando `APP_URL` não está definida.
- O ambiente local de testes utiliza `.env` ignorado pelo Git, sem alterar o locale.
- A view pública de contato foi reorganizada com layout responsivo, cards de contato acionáveis, formulário acessível, estados de sucesso/erro e ícones SVG.
- Foram adicionados testes de renderização, validação, envio público e bloqueio do formulário para administradores.
- A Home pública foi modernizada sem alterar rotas, traduções, CTAs ou redirecionamentos: hero responsivo com prévia operacional, cartões de contexto, serviços, fluxo de atendimento, governança e CTA final.
- A nova Home mantém os atributos de acessibilidade, os IDs estruturais usados pelos testes e a navegação pública existente.
- A página pública de Serviços foi modernizada com hero orientado a valor, catálogo com seis serviços e ícones SVG, planos avulso/mensal responsivos e CTA final; a lógica de planos por perfil foi preservada.
- Foi criado `PublicServicesPageTest` para validar visitante, Admin e cliente, incluindo a ocultação dos planos para Admin e os CTAs do portal.
- A FAQ pública foi modernizada com acordeão acessível, foco visível, navegação por setas/Home/End, estado vazio com SVG e CTA contextual para visitante ou cliente; o bloqueio do CTA para Admin foi preservado.
- Foi criado `PublicFaqPageTest` para validar conteúdo, atributos do acordeão e CTAs por perfil.
- O Portfólio público foi modernizado com indicadores de impacto, seis cases preservados, ícones SVG, resultados destacados e CTA contextual para visitante ou cliente; o bloqueio para Admin foi mantido.
- Foi criado `PublicPortfolioPageTest` para validar os cases, resultados e CTAs por perfil.
- A página Sobre foi modernizada com hero institucional, manifesto, trajetória em linha do tempo, metodologia em três etapas, pilares visuais e CTA contextual; o conteúdo institucional, a imagem externa e os links existentes foram preservados.
- Foi criado `PublicAboutPageTest` para validar as seções, metodologia e CTAs por perfil.
- A Política de Privacidade foi reorganizada com seções visuais de coleta, cookies, direitos LGPD, segurança e exercício de direitos; o placeholder `dpo@seudominio.com` foi removido e o contato passou a usar a rota oficial de contato.
- A data da política deixou de usar `date()` diário e passou a ser uma data de atualização fixa na própria view.
- Os Termos de Uso foram reorganizados em cards responsivos, com navegação jurídica consistente, data fixa, impressão preservada e as cinco cláusulas existentes mantidas sem ampliação do conteúdo jurídico.
- Foi criado `PublicPrivacyPageTest` para impedir regressão do placeholder e validar os principais blocos da política.
- Foi criado `PublicTermsPageTest` para validar as cinco cláusulas, a rota de contato, a navegação acessível e a data de atualização dos Termos.
- O SLA foi reorganizado com cards responsivos de prioridade, prazos preservados, detalhes de horário comercial e plantão, sem emojis e com suporte para impressão.
- Foi criado `PublicSlaPageTest` para validar prioridades, prazos, detalhes operacionais, rota de contato e ausência de emojis legados.
- O layout público passou a usar foco visível no botão do menu mobile, landmark `<nav>` para o menu responsivo e `aria-hidden` no ícone decorativo; o teste `LayoutAccessibilityTest` foi ampliado.
- A auditoria mobile renderizou as nove páginas públicas e as principais telas de autenticação em 393 × 852 px, confirmando carregamento do CSS compilado e ausência de overflow horizontal aparente nas páginas públicas.
- A revisão estática das áreas autenticadas confirmou rolagem horizontal intencional no Kanban e contêineres de rolagem nas tabelas operacionais; o relatório completo está em [auditoria-mobile.md](auditoria-mobile.md).
- Os botões mobile de abrir e fechar a sidebar autenticada receberam foco visível consistente e SVGs decorativos com `aria-hidden`; o teste de acessibilidade foi ampliado para cobrir essa regressão.
- O topbar autenticado passou a crescer em telas estreitas, evitando corte no Kanban; os cabeçalhos da Wiki e do Inventário passaram a quebrar controles em múltiplas linhas quando necessário.
- O detalhe administrativo de chamado passou a usar a chave de tradução correta para “Chamado” e o título deixou de ser truncado em telas estreitas; a correção foi validada com captura em 393 × 852 px e 768 × 1024 px.
- O teste `LayoutAccessibilityTest` ganhou regressão para impedir o retorno da chave literal e confirmar a classe responsiva do título do chamado Admin.
- A área Master foi auditada visualmente com 2FA confirmado em 393 × 852 px e 768 × 1024 px; dashboard, usuários, auditoria, saúde, logs e configurações não apresentaram overflow horizontal global.
- O cabeçalho de Logs do Sistema foi ajustado para empilhar título e ação em telas estreitas; o teste direcionado e a recaptura mobile confirmaram que “Limpar Arquivo” não invade mais o sino.
- A gestão de usuários Master foi capturada com tabela preenchida e modal de criação em 393 × 852 px e 768 × 1024 px; a tabela mantém rolagem interna e o modal permanece totalmente visível.
- O teste `LayoutAccessibilityTest` passou a verificar a estrutura responsiva da tabela e os campos obrigatórios do modal de criação de usuários.
- Os formulários de abertura de chamado, criação de ativo, agendamento de visita e criação de artigo Wiki foram capturados e revisados em 393 × 852 px e 768 × 1024 px, incluindo a parte inferior dos fluxos; não foi identificado overflow ou sobreposição que exigisse nova alteração.
- Os estados de validação dos formulários de chamado e ativo foram capturados em 393 × 852 px; mensagens de campos obrigatórios permaneceram legíveis e dentro da viewport.
- O uploader de chamados foi testado visualmente com imagem, arquivo de texto, nome longo e extensão inválida; previews, truncamento, remoção e alerta de formato permaneceram responsivos sem exigir alteração.
- O dashboard e a listagem de chamados do Admin deixaram de aguardar 500 ms e 400 ms artificialmente antes de mostrar conteúdo já renderizado pelo servidor; o skeleton continua disponível como fallback durante a inicialização do Alpine.
- O teste `LayoutAccessibilityTest` ganhou regressão para impedir o retorno do atraso artificial nas duas telas.
- A listagem de chamados do Admin passou a expor filtros avançados já suportados pelo backend: prioridade, categoria, responsável, tag, período de criação, chamados abertos e SLA vencido; todos permanecem na URL via formulário GET.
- O painel avançado usa estado Alpine acessível, labels associados, foco consistente, botão de limpeza cobrindo todos os filtros e layout responsivo; o estado vazio da tabela passou a usar `colspan="7"`.
- O filtro `assigned_to=unassigned` foi corrigido para consultar `assigned_to IS NULL`, mantendo os chamados atribuídos separados; a regressão está coberta em `InternalSecurityTest`.
- As tabelas preenchidas de chamados, ativos e relatórios foram capturadas em 393 × 852 px e 768 × 1024 px; o overflow global permaneceu igual à viewport e a rolagem horizontal ficou restrita aos contêineres de tabela.
- Os cards de chamados do Cliente, fornecedores e localizações permaneceram responsivos, e os filtros do relatório empilharam em 393 px sem perder acessibilidade.
- Os modais de fornecedor, filial e setor passaram a usar a tradução genérica “Salvar”; “Salvar Ativo” continua reservado ao cadastro de ativos. Testes de localização e regressão foram adicionados.
- O histórico de escalações da tela de detalhes do chamado Admin foi reposicionado para dentro do painel operacional e recebeu landmark acessível; antes, o bloco estava após o fechamento de `<x-app-layout>` e podia ficar fora do documento renderizado.
- O compositor de respostas do detalhe Admin passou a ter limite de altura e rolagem interna no mobile, abas pública/interna com semântica de tab, região nomeada, mensagens de erro anunciadas e campos de mensagem/anexo com rótulos acessíveis.
- O painel lateral de operação recebeu hierarquia semântica, título associado, menu de mesclagem com `aria-expanded`, fechamento por Escape e limite de largura no mobile; o modal de tags passou a declarar `role="dialog"`, `aria-modal` e título associado.
- A timeline de mensagens do detalhe Admin deixou de usar `x-html` para conteúdo enviado pelos usuários; as mensagens agora são renderizadas com `x-text`, preservando quebras de linha e evitando interpretação de HTML/scripts. Itens e anexos receberam rótulos acessíveis e quebra de palavras no mobile.
- A timeline do portal do Cliente recebeu a mesma proteção: mensagens públicas usam `x-text`, preservam quebras de linha, aceitam textos longos no mobile e anexos possuem rótulos acessíveis. O fluxo de resposta e o Echo foram preservados.
- O Dashboard Admin passou a identificar semanticamente o alerta de chamados de alta prioridade com `role="alert"` e título associado, além de oferecer foco visível nos links de alta prioridade, chamados sem responsável, chamados recentes e listagem completa.
- Os gráficos de volume semanal e distribuição por categoria passaram a expor rótulos semânticos via `role="img"` e `aria-label`, sem alterar a inicialização do Chart.js ou os dados fornecidos pelo serviço.
- O teste de segurança interna ganhou regressões para o alerta e os dois gráficos acessíveis; a validação direcionada passou em 22 testes e 104 asserções.
- O Kanban Admin deixou de aguardar 500 ms artificialmente antes de exibir os chamados já renderizados no servidor; o markup do skeleton permanece disponível, mas não bloqueia a primeira pintura.
- O quadro Kanban recebeu landmark de região, nomes acessíveis para o quadro e colunas, contagem semântica por coluna, foco visível nos controles e overlay de ações disponível também por teclado.
- O teste `LayoutAccessibilityTest` ganhou regressão específica para impedir o atraso artificial e preservar os controles acessíveis do Kanban; a validação direcionada passou em 23 testes e 112 asserções.
- A listagem administrativa passou a ter rótulos explícitos para busca e status, caption semântico, cabeçalhos de tabela com `scope="col"` e foco visível nos filtros, limpeza, relatório e ações por chamado.
- O relatório aberto em nova aba recebeu `rel="noopener noreferrer"`; os parâmetros GET, filtros avançados, paginação e consultas do backend permaneceram inalterados.
- Os testes direcionados das áreas de layout e segurança passaram em 23 testes e 118 asserções; a suíte completa foi executada sem falhas.
- A listagem administrativa de ativos deixou de aguardar 300 ms artificialmente antes de exibir os dados já renderizados pelo servidor; o skeleton permanece disponível sem bloquear a primeira pintura.
- Os filtros de busca e tipo receberam rótulos explícitos, a tabela ganhou `caption` e cabeçalhos com `scope="col"`, e os atalhos de dashboard, exportação, importação, cadastro, limpeza e ações por ativo receberam foco visível e rótulos acessíveis.
- A imagem do responsável passou a ter texto alternativo; rotas, filtros GET, paginação e operações de exclusão foram preservados.
- Os formulários de criação e edição de ativos passaram a associar labels e IDs aos campos, preservar valores com `old()` na criação e oferecer foco visível nos botões de navegação, cancelamento, salvamento e limpeza da assinatura.
- A tela de edição deixou de aguardar 300 ms artificialmente, e suas abas de detalhes/histórico receberam semântica de tabs, painéis associados e rótulos acessíveis para a assinatura digital.
- As regras de validação, nomes de campos, endpoints, seleção de filial/setor/fornecedor e valor de `warranty_expiration` foram preservados; a validação direcionada passou em 43 testes e 245 asserções.
- Os modais de filiais e setores passaram a declarar `role="dialog"`, `aria-modal` e títulos associados, com labels reais, foco inicial, fechamento por Escape e foco visível nos controles.
- O modal compartilhado de fornecedores recebeu a mesma semântica acessível, labels associados, foco inicial, fechamento por Escape e adaptação dos controles para telas estreitas.
- As regressões de localizações e fornecedores confirmam a presença dos contratos Alpine, sem alteração de rotas, policies, controllers ou regras de negócio.
- A página de importação CSV foi reorganizada com cabeçalho responsivo, instruções separadas do envio, área de upload mais clara, mensagens de validação anunciadas e ações adaptadas para telas estreitas.
- O contrato multipart, o campo `file`, o endpoint de importação, os formatos aceitos e o processamento atômico do CSV foram preservados.

O build exibiu apenas um aviso não bloqueante sobre a versão desatualizada do `caniuse-lite`.

## Segurança estabilizada

- Providers de login social limitados a `google` e `github`.
- Providers não autorizados retornam `404`.
- Teste de regressão para impedir chaves `messages.public.*` e `messages.seo.*` na Home.
- Anexos novos usam armazenamento privado (`local`) e download autorizado pelo chamado.
- Removido o trait legado que gravava anexos no disco público.
- Removido o fallback JavaScript para `/storage/` nas telas de chamados.
- Nome enviado no header de download é sanitizado contra quebra de cabeçalho.
- Teste de isolamento entre proprietários e teste de sanitização de nome de anexo.
- Migration aplicada para alterar o padrão histórico de `ticket_attachments.disk` para `local`.
- Valores nulos de `disk` são normalizados para `local`; arquivos antigos não são movidos automaticamente.
- Policies explícitas adicionadas para Tags, respostas prontas e modelos de checklist.
- Clientes recebem `403` nesses módulos e Admin mantém o acesso operacional.
- Policy explícita adicionada para visitas técnicas, incluindo autorização do chamado no agendamento e da visita na atualização de status.
- Policy nomeada `viewReports` adicionada para proteger a tela e as exportações PDF/CSV dos relatórios.
- Histórico de ativos permanece acessível somente dentro da ficha autorizada pela `AssetPolicy`; não há endpoint independente exposto.
- Matriz de regressão confirma que Cliente e Master não acessam módulos operacionais em `/admin`; o Admin mantém o acesso operacional.
- Endpoints de alteração de status, resposta, escalação, atribuição, fusão e checklist passaram a exigir autorização explícita do chamado.
- Fusão entre chamados de clientes diferentes foi bloqueada para impedir exposição de mensagens e anexos entre contas.
- O fluxo de criação de chamados utiliza apenas `app/Http/Requests/StoreTicketRequest.php`.
- Removido o FormRequest duplicado e não utilizado em `app/Http/Requests/Client/StoreTicketRequest.php`.
- Policies e middlewares existentes continuam preservados.
- O locale não foi modificado nesta etapa.
- `php artisan test --filter=HomeControllerTest`: 6 testes aprovados e 32 asserções.
- `php artisan test --filter=PublicServicesPageTest`: 3 testes aprovados e 21 asserções.
- `php artisan test --filter=PublicFaqPageTest`: 3 testes aprovados e 20 asserções.
- `php artisan test --filter=PublicPortfolioPageTest`: 3 testes aprovados e 23 asserções.
- `php artisan test --filter=PublicAboutPageTest`: 3 testes aprovados e 26 asserções.
- `php artisan test --filter=PublicPrivacyPageTest`: 1 teste aprovado e 13 asserções.
- `php artisan test --filter=PublicTermsPageTest`: 1 teste aprovado e 13 asserções.
- `php artisan test --filter=PublicSlaPageTest`: 1 teste aprovado e 19 asserções.
- `php artisan test`: 166 testes aprovados, 7 ignorados e 814 asserções.
- `php artisan view:cache` concluído após a correção dos modais.
- `npm run build` concluído; o único aviso foi a versão desatualizada do `caniuse-lite`.
- `git diff --check` aprovado.
- A suíte completa foi executada novamente após a revisão do Dashboard Admin; não houve falhas.
- O Kanban carrega somente a mensagem mais recente e seus anexos por chamado, evitando carregar todo o histórico em memória.
- Relatórios administrativos não carregam mais a relação de tags, que não é utilizada nas telas nem nas exportações.
- Exportação CSV utiliza `lazy(500)` e grava os registros em fluxo, reduzindo o uso de memória em bases maiores.
- Busca global normaliza espaços, limita a entrada a 80 caracteres e seleciona somente as colunas necessárias.
- Busca global mantém limites de 5 chamados e 3 usuários, com ordenação determinística e teste de autorização para o endpoint.
- Menu público desktop e mobile reorganizado para: Serviços, FAQ, Portfólio, Sobre e Contato.
- Ativos agora podem ser vinculados opcionalmente a uma filial e a um setor.
- Setores só podem ser vinculados à filial correspondente; filiais e setores excluídos logicamente não são aceitos nos formulários.
- Ativos existentes permanecem compatíveis sem localização definida.
- CRUD administrativo de filiais e setores protegido por policy e middleware de administrador.
- Exclusão de filiais e setores utiliza SoftDeletes, preservando vínculos e histórico dos ativos.
- Nomes de setores são únicos dentro de cada filial, com regressão automatizada.
- Transferências de ativos atualizam responsável, filial e setor dentro de transação com `lockForUpdate()`.
- Cada transferência registra motivo, executor e valores antigos/novos no histórico do ativo.
- Setor de outra filial é rejeitado antes da alteração, evitando estado inconsistente.
- Importação CSV limitada a 1.000 registros por arquivo e protegida por autorização administrativa.
- Todas as linhas são validadas antes da gravação; qualquer erro cancela o lote inteiro.
- Importação resolve responsável por e-mail e localização por código de filial e nome do setor.
- Dashboard analítico do inventário protegido por policy e cacheado por cinco minutos.
- Métricas analíticas agregam total, status, responsáveis, localização, filial, setor, categoria e ativos com mais chamados abertos.
- Consultas de distribuição usam `whereHas` e `withCount`, mantendo compatibilidade entre SQLite e MySQL/MariaDB.
- Gestão de fornecedores possui CRUD administrativo protegido por policy e exclusão lógica.
- Ativos podem ser vinculados a fornecedores ativos; fornecedores inativos ou excluídos logicamente são rejeitados pela validação.
- O vínculo com fornecedor é opcional e utiliza `nullOnDelete`, preservando os ativos caso o fornecedor seja removido.
- Garantias possuem tabela própria, permitindo múltiplas garantias por ativo sem perder o histórico anterior.
- Cada garantia registra tipo, fornecedor, contrato, nota fiscal, vigência e observações.
- Status de garantia é calculado automaticamente como vigente, vencendo em até 90 dias ou expirada.
- Operações de garantia verificam o vínculo entre o registro e o ativo, bloqueando acesso IDOR entre equipamentos.
- Contratos possuem tabela própria com número, tipo, fornecedor, vigência, valor, renovação automática, nota fiscal e observações.
- Status de contratos é calculado automaticamente como vigente, vencendo em até 90 dias ou expirado.
- Operações de contratos validam o ativo pai, impedindo acesso a contratos de outros equipamentos.
- Relatório financeiro do inventário consolida ativos, garantias, contratos e valores por fornecedor.
- O relatório permite filtrar um fornecedor sem misturar as opções do filtro com os dados da tabela.
- Situações de contratos vigentes, vencendo em até 90 dias e expirados são agregadas com consultas compatíveis com SQLite e MySQL/MariaDB.
- O relatório utiliza a mesma autorização administrativa dos relatórios de chamados; clientes recebem `403`.
- Os botões de novo cadastro no cabeçalho de Filiais e Setores e de Fornecedores comunicam-se com os modais por eventos Alpine, corrigindo o escopo entre o cabeçalho e o conteúdo da página.

## Módulos disponíveis

- Portal público institucional.
- Autenticação de clientes, Admin e Master.
- 2FA para perfis privilegiados.
- Chamados, mensagens, anexos e NPS.
- SLA e escalonamento automático.
- Tags e respostas prontas.
- Checklists de atendimento.
- Visitas técnicas.
- Inventário de ativos.
- Filiais e setores para organização do inventário.
- Transferência rastreável de ativos entre responsáveis, filiais e setores.
- Importação de inventário por CSV com validação de linhas e histórico de criação.
- Dashboard analítico por filial, setor, categoria, status e ativos problemáticos.
- Gestão de fornecedores com dados comerciais, status, contagem de ativos vinculados e vínculo nos formulários de ativos.
- Gestão de garantias por ativo, com controle de vigência, fornecedor, contrato e nota fiscal.
- Gestão de contratos por ativo, com valor, renovação automática, fornecedor e nota fiscal.
- Relatório consolidado de garantias, contratos e custos por fornecedor.
- QR Code de ativos.
- Termos digitais com assinatura.
- Base de Conhecimento/Wiki.
- Relatórios em PDF e Excel/CSV.
- Notificações.
- Auditoria e health check Master.

## Pontos ainda pendentes

### Prioridade alta

- Validar migrations, índices e constraints em MySQL/MariaDB real.
- Configurar e testar filas, scheduler, e-mail e backup no ambiente de implantação.

A análise estática de MySQL/MariaDB foi concluída e está registrada em [analise-mysql-mariadb.md](analise-mysql-mariadb.md). A validação real permanece pendente porque o sandbox atual não possui servidor MySQL/MariaDB disponível. O padrão dos novos anexos já foi corrigido para `local`; a migração física de arquivos históricos, caso necessária, depende da inspeção do ambiente.

A duplicidade dos FormRequests de criação de chamados foi resolvida. O fluxo utiliza apenas `app/Http/Requests/StoreTicketRequest.php`; o arquivo específico não utilizado em `app/Http/Requests/Client/StoreTicketRequest.php` foi removido para evitar regras conflitantes.

### Prioridade média

- Ampliar testes de autorização para todos os recursos.
- Avaliar busca full-text para bases muito maiores, caso o volume real justifique.
- Atualizar documentação de deploy conforme o ambiente definitivo.

### Auditoria de performance realizada

- A listagem administrativa utiliza paginação de 15 registros e relacionamentos principais eager-loaded.
- O Kanban permanece limitado aos 100 chamados mais recentes em aberto, agora com relacionamento `latestMessage` e anexos pré-carregados.
- O relatório administrativo permanece paginado em 50 registros.
- A exportação CSV é processada em blocos de 500 registros durante o streaming da resposta; a exportação PDF continua limitada pela capacidade de renderização do formato.
- A busca global evita payloads desnecessários e entradas excessivamente longas; buscas com menos de dois caracteres retornam vazio.

### Próximas funcionalidades

- Escalonamento configurável por prioridade e categoria: primeira etapa implementada. O administrador acessa `admin/regras-escalonamento`, cadastra prazo em minutos, destino e status da regra; a categoria específica tem precedência sobre a regra genérica da mesma prioridade.
- A execução automática continua em `tickets:escalate-overdue`, a cada 15 minutos. Chamados sem regra ativa usam o vencimento do SLA como fallback; chamados resolvidos/fechados e já escalonados são ignorados.
- As notificações de escalação respeitam o destino da regra (`admin` ou `master`) e incluem o técnico responsável quando houver atribuição, removendo destinatários duplicados.
- Cada escalação automática ou manual agora gera um evento próprio com data, origem, destino, regra aplicada, prazo configurado e snapshot dos destinatários; o painel aparece na tela administrativa do chamado.
- Integração oficial com WhatsApp ou Telegram, após definição do provedor e requisitos de LGPD.
- Recursos opcionais de IA, controlados por configuração e limite de custo.

## Fluxo obrigatório para cada avanço

1. Alterar uma área isolada.
2. Atualizar esta documentação e os documentos específicos afetados.
3. Executar lint e testes direcionados.
4. Executar a suíte completa.
5. Executar `npm run build` quando houver impacto no frontend.
6. Revisar `git diff --check`.
7. Criar commit em português.
8. Publicar somente após revisão explícita.

## Comandos de validação

```bash
php artisan optimize:clear
php artisan test
php artisan view:cache
php artisan route:cache
npm run build
git diff --check
```

## Observação sobre locale

O locale não deve ser alterado automaticamente. Qualquer mudança em `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `APP_FAKER_LOCALE` ou `config/app.php` deve ser tratada como uma alteração separada, com validação no ambiente local do usuário antes de publicação.
