# Tech Context

## Stack (confirmado em `package.json`)
- **Astro ^5.14.1** (output estático), **TypeScript ^5.9.3** (`astro/tsconfigs/strict`), **@astrojs/check ^0.9.4**.
- `sharp ^0.35.5` apenas em `devDependencies` (script `images:blog`).
- Sem framework de UI/CSS além de CSS puro em `src/styles/global.css` + `src/styles/ssab-inspired.css`; sem Tailwind.
- Backend de produção: página estática + **PHP 8.1+** (`pdo_mysql`, `mbstring`, `fileinfo`) + **MySQL/MariaDB InnoDB** (`utf8mb4_unicode_ci`). Node **não** roda no servidor.

## Comandos (`package.json`)
| Comando | Ação |
|---|---|
| `npm run dev` | `astro dev` |
| `npm run build` | `astro check && astro build && node scripts/generate-sitemap.mjs` |
| `npm run preview` | `astro preview` (abrir `http://localhost:4321/`) |
| `npm run check` | `astro check` |
| `npm run verify` | `node scripts/validate-build.mjs` |
| `npm run images:blog` | `node scripts/import-blog-images.mjs` |

## Ambiente local
- Raiz do projeto: `h:\Meu Drive\25 -dev\Novo site grupoabr - html` (pasta no **Google Drive** — I/O de shell/leitura pode ser lento ou travar; preferir leituras direcionadas a arquivos conhecidos e evitar varreduras recursivas amplas).
- A origem local pode ser qualquer pasta; as rotas do site são relativas à raiz do domínio, não ao caminho do Windows.
- Requisitos PHP na HostGator: `upload_max_filesize >= 6M`, `post_max_size >= 8M` (limite de currículo de 5 MB); envio de e-mail PHP para confirmação de contas corporativas.

## Git
- Branch atual: `main` (sincronizada com `origin/main`); existe também a referência `production/main`.
- `.gitignore`: `node_modules/`, `.astro/`, `dist/`, `.env*` (exceto `.env.example`), `*.log`, `.vscode/`, `.idea/`, `grupoabr-portal.php`, `private-curriculos/`.
- Nunca versionar/publicar `grupoabr-portal.php` com credenciais nem currículos em pasta pública.

## Estrutura relevante
- `src/config.ts` (contato/WhatsApp), `src/data/content.ts` + `articles.json` + `blog-images.json`, `src/layouts/Base.astro`, `src/components/` (Icon, ProductDetail, TelhasDrawer), `src/pages/`, `src/styles/`.
- `public/` (`api.php`, `.htaccess`, imagens/marcas), `database/schema.sql`, `scripts/`, `docs/` (AUDITORIA, MIGRACAO, PENDENCIAS, CONFIGURACAO-RH), `grupoabr-portal.example.php`.
- Publicação: backup integral datado do site atual → importar `database/schema.sql` → configurar portal e pasta privada fora de `public_html` → enviar conteúdo de `dist/` → testar home, internas, URLs antigas, formulários, e-mail, aprovação, permissões e download protegido de currículos.
