# Progress

## Concluído
- [x] Site Astro estático completo: home, Empresa, Produtos (índice + detalhe por slug), Blog (índice + artigo), Downloads, Contato, Obras e Aplicações, Tour ABR, Seja um Parceiraço, políticas (privacidade/cookies), 404.
- [x] Layout global `Base.astro` com SEO/canonical/OG/JSON-LD, header/footer, navegação por hover e widget flutuante de WhatsApp por setor (Vendas, Financeiro, RH, Expedição, Logística, Compras) com códigos de origem.
- [x] Conteúdo migrado do site antigo para `src/data/content.ts` (+ overrides `originalProductContent`), `articles.json` e `blog-images.json`; página de Telhas recriada e marcas encerradas removidas (commit `a23e027`).
- [x] Portal PHP desenhado e documentado: `database/schema.sql` (users, vacancies, applications, login_attempts, rate_events), `grupoabr-portal.example.php`, roteiro completo em `docs/CONFIGURACAO-RH.md`.
- [x] Mapa de redirects 301 em `docs/MIGRACAO.md`; auditoria de conteúdo em `docs/AUDITORIA.md` (16/10/2026) com decisões por item.
- [x] Mapa interativo incluído na página Empresa (commit `44d7097`); conteúdo institucional da Empresa atualizado (`42e9ab3`).
- [x] Plano de migração para Base44 adicionado em `docs/` (commit `f7869c6`) — decisão de plataforma ainda em aberto.

## Em andamento
- [ ] Edições não commitadas em `src/pages/intranet.astro` e `src/pages/trabalhe-conosco.astro`.
- [ ] Destino dos arquivos soltos na raiz: `Mapa_Interativo_Grupo_ABR (1).html` e `diagnostico.php`.

## Pendente antes da publicação (fonte: `docs/PENDENCIAS.md`)
- [ ] Versões positiva, sem slogan e monograma do logotipo (só a assinatura branca oficial foi aplicada).
- [ ] Arquivos web licenciados das fontes Nexa e Montserrat (hoje fallback do sistema).
- [ ] Fotos originais de produtos, estoque, unidades, operação, logística e obras com autorização de uso.
- [ ] Validar fichas técnicas, tabelas, acabamentos e limites de fornecimento de todos os produtos.
- [ ] Confirmar catálogo/documentação MBP aplicável à linha Telhas PIR.
- [ ] Confirmar e-mail operacional, redes sociais, URLs específicas dos tours e dados de Pinheiral (endereço/CEP/telefone).
- [ ] Confirmar destino oficial do programa Parceiraço.
- [ ] Configurar MySQL, PHP 8.1+, remetente de e-mail e pasta privada de currículos na HostGator; importar `schema.sql`, posicionar `grupoabr-portal.php` fora de `public_html` e validar o primeiro acesso do administrador.
- [ ] Exportar/migrar vagas, candidaturas e currículos existentes no Google antes de desativar o armazenamento antigo.
- [ ] Revisão jurídica de políticas e dados empresariais.
- [ ] Validar indicadores (300 mil t, 3 milhões m², 25 mil clientes, 3 mil cidades), clientes, depoimentos e cases quanto a valor/período/fonte e autorização.
- [ ] Decidir IDs GA4/GTM e política de consentimento, se a medição for ativada.
- [ ] Testes de Core Web Vitals no ambiente real após o upload.

## Problemas conhecidos / decisões registradas
- WhatsApp antigo (35) 3431-3054 excluído e substituído pelo número confirmado em `src/config.ts`.
- Serviço de dobra removido do escopo: a ABR não oferece dobra.
- Indicadores e depoimentos da home antiga **não** publicar sem validação de fonte/autorização.
- Prévia estática não executa PHP: vagas, candidaturas e intranet só são validadas no ambiente PHP configurado.
