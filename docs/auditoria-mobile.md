# Auditoria mobile

**Atualizado em:** 9 de dezembro de 2026
**Viewport principal:** 393 × 852 px
**Branch:** `main`

## Resultado executivo

A auditoria visual confirmou que as páginas públicas e as telas de autenticação carregam os assets do Vite corretamente em viewport mobile. Não foi identificado overflow horizontal nas páginas públicas analisadas. O Kanban administrativo possui rolagem horizontal intencional para preservar a largura útil das colunas, enquanto as tabelas administrativas analisadas usam contêineres `overflow-x-auto`.

A área autenticada foi revisada estaticamente nos layouts compartilhados, sidebar, Kanban e detalhes de chamados. Foi aplicada uma melhoria pontual de acessibilidade: os botões de abrir/fechar a sidebar agora têm foco visível consistente e seus SVGs decorativos estão ocultos para leitores de tela.

Nas capturas autenticadas, o topbar fixo cortava o cabeçalho do Kanban em 393 px quando o título e os controles ocupavam duas linhas. O cabeçalho foi tornado expansível em telas estreitas. A mesma revisão encontrou sobreposição no cabeçalho da Wiki e corte dos controles do Inventário; os dois cabeçalhos agora permitem quebra de linha responsiva.

Na rodada seguinte, foram capturados detalhes de chamados preenchidos e formulários de Cliente/Admin em 393 × 852 px e 768 × 1024 px, usando dados temporários locais. O detalhe administrativo exibiu a chave literal `tickets.ui.ticket_singular` e truncava o título em tela estreita; a view passou a usar a tradução existente `messages.navigation.ticket_singular` e `break-words`. A recaptura confirmou o texto “Chamado #1” sem overflow horizontal.

A área Master também foi capturada com uma sessão temporária e 2FA confirmado, em 393 × 852 px e 768 × 1024 px. Todas as seis telas ficaram sem overflow global. A gestão de usuários mantém a tabela em rolagem horizontal interna controlada, e o modal de “Novo Usuário” cabe inteiro nos dois viewports. A tela de Logs do Sistema tinha o botão “Limpar Arquivo” comprimido e sobreposto ao sino em 393 px; o cabeçalho passou a empilhar título e ação em telas estreitas, e a recaptura confirmou a correção.

Na rodada de 8 de dezembro, os formulários de abertura de chamado do Cliente, criação de ativo, agendamento de visita e criação de artigo Wiki foram capturados autenticados em 393 × 852 px e 768 × 1024 px. Também foram inspecionadas as partes inferiores em 393 px, incluindo anexos, campos de observações e ações finais. Os quatro fluxos mantiveram os campos dentro da viewport, quebraram títulos e botões sem sobreposição e não apresentaram overflow horizontal global. Nenhuma alteração de frontend foi necessária nesta rodada.

Na rodada de 9 de dezembro, as tabelas operacionais preenchidas foram capturadas em 393 × 852 px e 768 × 1024 px. Foram revisadas as listas de chamados do Cliente e Admin, ativos, fornecedores, filiais, setores e relatórios. O `scrollWidth` global permaneceu igual à largura da viewport em todas as telas. As tabelas administrativas mantiveram rolagem horizontal interna intencional, sem estourar o layout; os cards do Cliente, fornecedores e localizações permaneceram adequados em telas estreitas.

Os filtros do relatório empilharam corretamente em 393 px. O botão “Filtrar Resultados” quebra em duas linhas, mas continua acessível. Os modais de fornecedor, filial e setor couberam integralmente na viewport. Foi corrigido o texto incorreto “Salvar Ativo” nesses três modais para “Salvar”, preservando “Salvar Ativo” no cadastro de ativos.

## Páginas renderizadas em 393 px

- Home
- Serviços
- FAQ
- Portfólio
- Sobre
- Contato
- Termos de Uso
- Política de Privacidade
- SLA e Prazos
- Login do portal
- Recuperação de senha
- Login administrativo

As capturas temporárias foram geradas com Chromium do sistema e CSS compilado pelo Vite.

## Pontos verificados

- Menu público mobile, landmark de navegação e foco do botão.
- Sidebar autenticada com transformação mobile, overlay, navegação vertical e conta fixada no rodapé.
- Topbar autenticada e retorno de foco ao botão que abriu a sidebar.
- Loader global e área de conteúdo com rolagem vertical.
- Composer de respostas em chamados, com campos flexíveis, anexos e botão compacto; no Admin, a barra de respostas prontas e busca Wiki permaneceu dentro da viewport capturada.
- Kanban com colunas de largura fixa e rolagem horizontal explícita, sem tentar comprimir cards ilegíveis.
- Tabelas administrativas com rolagem horizontal nos módulos operacionais.
- Modal de logout com largura máxima, padding responsivo e ações compatíveis com telas estreitas.
- Cabeçalhos complexos do Kanban, Wiki, Inventário e Logs Master com quebra de linha validada após as correções.
- Modal de criação de usuário Master com campos, seletor de nível, cancelamento e ação de criação visíveis em mobile.

## Pendências de validação visual

A renderização visual de dashboards, listas, formulários, detalhes preenchidos e área Master foi feita com sessões temporárias em 393 × 852 px e 768 × 1024 px. Os estados de validação e anexos dos formulários foram conferidos em 393 × 852 px.

Na rodada de estados, campos obrigatórios vazios exibiram mensagens legíveis sem estourar a viewport. O uploader manteve previews de imagem e arquivo, truncou nomes longos dentro dos cartões, permitiu remoção e exibiu formato inválido em alerta responsivo. Nenhuma alteração de frontend foi necessária.

Próxima etapa recomendada: ampliar a cobertura autenticada para os módulos restantes e revisar estados de validação específicos que ainda não tenham captura representativa.

## Critério para novas correções

Cada correção mobile deve preservar rotas, traduções, contratos e comportamento de desktop; incluir teste direcionado quando houver markup ou comportamento alterado; e ser validada com `php artisan view:cache`, suíte PHPUnit, build Vite quando aplicável e `git diff --check`.
