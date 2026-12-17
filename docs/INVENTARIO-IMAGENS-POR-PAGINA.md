# Inventário de imagens por página

Documento para substituir o acervo visual sem alterar os caminhos usados pelo site.

## Página inicial `/`

| Uso | Arquivo atual | Medida encontrada | Medida recomendada |
|---|---|---:|---:|
| Hero 1 / slide principal | `/images/units/cambui.webp.png` | 1200 × 800 px | 1920 × 900 px para uso como hero; 1200 × 800 px para unidade |
| Hero 2 / telhas | `/images/works/coberturas-industriais.png` | 2000 × 2000 px | 1920 × 900 px |
| Hero 3 / aços longos | `/images/works/vigas-w-i.png` | 2000 × 2000 px | 1920 × 900 px |
| Hero 4 / aços planos | `/images/works/perfil-simples-enrijecido.png` | 2000 × 2000 px | 1920 × 900 px |
| Introdução | `/images/home/grupoabr-heloa-leite-home.webp` | não lida pelo utilitário | 900 × 900 px |
| Atendimento | `/images/home/equipe-atendimento-grupoabr.png` | 630 × 719 px | 900 × 1000 px |
| Depoimento Elivelton | `/images/testimonials/elivelton-almeida.webp` | não lida pelo utilitário | 600 × 600 px |
| Depoimento Eder Japão | `/images/testimonials/eder-japao.webp` | não lida pelo utilitário | 600 × 600 px |
| Logos de clientes | `/images/clients/*.png` | 1040 × 440 px nos PNG | 1040 × 440 px, fundo transparente |

Logos atualmente referenciados com espaços no nome e que precisam ser conferidos: `costa e vicente.png`, `mebras metais.png` e `so condutores.png`.

## Empresa `/empresa/`

| Uso | Arquivo atual | Medida encontrada | Medida recomendada |
|---|---|---:|---:|
| Hero institucional | `/images/heroes/empresa-aerea.webp` | não lida pelo utilitário | 1920 × 900 px |
| Unidades — Cambuí | `/images/units/cambui.webp.png` | 1200 × 800 px | 1200 × 800 px |
| Unidades — Pinheiral | `/images/units/pinheiral.webp` | não lida pelo utilitário | 1200 × 800 px |
| Vídeo institucional | YouTube `XMDjKV_oANc` | — | não é imagem |

## Produtos `/produtos/`

As imagens de destaque usam os caminhos abaixo em `src/data/content.ts`. As medidas recomendadas são para enquadramento de destaque com boa qualidade.

| Produto | Arquivo atual | Medida encontrada | Medida recomendada |
|---|---|---:|---:|
| Bobina slitada | `/images/products/legacy/bobina-slitada.png` | 585 × 441 px | 1600 × 1067 px |
| Bobininha slitada | `/images/products/bobininha-slitada-web.jpg` | 1600 × 1067 px | 1600 × 1067 px |
| Chapas de aço | `/images/products/legacy/chapas-de-aco.png` | 585 × 441 px | 1600 × 1067 px |
| Laminados | `/images/products/legacy/laminados.png` | 585 × 441 px | 1600 × 1067 px |
| Malha | `/images/products/legacy/malha.jpg` | 585 × 441 px | 1600 × 1067 px |
| Perfil estrutural | `/images/products/legacy/perfil-estrutural.jpg` | 1280 × 853 px | 1600 × 1067 px |
| Tubos e metalons | `/images/products/legacy/tubos-e-metalons.jpg` | 585 × 441 px | 1600 × 1067 px |
| Vergalhão | `/images/products/legacy/vergalhao.jpg` | 1000 × 494 px | 1600 × 1067 px |
| Viga W e I | `/images/products/legacy/viga-w-e-i.jpeg` | 1000 × 800 px | 1600 × 1067 px |
| Viga W — versão web | `/images/products/viga-w-web.jpg` | 1600 × 1067 px | 1600 × 1067 px |
| Telha PIR | `/images/products/telha-pir.png` | 875 × 702 px | 1600 × 1067 px |

## Gaveta de Telhas

Arquivos usados em `src/components/TelhasDrawer.astro`:

| Modelo | Arquivo | Medida encontrada | Medida recomendada |
|---|---|---:|---:|
| Telha termoacústica | `/images/products/telhas/telha-termoacustica.jpg` | 444 × 383 px | 1200 × 900 px |
| Telha forro | `/images/products/telhas/telha-forro.jpg` | verificar | 1200 × 900 px |
| Telha ondulada | `/images/products/telhas/telha-ondulada.jpg` | verificar | 1200 × 900 px |
| Telha translúcida | `/images/products/telhas/telha-translucida.jpg` | verificar | 1200 × 900 px |
| Telha trapezoidal | `/images/products/telhas/telha-trapezoidal.jpg` | verificar | 1200 × 900 px |
| Telha PIR | `/images/works/coberturas-industriais.png` | 2000 × 2000 px | 1600 × 1067 px |

## Obras e aplicações `/obras-e-aplicacoes/`

Todas as imagens abaixo estão em 2000 × 2000 px. Para uma galeria quadrada, a medida está adequada; para banners, recomendo versões 1600 × 900 px com enquadramento próprio.

`coberturas-industriais.png`, `coberturas-industriais-2.png`, `perfil-simples-cantoneiras.png`, `perfil-simples-cantoneiras-2.png`, `perfil-simples-cantoneiras-3.png`, `perfil-simples-enrijecido.png`, `perfil-simples-enrijecido-2.png`, `telhas-metalicas.png`, `telhas-metalicas-2.png`, `telhas-termo.png`, `telhas-termo-2.png`, `telhas-translucidas.png`, `vergalhoes.png`, `vergalhoes-2.png`, `vergalhoes-3.png` e `vigas-w-i.png`.

## Trabalhe conosco `/trabalhe-conosco/`

| Uso | Arquivo atual | Medida recomendada |
|---|---|---:|
| Hero de RH | `/images/heroes/equipe-grupo-abr-rh.webp` | 1920 × 900 px |

## Blog `/blog/`

As capas são carregadas dinamicamente a partir de `src/data/articles.json`, no campo `image`. O padrão recomendado para todas as capas é 1600 × 900 px, com o assunto principal centralizado e área segura para corte mobile.

## Prioridade de substituição

1. Heros da home e da Empresa: hoje misturam imagens quadradas com fundos de banner.
2. Imagens de produtos com 585 × 441 px: bobina, chapas, laminados, malha e tubos.
3. Telhas da gaveta: arquivos com menos de 1200 px e a imagem PIR genérica.
4. Logos de clientes com nomes contendo espaços: conferir existência e carregamento.
5. Capas do blog: padronizar todas em 1600 × 900 px.
