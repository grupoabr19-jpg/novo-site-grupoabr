# Project Brief — Grupo ABR (novo site)

## O que é
Site institucional público do **Grupo ABR** (`https://grupoabr.com.br`), desenvolvido em **Astro** (build estático) com uma **API PHP** para vagas, candidaturas e intranet. Público e API rodam no **mesmo domínio**, em hospedagem compartilhada (HostGator). Node.js é necessário apenas na máquina de desenvolvimento — **nunca em produção**.

## Objetivo
- Publicar o site institucional (empresa, produtos/soluções, blog, downloads, contato) substituindo o site antigo, com redirecionamentos 301 das URLs legadas.
- Oferecer um portal de RH funcional no mesmo domínio: consulta de vagas publicadas, candidatura de visitantes (com upload de currículo) e intranet com acesso controlado por aprovação de administrador.

## Requisitos centrais
- Produção: **PHP 8.1+** (`pdo_mysql`, `mbstring`, `fileinfo`) + **MySQL/MariaDB InnoDB**; HTTPS ativo.
- Conteúdo de `dist/` enviado para a raiz documental (`public_html`); o build já inclui `api.php` e `.htaccess` vindos de `public/`.
- Configuração do portal (`grupoabr-portal.php`) e currículos (`private-curriculos/`) **fora** da pasta pública, um nível acima de `public_html`.
- Nunca abrir `dist/index.html` via `file://` (build usa caminhos absolutos `/_astro/...`) — usar `npm run preview` ou `npm run dev`.

## Fontes de verdade do projeto
- `README.md` — comandos, publicação/restauração, pontos de atualização de conteúdo.
- `docs/CONFIGURACAO-RH.md` — preparo da HostGator, primeiro acesso e permissões do portal.
- `docs/MIGRACAO.md` — mapa de redirecionamentos 301 de URLs antigas.
- `docs/AUDITORIA.md` — auditoria de conteúdo (16/10/2026): origem e decisão de cada item.
- `docs/PENDENCIAS.md` — pendências antes da publicação.

## Fora de escopo (decisões registradas)
- Não publicar API de vagas em Web Service Node.
- Prévia apenas estática **não** valida vagas/candidaturas/intranet (não executa PHP).
- Não usar redirecionamento genérico para a home nas URLs antigas.
