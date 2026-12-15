# Active Context

> Atualizado em 15/12/2026 apos a correcao do build/deploy no Render. Atualizar ao final de cada sessao relevante.

## Estado do git (branch main, HEAD 44d7097 — alteracoes ainda nao commitadas)
- Modificados: package.json, tsconfig.json, src/pages/intranet.astro, src/pages/trabalhe-conosco.astro (tipagem completa dos scripts cliente), public/icons/brands/facebook.svg + instagram.svg (re-baixados oficiais), .gitignore (+diagnostico.php).
- Novos (nao rastreados): .gitattributes, .nvmrc (22), render.yaml, public/icons/ui/ (28 Lucide), public/icons/brands/{whatsapp,tiktok,linkedin}.svg (Simple Icons), public/images/ (blog 92 webp via sharp, units/home/heroes/telhas/testimonials/works importados da pasta-fonte).
- Permanecem soltos na raiz (nao commitar): Mapa_Interativo_Grupo_ABR (1).html, diagnostico.php (agora ignorado), memory-bank/ (a versionar se desejado).

## Correcoes do deploy no Render (validadas)
- Build: npm run build = astro build + sitemap (sem astro check); check continua separado. tsconfig restrito a src/**. engines.node ^22 + .nvmrc 22 fixam a versao.
- Render: render.yaml Blueprint static site (type web, runtime static, staticPublishPath ./dist, npm ci && npm run build, NODE_VERSION 22, SKIP_INSTALL_DEPS true). Redirects 301 sem campo status (invalido no Blueprint), destinos auditados contra os 18 slugs; rewrite catch-all /* -> /404.html; headers de cache/nosniff.
- Assets: site publicado retornava 404 em 184/184 assets (so 13 arquivos em public/, images/ vazia). Importados 139 arquivos locais versionaveis; restam 38 sem fonte nesta pasta (logos de clientes, heroes, fotos legadas de produtos).
- Validacao: reproducao limpa npm ci (357 pacotes) + build -> 130 paginas, CHECK_EXIT=0 (0 erros), verify limpo (131 HTMLs).

## Pontos de atencao
- Render nao executa PHP/.htaccess: intranet, vagas e candidaturas (public/api.php) so funcionam no ambiente PHP/MySQL (HostGator). O .htaccess de producao continua com destinos antigos (telhas-e-coberturas, chapas-de-aco-e-blanks, vergalhoes, perfis-estruturais) que nao sao slugs atuais — alinhar antes do go-live.
- Divergencia pendente dos tours e o plano Base44 em docs/ seguem em aberto.
- Ambiente em Google Drive: shell pode demorar/travar; preferir scripts Node com log em arquivo.

## Proximos passos sugeridos
1. Revisar diffs (intranet/trabalhe-conosco tipados) e commitar o conjunto do deploy.
2. Importar os 38 assets restantes das fontes oficiais e revalidar com npm run build + verify.
3. Alinhar public/.htaccess aos slugs reais e avancar docs/PENDENCIAS.md.
