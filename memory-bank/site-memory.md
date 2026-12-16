# Memória consolidada do site Grupo ABR

> Documento de referência operacional. Atualizado em 15/12/2026 após inspeção da árvore do projeto, código-fonte, documentação, banco, API, dados, assets e estado do Git. Fatos descritos aqui devem ser confirmados novamente quando houver mudanças estruturais.

## 1. Identidade e objetivo

O projeto é o novo site institucional do Grupo ABR, com foco em soluções de aço, atendimento comercial por WhatsApp, apresentação das unidades e produtos, conteúdo técnico no blog, downloads, contato e recrutamento. O produto também contém um portal de RH/intranet.

O site público é gerado como HTML estático por Astro. A parte dinâmica de vagas, candidaturas e intranet é uma API PHP separada, publicada no mesmo domínio em hospedagem com PHP e MySQL. Node.js é necessário para desenvolvimento e build, não para a execução pública do site estático.

## 2. Estado atual do repositório

- Branch observada: `main`.
- Últimos commits observados: integração do mapa na Empresa, reestruturação da Empresa e correções de deploy/assets.
- Alterações não commitadas observadas: `src/components/MapaInterativo.astro`, `src/layouts/Base.astro`, `src/pages/downloads.astro`, `src/pages/empresa.astro`, `src/pages/intranet.astro`, `src/pages/trabalhe-conosco.astro`, `src/styles/global.css`, `src/styles/ssab-inspired.css`.
- Arquivos não rastreados observados: `Mapa_Interativo_Grupo_ABR (1).html` e `docs/MAPEAMENTO-EVENTOS.md`.
- Pastas geradas ou locais: `.astro/`, `dist/` e `node_modules/`; não devem ser tratados como fonte principal.
- `memory-bank/` já existia e contém contexto anterior; este arquivo consolida a leitura feita no estado atual.

## 3. Estrutura de pastas

### `src/`

- `components/`: componentes Astro reutilizáveis: ícones, mapa interativo, detalhe de produto e drawer de telhas.
- `data/`: catálogo de produtos, artigos do blog e mapeamento de imagens.
- `layouts/`: layout global do site.
- `pages/`: rotas públicas e rotas dinâmicas de produtos/blog.
- `styles/`: CSS global e camada visual inspirada na linguagem industrial/SSAB.
- `config.ts`: fonte central de contatos, redes, tours e helpers de WhatsApp.

### `public/`

Arquivos copiados diretamente para o build: `api.php`, identidade visual, ícones, imagens públicas, `robots.txt`, favicon, mapa HTML legado e assets organizados em `images/`.

### `database/`

`schema.sql` define a base MySQL/MariaDB do portal de RH: usuários, vagas, candidaturas, tentativas de login e eventos de rate limit.

### `scripts/`

- `generate-sitemap.mjs`: gera/atualiza sitemap após o build.
- `import-blog-images.mjs`: importa/converte imagens do blog usando Sharp.
- `import-blog-docx.ps1`: apoio à importação de conteúdo editorial.
- `validate-build.mjs`: valida a saída gerada.

### `docs/`

Documentação de auditoria de conteúdo, migração, configuração de RH, fontes de imagens/ícones, pendências e mapeamento de eventos.

### `imagens novas de produtos/`

Pasta de origem de materiais recebidos: imagens de blog, depoimentos, RH, unidades e obras. É fonte de importação/backup visual, não a pasta pública canônica do site.

### Raiz

`README.md`, `package.json`, `package-lock.json`, `astro.config.mjs`, `tsconfig.json`, `render.yaml`, `.nvmrc`, arquivos PHP-modelo/diagnóstico, lista de imagens e uma cópia HTML do mapa.

## 4. Stack e configuração

- Astro 5, TypeScript 5 e CSS puro.
- `output: static` e formato de build em diretórios, portanto as URLs públicas usam barra final.
- `site`: `https://grupoabr.com.br`.
- Não há React, Vue, Tailwind ou outro framework de UI identificado.
- `sharp` é usado para processamento de imagens em script de desenvolvimento.
- Produção planejada: hospedagem compartilhada com PHP 8.1+, `pdo_mysql`, `mbstring`, `fileinfo`, MySQL/MariaDB InnoDB e HTTPS.
- `render.yaml` configura uma alternativa de publicação como static site; Render não executa a API PHP nem o `.htaccess`.

