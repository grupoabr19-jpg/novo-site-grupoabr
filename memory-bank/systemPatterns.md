# System Patterns

## Build e roteamento
- `astro.config.mjs`: `site: 'https://grupoabr.com.br'`, `output: 'static'`, `build.format: 'directory'` (URLs com barra final, ex.: `/produtos/telhas/`).
- Rotas dinâmicas por arquivo: `src/pages/produtos/[slug].astro` e `src/pages/blog/[slug].astro` a partir dos dados em `src/data/content.ts`.
- `public/` é copiado para a raiz de `dist/` (inclui `api.php` e `.htaccess`); publicar = enviar o **conteúdo interno** de `dist/` para `public_html`.

## Layout global (`src/layouts/Base.astro`)
- Único layout base: recebe `title`, `description`, `canonical` (default `Astro.url.pathname`), `image` (default `/og-default.svg`) e `noindex` (usado em `/intranet/`).
- Monta título `Página | Grupo ABR`, meta description, canonical, Open Graph, `theme-color #142758`, favicon e JSON-LD `Organization` (endereço de Cambuí).
- Importa os dois CSS globais: `src/styles/global.css` e `src/styles/ssab-inspired.css` (referência visual SSAB).
- Header com topbar (telefone 0800 expansível, WhatsApp, redes sociais de `src/config.ts`), navegação com menus `<details>` (hover em dispositivos finos, clique em touch), footer e widget flutuante de WhatsApp por setor.
- Classe da página derivada do caminho (`page-*`) usada para estilos específicos.
- Ícones centralizados no componente `src/components/Icon.astro` (prop `brand` para logos de redes/WhatsApp).

## Configuração central de contato (`src/config.ts`)
- Objeto `site` (`as const`) com nome, domínio, telefone, WhatsApp, e-mail, endereço, CEP, redes sociais e tours.
- Helpers `whatsappLink({interest, page, position, code})` e `departmentWhatsappLink({number, department, page, code})` geram `wa.me` com mensagem padronizada e código de origem — **sempre** usar esses helpers em vez de montar links manualmente.

## Dados de conteúdo (`src/data/content.ts`)
- Tipos `Product` e `BlogArticle` exportados; `products: Product[]` é a fonte dos produtos (slug, família, aplicações, benefícios, opções, quote, related, image, sections, alert, note).
- `originalProductContent: Record<slug, Partial<Product>>` sobrepõe campos (imagem legada, `sourceParagraphs`, sections) sobre os produtos base — edições de conteúdo herdado do site antigo entram por aqui.
- Artigos do blog vêm de `src/data/articles.json` (importado no topo de `content.ts`); imagens mapeadas em `src/data/blog-images.json`.
- Componentes de apresentação: `src/components/ProductDetail.astro` (página de produto) e `src/components/TelhasDrawer.astro` (detalhe interativo de telhas).

## Portal PHP (`public/api.php` + `database/schema.sql`)
- API única em PHP no mesmo domínio; config em `grupoabr-portal.php` **fora** de `public_html` (modelo: `grupoabr-portal.example.php`, com `site_url`, `admin_email`, `mail_from`, `app_key` ≥32 chars, credenciais PDO e `resume_directory`).
- Schema InnoDB/utf8mb4: `users` (status: pending_email → pending_approval → approved/rejected/disabled; role admin/user; `can_manage_jobs`), `vacancies` (draft/published/closed), `applications` (protocol único, FK `ON DELETE SET NULL`), `login_attempts` e `rate_events` (rate limiting por hash de e-mail/IP).
- Segurança: `password_hash`/`password_verify`, cookie de sessão `HttpOnly` + `SameSite=Strict`, token CSRF (endpoint `api.php?action=csrf`), tokens de verificação hasheados com expiração, currículos com nomes aleatórios fora da raiz pública.
- Regras de acesso: visitante vê só vagas `published`; gestão exige `can_manage_jobs`; candidaturas/currículos só para administrador. Página `/intranet/` ter `noindex` **não** substitui autenticação/autorização na API.
- `public/.htaccess`: redirects 301 (mapa em `docs/MIGRACAO.md`), 404/410, cache e HTTPS.
- Scripts de build: `scripts/generate-sitemap.mjs` (roda no `build`), `scripts/validate-build.mjs` (`npm run verify`), `scripts/import-blog-images.mjs` (`npm run images:blog`, usa `sharp`).
