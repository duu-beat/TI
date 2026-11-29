# Auditoria mobile

**Atualizado em:** 29 de novembro de 2026
**Viewport principal:** 393 × 852 px
**Branch:** `main`

## Resultado executivo

A auditoria visual confirmou que as páginas públicas e as telas de autenticação carregam os assets do Vite corretamente em viewport mobile. Não foi identificado overflow horizontal nas páginas públicas analisadas. O Kanban administrativo possui rolagem horizontal intencional para preservar a largura útil das colunas, enquanto as tabelas administrativas analisadas usam contêineres `overflow-x-auto`.

A área autenticada foi revisada estaticamente nos layouts compartilhados, sidebar, Kanban e detalhes de chamados. Foi aplicada uma melhoria pontual de acessibilidade: os botões de abrir/fechar a sidebar agora têm foco visível consistente e seus SVGs decorativos estão ocultos para leitores de tela.

Nas capturas autenticadas, o topbar fixo cortava o cabeçalho do Kanban em 393 px quando o título e os controles ocupavam duas linhas. O cabeçalho foi tornado expansível em telas estreitas. A mesma revisão encontrou sobreposição no cabeçalho da Wiki e corte dos controles do Inventário; os dois cabeçalhos agora permitem quebra de linha responsiva.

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
- Composer de respostas em chamados, com campos flexíveis, anexos e botão compacto.
- Kanban com colunas de largura fixa e rolagem horizontal explícita, sem tentar comprimir cards ilegíveis.
- Tabelas administrativas com rolagem horizontal nos módulos operacionais.
- Modal de logout com largura máxima, padding responsivo e ações compatíveis com telas estreitas.
- Cabeçalhos complexos do Kanban, Wiki e Inventário com quebra de linha validada após a correção.

## Pendências de validação visual

A renderização visual de dashboards, listas e módulos administrativos foi feita com sessões temporárias de Cliente e Admin, em 393 × 852 px e 768 × 1024 px. O Master não foi incluído nas capturas porque o fluxo exige desafio de dois fatores. Os chamados e inventário foram capturados sem registros, portanto ainda falta validar cartões, tabelas preenchidas, anexos e detalhes com dados reais de teste.

Próxima etapa recomendada: capturar, em ambiente autenticado e com dados de teste, os dashboards dos três perfis, lista/Kanban de chamados, detalhe de chamado, inventário, fornecedores, visitas, Wiki e relatórios em 393 px e 768 px.

## Critério para novas correções

Cada correção mobile deve preservar rotas, traduções, contratos e comportamento de desktop; incluir teste direcionado quando houver markup ou comportamento alterado; e ser validada com `php artisan view:cache`, suíte PHPUnit, build Vite quando aplicável e `git diff --check`.