Comandos documentados:

```text
npm install
npm run dev
npm run check
npm run build
npm run verify
npm run preview
```

## 5. Rotas e páginas

- `/`: home, banners, chamadas de atendimento, catálogo/resumo de produtos, conteúdo institucional e demais blocos comerciais.
- `/empresa/`: história, missão, visão, cultura, timeline, unidades e mapa interativo.
- `/contato/`: contato e localização.
- `/obras-e-aplicacoes/`: aplicações e obras.
- `/tour-abr/`: tours.
- `/produtos/`: índice do catálogo.
- `/produtos/[slug]/`: detalhe dos produtos gerados a partir de `src/data/content.ts`.
- `/blog/`: índice editorial.
- `/blog/[slug]/`: artigo gerado a partir de `src/data/articles.json`.
- `/downloads/`: documentos para download.
- `/trabalhe-conosco/`: vagas carregadas pela API e formulário de candidatura.
- `/intranet/`: autenticação e gestão interna; usa `noindex`.
- `/seja-um-parceiraco/`: chamada/programa Parceiraço; destino oficial ainda precisa ser confirmado.
- `/politica-de-privacidade/` e `/politica-de-cookies/`: políticas.
- `/404/`: página de erro.

O número de arquivos Astro de página observado foi 16, incluindo as duas rotas dinâmicas.

## 6. Componentes e responsabilidades

### `Base.astro`

Layout único: SEO, canonical, Open Graph, favicon, JSON-LD de organização, header, navegação, footer, redes sociais e widget flutuante de WhatsApp por departamento. Também deriva classes de página pelo caminho e aceita `noindex`.

### `Icon.astro`

Centraliza ícones de UI e marcas; recebe nome, tamanho e, quando necessário, marca social.

### `ProductDetail.astro`

Apresenta hero, descrição, aplicações, benefícios, opções, seções, alertas, relacionados e CTA de cotação de um produto.

### `TelhasDrawer.astro`

Componente interativo específico para detalhamento/seleção de famílias de telhas.

### `MapaInterativo.astro`

Mapa SVG/HTML integrado na página Empresa, com estados/seleção e informações de cobertura. O HTML não deve ser duplicado sem necessidade: o arquivo solto na raiz é referência/fonte de trabalho e `public/mapa-interativo-grupo-abr.html` é a cópia pública legada.

## 7. Dados e conteúdo

`src/data/content.ts` é a fonte principal do catálogo e exporta tipos de produto/artigo, lista base de produtos e conteúdo original/legado sobrescrito. O catálogo observado inclui famílias de telhas e coberturas, bobinas/chapas, laminados, vergalhão, vigas W/I, perfis, tubos/metalons, malha e treliça.

Os artigos são armazenados em `src/data/articles.json`, com imagens associadas por `src/data/blog-images.json`. A inspeção encontrou 98 artigos no JSON e grande conjunto de imagens editoriais em WebP no `public/images/blog/`, além das imagens de origem em `imagens novas de produtos/blog/`.

Conteúdo que exige confirmação antes de publicação definitiva: indicadores numéricos, depoimentos, logos/clientes, fichas técnicas, normas, acabamentos, limites de fornecimento, dados completos de Pinheiral, links de tour, fotos autorizadas e documentação de produtos MBP/PIR.

## 8. Contato, WhatsApp e rastreamento

`src/config.ts` centraliza nome, domínio, telefone, WhatsApp, e-mail, endereço, redes sociais e URLs de tours. Os helpers `whatsappLink()` e `departmentWhatsappLink()` montam links com mensagem, página, posição do botão e código de origem.

O widget flutuante oferece setores como Vendas, Financeiro, RH, Expedição, Logística e Compras. Novos CTAs devem reutilizar os helpers para manter rastreamento e evitar números/mensagens divergentes.

## 9. API PHP e portal de RH

`public/api.php` é a API pública do portal. A configuração sensível deve ficar em `grupoabr-portal.php` fora da raiz pública. A pasta privada de currículos também deve ficar fora de `public_html`.

