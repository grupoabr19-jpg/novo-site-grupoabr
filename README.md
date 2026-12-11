# Novo site do Grupo ABR

Site institucional estático desenvolvido em Astro, com uma API PHP para vagas, candidaturas e intranet. Na HostGator, o site público e a API PHP ficam no mesmo domínio; Node.js não é necessário no servidor de produção. Node.js continua sendo necessário na máquina de desenvolvimento para gerar o site Astro.

## Desenvolvimento

```bash
npm install
npm run dev
```

## Verificação e build

```bash
npm run check
npm run build
node scripts/generate-sitemap.mjs
```

## Visualizar o build localmente

Não abra `dist/index.html` diretamente pelo Explorador ou pelo modo `file://` do navegador. O build usa caminhos absolutos como `/_astro/...`, equivalentes aos caminhos que funcionarão na raiz do domínio publicado.

Depois do build, execute:

```bash
npm run preview
```

Abra o endereço `http://localhost:4321/` exibido no terminal. Durante o desenvolvimento, também é possível usar `npm run dev`.

Envie **o conteúdo interno de `dist/`** para a raiz documental confirmada da hospedagem (normalmente `public_html`). O build contém o `api.php` e o `.htaccess` da pasta `public/`. Configure banco, e-mail e armazenamento privado fora da pasta pública antes de ativar os formulários.

Siga o roteiro completo em `docs/CONFIGURACAO-RH.md`. A origem local do projeto pode ser qualquer pasta, inclusive `H:\Meu Drive\25 -dev\...`; as rotas do site são relativas à raiz do domínio, não ao caminho do Windows.

## Atualização de conteúdo

- Dados centrais de contato: `src/config.ts`
- Produtos e artigos: `src/data/content.ts`
- Banners da home: `src/pages/index.astro`
- Downloads: `src/pages/downloads.astro`
- Redirecionamentos, 404, 410, cache e HTTPS: `public/.htaccess`

## Publicação e restauração

1. Confirme a raiz documental e faça download integral do site atual para uma pasta de backup datada.
2. Crie o banco MySQL e importe `database/schema.sql`.
3. Configure `grupoabr-portal.php` fora de `public_html` e crie a pasta privada de currículos fora da raiz pública.
4. Gere e valide `dist/` localmente e envie seu conteúdo para `public_html`.
5. Teste home, páginas internas, URLs antigas, formulários, confirmação por e-mail, aprovação, permissões e download protegido de currículos.
6. Para restaurar, reenvie o backup datado sem alterar DNS ou e-mail; preserve também o banco e os currículos conforme a política interna.

Consulte `docs/AUDITORIA.md`, `docs/MIGRACAO.md` e `docs/PENDENCIAS.md` antes da publicação.

## Hospedagem

A aplicação de produção usa hospedagem compartilhada com PHP 8.1+ e MySQL. Não publique a API de vagas em um Web Service Node. Uma prévia estática não executa PHP e, por isso, não valida vagas, candidaturas nem intranet.
