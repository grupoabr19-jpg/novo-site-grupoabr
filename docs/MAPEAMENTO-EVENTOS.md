# Mapeamento de eventos — Google Analytics (gtag.js)

Tag instalada globalmente no `<head>` de todas as páginas via `src/layouts/Base.astro` (ID medido: `G-WZR6V7HYWK`). Todo evento é enviado duas vezes pelo helper `trackEvent()` — `window.dataLayer.push({ event, ... })` e `gtag('event', ...)` — portanto o mesmo nome serve para GA4 (gtag) e para um futuro GTM. **Nunca** enviar dados pessoais (nome, e-mail, telefone, currículo) nos parâmetros; apenas códigos, páginas, títulos de vaga/produto e documento.

## Correção obrigatória aplicada

O snippet fornecido apontava para `gtm.js?id=G-...`, que é o endpoint do **GTM**, não do GA4. Um ID `G-...` só funciona em `googletagmanager.com/gtag/js?id=G-...` **com** `gtag('config', 'G-...')`. Sem isso, nada é medido. O site usa a forma corrigida:

```html
<script async src="https://www.googletagmanager.com/gtag/js?id=G-WZR6V7HYWK"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){ window.dataLayer.push(arguments); }
  gtag('js', new Date());
  gtag('config', 'G-WZR6V7HYWK');
</script>
```

## Eventos de conversão (prioridade de mídia)

| Evento | Onde dispara | Parâmetros | Uso sugerido no GA4 |
|---|---|---|---|
| `whatsapp_click` | Clique em qualquer `wa.me` (header, menu, widget flutuante por setor, CTAs de produto/blog/home/contato/parceiraço/downloads) | `page_path`, `cta_code` (ex.: `SITE-HEADER-COTAR`, `SITE-FLOAT-VENDAS`), `cta_interest`, `cta_origin`, `cta_position`, `cta_department`, `link_url` | **Conversão principal** (cotação) |
| `application_submit` | Candidatura enviada com sucesso em `/trabalhe-conosco/` | `page_path`, `vacancy_id`, `vacancy_title`, `protocol` | **Conversão RH** |
| `vacancy_save` | Vaga salva na intranet (rascunho/publicada/encerrada) | `vacancy_status` | Operacional (interno) |
| `register_submit` | Solicitação de acesso à intranet enviada | `page_path` | Operacional (interno) |
| `login_success` | Login aprovado na intranet | `user_role` (`admin`/`user`) | Operacional (interno) |

## Eventos de intenção/engajamento

| Evento | Onde dispara | Parâmetros |
|---|---|---|
| `phone_click` | Links `tel:` (topbar, footer, contato) | `page_path`, `link_url` |
| `email_click` | Links `mailto:` (footer, contato) | `page_path`, `link_url` |
| `download_click` | Documentos com `data-download` em `/downloads/` | `document_name`, `link_url`, `page_path` |
| `catalog_click` | Catálogo AnyFlip no menu “Conteúdos” | `link_url`, `page_path` |
| `tour_click` | Tour 360 (Cambuí/Pinheiral) no menu e nas unidades | `link_url`, `page_path` |
| `application_error` | Falha no envio da candidatura (incl. arquivo > 5 MB) | `vacancy_id`, `vacancy_title`, `error_reason` |

## Eventos automáticos do GA4 (sem código próprio)

`page_view` (a cada página), `scroll` (90%), `click` (outbound), `file_download`, `video_progress`/`video_complete` (YouTube da página Empresa) e `form_submit` (quando o GA detecta formulários). Não duplicar `page_view` manualmente — o `gtag('config')` já o dispara em todas as rotas estáticas.

## Como transformar em conversão no GA4

1. GA4 → **Eventos** → confira `whatsapp_click` e `application_submit` chegando (DebugView em tempo real).
2. Marque `whatsapp_click` e `application_submit` como **eventos-chave** (Admin → Eventos → “Marcar como evento-chave”).
3. Para campanhas pagas: crie conversões no Google Ads importando esses eventos-chave.
4. Filtre tráfego interno: crie um filtro de IP excluidor para a intranet — os eventos `login_success`, `register_submit` e `vacancy_save` existem para operação, **não** devem contar como conversão comercial.

## Privacidade / LGPD

- Nenhum evento envia e-mail, telefone, nome ou conteúdo de formulário.
- `protocol` é o código público da candidatura (`ABR-AAAAMMDD-XXXXXX`), já exibido ao candidato.
- Antes de ativar campanhas com dados pessoais (remarketing/audiências), alinhar com a Política de Privacidade e a decisão de consentimento pendente (`docs/PENDENCIAS.md`).