Fluxos identificados:

- `jobs`: consulta apenas vagas publicadas.
- `apply`: candidatura, validação de arquivo, geração de protocolo, rate limit e armazenamento privado.
- `register`, `verify`, `login`, `logout`, `session`, `csrf`: autenticação e confirmação de e-mail.
- `users`, `approve-user`: administração de usuários/aprovações.
- `vacancies`, `save-vacancy`: gestão de vagas.
- `applications`, `resume`: consulta administrativa e download protegido de currículos.

Controles implementados/documentados: hash de senha, verificação de token, CSRF, sessão com cookie seguro, rate limit, MIME/extensão, nomes aleatórios de currículos e autorização administrativa. A página `noindex` não substitui autorização na API.

## 10. Banco de dados

O schema usa InnoDB/utf8mb4. Entidades principais: `users`, `vacancies`, `applications`, `login_attempts` e `rate_events`. Vagas têm estados de rascunho/publicada/encerrada; usuários passam por confirmação de e-mail e aprovação; candidaturas preservam protocolo e título da vaga.

## 11. Assets e identidade visual

Os assets públicos estão organizados em `public/images/` por função: blog, heroes, home, products, testimonials, units e works; ícones em `public/icons/`; logo em `public/brand/`.

Há material de origem com nomes, acentos e duplicatas diferentes dos nomes públicos. Ao corrigir imagens, primeiro localizar a fonte e então atualizar o caminho público; não apontar páginas diretamente para a pasta de origem.

Pendências visuais documentadas: versões positiva/sem slogan/monograma da marca, fontes web licenciadas Nexa/Montserrat, fotos originais autorizadas e alguns assets de produtos/clientes ainda não presentes no conjunto público.

## 12. Estilos e comportamento responsivo

`global.css` concentra tokens, base, layout e componentes gerais. `ssab-inspired.css` adiciona a direção visual industrial, grids, heroes, cards, timeline, blog, RH, mapa e breakpoints.

Pontos sensíveis: header/nav em telas menores, carrosséis, timeline horizontal, mapa integrado, widget de WhatsApp, formulários de RH e imagens hero com caminhos corretos. Alterações recentes no CSS e na Empresa devem ser testadas em desktop, tablet e mobile.

## 13. Deploy e publicação

Para HostGator: fazer backup datado, criar/importar banco, configurar PHP fora de `public_html`, gerar build, enviar o conteúdo interno de `dist/` e testar páginas, redirects, formulários, e-mail, permissões e downloads protegidos.

Para Render: apenas o site estático funciona. PHP, MySQL, `.htaccess`, vagas, candidaturas e intranet não devem ser considerados validados nesse ambiente.

Não abrir `dist/index.html` via `file://`; usar `npm run preview` ou `npm run dev`, porque o build usa caminhos absolutos a partir da raiz do domínio.

## 14. Riscos e pendências prioritárias

1. Validar o estado das alterações não commitadas antes de qualquer nova correção.
2. Executar `npm run check`, `npm run build` e `npm run verify` após mudanças de Empresa/mapa/layout.
3. Conferir referências de imagens ausentes e caminhos antigos, especialmente produtos e heroes.
4. Alinhar redirects de `public/.htaccess` aos slugs atuais; a documentação anterior registra destinos legados que podem não existir.
5. Confirmar URLs reais dos tours e dados de Pinheiral.
6. Não publicar credenciais, currículos, `grupoabr-portal.php` real ou arquivos de diagnóstico.
7. Antes do go-live, revisar juridicamente políticas, consentimento, dados pessoais e claims comerciais.
8. Validar a API em ambiente PHP real; o build estático sozinho não comprova o portal de RH.

## 15. Ordem segura para próximas correções

1. Identificar a página/fluxo afetado e sua fonte de verdade.
2. Ler a implementação atual e o CSS relacionado.
3. Verificar assets e dados usados pelo trecho.
4. Fazer a menor alteração coerente com os padrões existentes.
5. Rodar check/build/verify.
6. Conferir diff e estado do Git.
7. Atualizar `memory-bank/activeContext.md`, `progress.md` e este documento quando a mudança alterar arquitetura, conteúdo, deploy ou pendências.
