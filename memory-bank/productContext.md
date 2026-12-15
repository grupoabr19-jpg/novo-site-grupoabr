# Product Context

## Por que existe
Presença institucional do Grupo ABR (unidades Cambuí-MG e Pinheiral-RJ): apresentar empresa, produtos em aço (telhas, bobinas, chapas, laminados, perfis, tubos, vergalhão, malha, treliça, viga W/I) e serviços (slitamento e corte), gerar contato/cotações via WhatsApp e concentrar o recrutamento (vagas + candidaturas) e a intranet no próprio domínio — substituindo o armazenamento antigo em planilhas/pastas Google.

## Usuários
- **Visitantes/clientes:** navegam páginas e produtos, pedem orçamento por WhatsApp, baixam documentos, leem o blog.
- **Candidatos:** consultam vagas publicadas e se candidatam a uma vaga ou ao banco de talentos, com upload de currículo (PDF/DOC/DOCX/TXT/JPG/JPEG/PNG/WEBP, até 5 MB) e geração de protocolo.
- **Equipe interna (intranet):** conta somente `@grupoabr.com.br` com confirmação de e-mail + aprovação do administrador; quem tem permissão de gestão cria/edita/publica/encerra vagas. Dados e currículos de candidatos são visíveis **somente ao administrador**.

## Páginas atuais (`src/pages/`)
- `index.astro` (banners da home), `empresa.astro`, `contato.astro`, `obras-e-aplicacoes.astro`, `tour-abr.astro`
- `produtos/index.astro` + `produtos/[slug].astro` (detalhe via `ProductDetail.astro`; `telhas` usa `TelhasDrawer.astro`)
- `blog/index.astro` + `blog/[slug].astro` (conteúdo de `src/data/articles.json`)
- `downloads.astro`, `trabalhe-conosco.astro` (carrega vagas da API PHP), `intranet.astro` (login/gestão, `noindex`)
- `seja-um-parceiraco.astro`, `politica-de-privacidade.astro`, `politica-de-cookies.astro`, `404.astro`

## Fluxos principais
1. **Cotação/WhatsApp:** links gerados por `whatsappLink()` / `departmentWhatsappLink()` em `src/config.ts`, com texto contendo interesse, página de origem, posição do botão e código de rastreio (ex.: `SITE-HEADER-COTAR`, `SITE-FLOAT-VENDAS`). Widget flutuante em `Base.astro` oferece setores: Vendas, Financeiro, RH, Expedição, Logística e Compras.
2. **Candidatura:** visitante envia currículo → valida extensão/MIME e limite de tentativas → gera protocolo → arquivo salvo com nome aleatório em pasta privada (sem URL pública).
3. **Intranet:** cadastro → link de confirmação por e-mail → e-mail `admin_email` vira administrador; demais `@grupoabr.com.br` aguardam aprovação; admin concede/retira permissão de gestão de vagas. Encerrar vaga a retira do site sem apagar o histórico.

## Pontos de atualização de conteúdo (convenções do README)
- Contato e redes sociais: `src/config.ts`
- Produtos e artigos: `src/data/content.ts` (+ `src/data/articles.json`, `src/data/blog-images.json`)
- Banners da home: `src/pages/index.astro` · Downloads: `src/pages/downloads.astro`
- Redirecionamentos, 404/410, cache e HTTPS: `public/.htaccess`
