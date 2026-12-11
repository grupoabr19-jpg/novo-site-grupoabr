# Análise da arquitetura atual e plano de migração para Base44

## Objetivo deste documento

Este documento explica, em linguagem simples, como o site do Grupo ABR funciona hoje, quais serviços são utilizados, quais riscos existem e o que precisa ser preparado para migrar o sistema para a Base44.

O documento considera o estado atual do projeto, incluindo:

- site público em Astro;
- portal de vagas e intranet em PHP;
- banco MySQL;
- arquivos privados de currículos;
- hospedagem compartilhada da HostGator;
- publicação por FTP;
- documentação técnica já existente no projeto.

---

## Resumo executivo

Hoje o sistema é composto por duas partes:

1. **Site público:** páginas estáticas geradas pelo Astro.
2. **Área interna:** portal PHP conectado ao MySQL, com login, vagas, candidaturas e currículos.

Isso é chamado de arquitetura híbrida: uma parte do sistema não precisa de servidor para funcionar, enquanto outra parte depende de PHP, banco de dados e armazenamento de arquivos.

A migração para Base44 é possível, mas não deve ser feita apenas copiando os arquivos atuais. A parte pública pode ser reconstruída com mais facilidade. A parte interna exige recriar as regras de segurança, permissões, banco de dados, autenticação e armazenamento de currículos dentro da Base44.

---

## Arquitetura atual

### Visão geral

```text
Usuário
   |
   | HTTPS
   v
Domínio grupoabr.com.br
   |
   +-- Páginas estáticas Astro
   |      |
   |      +-- Produtos
   |      +-- Blog
   |      +-- Institucional
   |      +-- Downloads
   |      +-- Contato
   |
   +-- /api.php
          |
          +-- PHP 8.1+
          |
          +-- MySQL/MariaDB
          |      |
          |      +-- usuários
          |      +-- vagas
          |      +-- candidaturas
          |      +-- tentativas de login
          |      +-- controle de limite de envio
          |
          +-- Pasta privada de currículos
          |
          +-- Envio de e-mail
```

### Frontend público

O frontend é desenvolvido com:

- **Astro 5:** ferramenta que transforma os arquivos do projeto em páginas HTML;
- **TypeScript:** linguagem usada para reforçar verificações do código;
- **CSS:** responsável pelo visual;
- **JavaScript:** responsável por comportamentos no navegador;
- **Arquivos estáticos:** HTML, CSS, imagens, ícones e documentos.

O site público possui páginas como:

- início;
- empresa;
- produtos;
- blog;
- obras e aplicações;
- contato;
- downloads;
- trabalhe conosco;
- intranet.

O conteúdo de produtos e artigos está principalmente em arquivos locais do projeto. O conteúdo não depende de uma API para aparecer no site público.

### Backend do portal

O backend está concentrado no arquivo `public/api.php`.

Ele atende ações como:

- consultar vagas publicadas;
- enviar candidatura;
- enviar currículo;
- registrar usuário;
- confirmar e-mail;
- entrar no sistema;
- sair do sistema;
- consultar usuários;
- aprovar ou rejeitar usuários;
- criar e editar vagas;
- encerrar vagas;
- consultar candidaturas;
- baixar currículos.

### Banco de dados

O banco atual é MySQL/MariaDB, com as seguintes tabelas:

| Tabela | Finalidade |
|---|---|
| `users` | Usuários, senha, perfil, permissões e status |
| `vacancies` | Vagas, conteúdo, situação e responsável |
| `applications` | Dados das candidaturas recebidas |
| `login_attempts` | Registro de tentativas de login |
| `rate_events` | Controle de limites de envio |

O arquivo `database/schema.sql` contém a estrutura dessas tabelas.

### Armazenamento de currículos

Os currículos não são publicados como arquivos acessíveis pela internet.

Eles são armazenados em uma pasta privada, fora da raiz pública do servidor. A API PHP verifica a sessão do usuário administrador antes de permitir o download.

Esse mecanismo é importante porque candidatos enviam documentos pessoais. A pasta privada evita acesso direto por URL.

### Autenticação e segurança

O portal atual utiliza:

- senha armazenada com `password_hash`;
- verificação de senha com `password_verify`;
- sessão PHP;
- cookie `HttpOnly`;
- cookie `SameSite=Strict`;
- proteção CSRF;
- validação de permissões no backend;
- confirmação de e-mail;
- aprovação manual de usuários;
- controle de tentativas de login;
- limite de envios;
- validação de tipo e tamanho de arquivo;
- nomes aleatórios para currículos;
- HTTPS.

**CSRF** é uma proteção contra ações feitas sem autorização quando o usuário já está autenticado.

**HttpOnly** impede que JavaScript do navegador leia o cookie de sessão.

**SameSite=Strict** reduz o risco de o navegador enviar a sessão em requisições feitas por outros sites.

### E-mail

O PHP usa o serviço de e-mail da hospedagem para enviar links de confirmação de endereço.

O remetente configurado deve ser um endereço válido do domínio Grupo ABR.

### Infraestrutura atual

| Item | Tecnologia atual |
|---|---|
| Hospedagem | HostGator, hospedagem compartilhada |
| Servidor web | Apache |
| Linguagem backend | PHP 8.1 ou superior |
| Banco | MySQL/MariaDB |
| Build frontend | Node.js no computador de desenvolvimento |
| Build do site | Astro |
| Publicação | FTP/SFTP |
| Domínio | `grupoabr.com.br` |
| HTTPS | Certificado configurado na hospedagem |
| Arquivos privados | Pasta fora de `public_html` |
| Configuração secreta | Arquivo PHP fora da raiz pública |

O servidor de produção não precisa executar Node.js. Ele apenas recebe os arquivos finais gerados pelo Astro.

### Processo de publicação atual

1. O desenvolvedor executa o build local.
2. O Astro gera a pasta `dist`.
3. Os arquivos de `dist` são enviados para a pasta pública da hospedagem.
4. O arquivo `api.php` é enviado junto com os arquivos públicos.
5. A configuração PHP fica fora da raiz pública.
6. O banco já precisa estar criado e configurado.
7. Os currículos ficam em uma pasta privada.

O arquivo `.vscode/sftp.json` contém a configuração de acesso FTP usada para publicar o conteúdo.

---

## Segurança das credenciais

### Situação encontrada

Existem dois arquivos locais com informações sensíveis:

- `.vscode/sftp.json`: usuário e senha de FTP;
- `grupoabr-portal.php`: usuário e senha do banco.

Esses arquivos estão no `.gitignore`, portanto não aparecem como arquivos preparados para envio ao Git. Isso reduz o risco de serem enviados ao repositório por acidente, mas não elimina o risco.

O arquivo local ainda pode ser:

- copiado por backup;
- compartilhado por sincronização;
- enviado por uma ferramenta de publicação;
- aberto por outra pessoa com acesso ao computador;
- incluído em uma exportação do projeto.

### Ação obrigatória

Antes de migrar:

1. trocar a senha FTP;
2. trocar a senha do banco MySQL;
3. gerar uma nova chave `app_key`;
4. remover as credenciais antigas dos arquivos locais;
5. verificar o histórico do Git para confirmar que nunca foram versionadas;
6. usar variáveis de ambiente ou segredo gerenciado na nova plataforma;
7. não registrar senhas em documentos, prints, mensagens ou exemplos.

Se houver suspeita de vazamento, a troca de senha deve ser feita imediatamente, antes de qualquer outra etapa.

---

## O que é Base44

Base44 é uma plataforma para criar aplicativos e sites com:

- frontend;
- banco de dados;
- autenticação;
- armazenamento;
- hospedagem;
- integrações;
- funções de backend;
- painel administrativo.

Na prática, a Base44 substitui parte da infraestrutura que hoje está dividida entre Astro, PHP, MySQL, HostGator e FTP.

O projeto pode ser criado pelo editor visual ou pelo ambiente de desenvolvimento usando o CLI da Base44. A plataforma também oferece backend definido por arquivos de configuração e código, permitindo usar uma ferramenta de programação para manter o projeto.

### Recursos relevantes para esta migração

De acordo com a documentação oficial da Base44:

- tabelas com campos, referências e arquivos;
- importação e exportação de dados;
- autenticação por e-mail e senha;
- login social e SSO em planos aplicáveis;
- permissões por tabela e por usuário;
- funções de backend;
- armazenamento de arquivos;
- envio de e-mail;
- workflows;
- domínio próprio;
- HTTPS;
- redirecionamentos;
- logs e monitoramento;
- integração com GitHub;
- CLI para sincronização e deploy;
- ambiente de testes separado.

---

## Comparação entre o sistema atual e a Base44

| Necessidade | Sistema atual | Base44 |
|---|---|---|
| Páginas públicas | Astro gera HTML estático | Base44 gera e hospeda o frontend |
| Conteúdo institucional | Arquivos locais | Entidades ou arquivos do projeto |
| Banco de dados | MySQL na HostGator | Banco gerenciado pela Base44 |
| API | PHP em `api.php` | Funções de backend ou ações da plataforma |
| Login | Sessão PHP | Autenticação gerenciada pela Base44 |
| Permissões | Código PHP manual | Permissões e regras da Base44 |
| Currículos | Pasta privada no servidor | Campo de arquivo com permissões restritas |
| E-mail | PHP `mail()` | E-mail integrado ou provedor externo |
| Hospedagem | HostGator | Hospedagem gerenciada pela Base44 |
| Deploy | FTP/SFTP | Deploy pela plataforma, CLI ou GitHub |
| Domínio próprio | DNS da HostGator | Conexão de domínio no painel da Base44 |
| Redirecionamentos | `.htaccess` | Regras de redirecionamento da Base44 |
| Segurança | Código manual | Recursos da plataforma + configuração correta |

---

## O que precisa ser migrado

### 1. Páginas públicas

Devem ser recriadas ou importadas para a Base44:

- início;
- empresa;
- produtos;
- páginas individuais de produtos;
- blog;
- artigos;
- obras e aplicações;
- contato;
- downloads;
- tours;
- políticas;
- páginas de erro;
- conteúdo de SEO;
- sitemap;
- robots.txt;
- favicon;
- imagens;
- links sociais;
- links do WhatsApp.

As páginas devem manter os mesmos URLs ou receber redirecionamentos permanentes.

### 2. Dados de produtos e artigos

Os dados atuais estão em arquivos locais, como:

- `src/data/content.ts`;
- `src/data/articles.json`;
- `src/data/blog-images.json`.

Na Base44, esses dados podem ser transformados em tabelas. Isso permite editar produtos e artigos pelo painel, em vez de alterar código.

É necessário definir:

- quais dados são públicos;
- quais campos são obrigatórios;
- quais valores podem ser editados;
- quais imagens devem ser importadas;
- quais URLs permanentes devem ser preservadas.

### 3. Banco do portal

As tabelas atuais devem ser convertidas para entidades da Base44:

- Usuário;
- Vaga;
- Candidatura;
- Tentativa de login;
- Evento de limite.

O modelo de dados precisa preservar os vínculos entre:

- vaga e candidatura;
- usuário criador da vaga;
- usuário que atualizou a vaga;
- usuário aprovador;
- candidatura e currículo.

É importante não importar senhas antigas em texto simples. A migração deve utilizar o mecanismo de autenticação da Base44.

### 4. Autenticação

O sistema atual usa contas internas com:

- e-mail corporativo;
- senha;
- confirmação de e-mail;
- aprovação do administrador;
- permissões específicas.

Na Base44, será necessário configurar:

- cadastro por e-mail;
- confirmação;
- recuperação de senha;
- acesso restrito à intranet;
- papel `admin`;
- papel `user`;
- permissão para gerir vagas;
- permissão para visualizar candidaturas;
- permissão para baixar currículos.

O domínio `@grupoabr.com.br` pode ser validado por regra de negócio, mas a plataforma deve impedir que o usuário alcance dados protegidos apenas pela interface. A regra precisa existir no backend e nas permissões dos dados.

### 5. Vagas

O fluxo atual inclui:

- criar rascunho;
- editar;
- publicar;
- encerrar;
- listar vagas públicas;
- listar todas as vagas na intranet.

Na Base44, o fluxo pode ser implementado com uma entidade `Vaga` e regras de permissão.

O status precisa controlar o que aparece publicamente:

- `rascunho`: apenas gestores;
- `publicada`: público;
- `encerrada`: não aparece no site.

### 6. Candidaturas

O formulário público deve continuar oferecendo:

- vaga ou banco de talentos;
- nome;
- telefone;
- e-mail;
- cidade;
- currículo;
- consentimento;
- protocolo.

Os dados devem ser armazenados em uma entidade `Candidatura`.

O currículo deve ser armazenado como arquivo privado. Somente administradores podem consultar ou baixar.

É necessário preservar:

- limite de 5 MB;
- tipos permitidos;
- validação de MIME;
- proteção contra spam;
- protocolo único;
- registro da data de recebimento;
- vínculo com a vaga.

### 7. E-mail de confirmação

O fluxo atual envia um link de confirmação para o usuário.

Na Base44, pode ser implementado por:

- recurso nativo de autenticação;
- workflow;
- integração com provedor de e-mail.

É necessário confirmar:

- remetente;
- domínio de envio;
- modelo visual;
- validade do link;
- comportamento após confirmação;
- recuperação de senha.

### 8. Redirecionamentos

O `.htaccess` atual contém redirecionamentos 301 para URLs antigas.

Esses redirecionamentos precisam ser configurados na Base44 antes do lançamento.

Exemplos:

- `/telhas/` para `/produtos/telhas-e-coberturas/`;
- `/vergalhao/` para `/produtos/vergalhoes/`;
- `/orcamento/` para `/contato/`.

O documento `docs/MIGRACAO.md` contém a lista atual.

Não é recomendado redirecionar todas as páginas antigas para a página inicial, pois isso prejudica SEO e experiência do usuário.

### 9. Domínio e DNS

O domínio atual será conectado à Base44.

Antes da troca:

1. confirmar quem administra o DNS;
2. registrar os valores atuais;
3. preparar os registros exigidos pela Base44;
4. manter o DNS antigo como contingência;
5. testar o domínio em ambiente de homologação;
6. alterar o DNS em horário de baixo tráfego;
7. acompanhar a propagação;
8. validar HTTPS;
9. validar e-mail;
10. validar redirecionamentos.

A Base44 oferece domínio próprio com SSL gerenciado, mas o plano contratado precisa permitir essa funcionalidade.

### 10. SEO e análise

Devem ser preservados:

- títulos;
- descrições;
- URLs;
- sitemap;
- robots.txt;
- imagens sociais;
- dados estruturados;
- links internos;
- redirecionamentos;
- acessibilidade;
- desempenho.

Os identificadores de GA4/GTM ainda precisam ser definidos conforme `docs/PENDENCIAS.md`.

---

## Arquitetura proposta na Base44

```text
Usuário
   |
   | HTTPS
   v
Domínio grupoabr.com.br
   |
   v
Base44
   |
   +-- Frontend público
   |      |
   |      +-- Institucional
   |      +-- Produtos
   |      +-- Blog
   |      +-- Downloads
   |      +-- Formulários
   |
   +-- Autenticação
   |      |
   |      +-- Login
   |      +-- Cadastro
   |      +-- Confirmação
   |      +-- Recuperação de senha
   |
   +-- Permissões
   |      |
   |      +-- Público
   |      +-- Usuário interno
   |      +-- Gestor de vagas
   |      +-- Administrador
   |
   +-- Banco gerenciado
   |      |
   |      +-- Usuários
   |      +-- Vagas
   |      +-- Candidaturas
   |      +-- Conteúdo
   |
   +-- Armazenamento privado
   |      |
   |      +-- Currículos
   |      +-- Documentos
   |
   +-- Workflows e e-mails
   |
   +-- Monitoramento e logs
```

---

## Critérios de qualidade para a migração

### Funcionalidade

- todas as páginas públicas abertas;
- links internos funcionando;
- vagas públicas carregando;
- candidatura concluindo;
- currículo sendo recebido;
- protocolo exibido;
- login funcionando;
- confirmação de e-mail funcionando;
- aprovação de usuário funcionando;
- permissões respeitadas;
- vagas sendo criadas e encerradas;
- currículos acessíveis somente ao administrador.

### Segurança

- nenhuma credencial no código ou repositório;
- arquivos privados sem URL pública;
- permissões validadas no backend;
- usuário comum não acessa dados administrativos;
- usuário sem aprovação não entra;
- uploads validados;
- dados sensíveis não aparecem em logs;
- HTTPS ativo;
- backup disponível;
- acesso administrativo limitado.

### Performance

- imagens otimizadas;
- páginas rápidas;
- conteúdo carregado sem erros;
- uso correto de cache;
- ausência de scripts desnecessários;
- Core Web Vitals validado em produção.

### SEO

- URLs preservadas;
- redirecionamentos 301;
- sitemap atualizado;
- robots.txt correto;
- metadados presentes;
- imagens com texto alternativo;
- páginas importantes indexáveis;
- intranet não indexável.

### Operação

- administrador sabe como publicar vagas;
- RH sabe como revisar candidaturas;
- responsável sabe como recuperar dados;
- logs podem ser consultados;
- erros podem ser identificados;
- processo de backup está documentado;
- política de retenção foi definida.

---

## Plano recomendado de migração

### Etapa 1 — Segurança imediata

- rotacionar senha FTP;
- rotacionar senha do banco;
- trocar `app_key`;
- remover credenciais dos arquivos locais;
- revisar histórico do Git;
- manter backups protegidos.

### Etapa 2 — Inventário

- listar todas as páginas;
- listar todas as URLs;
- listar produtos;
- listar artigos;
- listar imagens;
- listar documentos;
- listar vagas existentes;
- listar candidaturas existentes;
- listar currículos existentes;
- listar usuários existentes;
- listar integrações externas.

### Etapa 3 — Preparação dos dados

- definir o novo modelo de entidades;
- preparar arquivos CSV ou JSON;
- validar registros;
- remover dados duplicados;
- separar dados públicos e privados;
- definir responsáveis por cada tipo de dado;
- definir retenção de candidaturas.

### Etapa 4 — Construção da Base44

- criar o projeto;
- definir identidade visual;
- criar páginas públicas;
- criar entidades;
- configurar permissões;
- configurar autenticação;
- criar funções de backend;
- configurar upload privado;
- configurar e-mails;
- configurar workflows;
- configurar monitoramento.

### Etapa 5 — Importação

- importar conteúdo público;
- importar produtos;
- importar artigos;
- importar vagas;
- importar candidaturas;
- importar currículos;
- importar usuários somente com o método seguro suportado pela Base44;
- não importar senhas antigas em texto simples.

### Etapa 6 — Homologação

- testar em ambiente separado;
- testar cada perfil;
- testar upload;
- testar download;
- testar e-mail;
- testar erros;
- testar mobile;
- testar SEO;
- testar acessibilidade;
- testar performance;
- comparar com o sistema atual.

### Etapa 7 — Publicação

- configurar domínio;
- configurar SSL;
- configurar redirecionamentos;
- publicar versão;
- validar todas as URLs;
- validar formulários;
- validar intranet;
- acompanhar logs;
- manter rollback disponível.

### Etapa 8 — Pós-migração

- confirmar recebimento de candidaturas;
- confirmar envio de e-mails;
- confirmar acesso administrativo;
- remover a hospedagem antiga somente após estabilização;
- manter backup por período definido;
- documentar operação;
- treinar RH e administradores.

---

## Estimativa de esforço

Os valores abaixo são uma referência inicial. A estimativa real depende da quantidade de conteúdo, da qualidade dos dados e da necessidade de ajustes de identidade visual.

| Módulo | Complexidade | Motivo |
|---|---|---|
| Páginas institucionais | Média | Existe conteúdo e estrutura, mas precisa ser recriado |
| Produtos | Média | Dados e imagens precisam ser organizados |
| Blog | Média | Muitos artigos e imagens precisam ser importados |
| SEO e redirects | Média | URLs antigas precisam ser preservadas |
| Autenticação | Alta | Fluxos, confirmação e recuperação precisam ser refeitos |
| Permissões | Alta | Diferentes perfis e dados privados |
| Vagas | Média | Modelo simples, mas exige regras públicas e internas |
| Candidaturas | Alta | Upload privado, validação e proteção contra abuso |
| Currículos | Alta | Segurança, armazenamento e acesso restrito |
| E-mail | Média | Configuração de domínio e templates |
| Migração de dados | Alta | Dados antigos precisam ser limpos e validados |
| DNS e publicação | Média | Necessita coordenação e validação |

---

## Principais riscos

### Risco 1 — Perda de URLs

Se as páginas forem criadas com URLs diferentes, o Google pode perder referências antigas e usuários podem encontrar erros 404.

**Controle:** mapa completo de URLs e redirecionamentos 301.

### Risco 2 — Vazamento de currículos

Uma configuração incorreta de armazenamento pode permitir acesso público aos documentos.

**Controle:** armazenamento privado, permissões explícitas e testes com usuário não administrador.

### Risco 3 — Permissões excessivas

Se as tabelas forem abertas demais, qualquer usuário autenticado pode consultar dados internos.

**Controle:** permissões mínimas necessárias e testes por perfil.

### Risco 4 — Perda de dados

Uma importação incorreta pode duplicar ou apagar registros.

**Controle:** backup, ambiente de teste, validação de quantidade e amostra dos dados.

### Risco 5 — Senhas antigas

Não é seguro migrar hashes de senha entre sistemas diferentes sem confirmar compatibilidade.

**Controle:** redefinir senha ou usar o fluxo oficial da Base44.

### Risco 6 — Falha de e-mail

A confirmação pode não chegar se o domínio não estiver configurado corretamente.

**Controle:** validar SPF, DKIM, DMARC e remetente conforme a documentação da plataforma.

### Risco 7 — Dependência da plataforma

Ao usar uma plataforma gerenciada, parte da infraestrutura fica fora do controle direto da empresa.

**Controle:** exportar dados periodicamente, manter documentação, revisar plano e definir processo de saída.

### Risco 8 — Migração sem homologação

Publicar diretamente pode interromper vagas, candidaturas ou acesso interno.

**Controle:** homologação completa antes do DNS apontar para a Base44.

---

## O que é necessário antes de iniciar

### Infraestrutura

- conta Base44;
- plano compatível com domínio próprio;
- domínio disponível;
- acesso ao DNS;
- acesso ao e-mail corporativo;
- acesso ao repositório;
- ambiente de homologação;
- estratégia de backup.

### Dados

- exportação do MySQL;
- lista de vagas;
- lista de candidaturas;
- lista de currículos;
- lista de usuários;
- arquivos do site;
- arquivos públicos;
- documentos oficiais;
- imagens autorizadas.

### Decisões do negócio

- quem será administrador;
- quem pode gerir vagas;
- quem pode consultar candidaturas;
- por quanto tempo guardar candidaturas;
- quando excluir currículos;
- qual domínio de e-mail será usado;
- qual política de privacidade será aplicada;
- quais dados podem ser publicados;
- quais URLs antigas precisam ser mantidas.

### Conhecimento técnico

Para uma migração segura, será necessário alguém capaz de:

- modelar dados;
- configurar autenticação;
- configurar permissões;
- criar funções de backend;
- importar dados;
- testar segurança;
- configurar domínio;
- validar SEO;
- acompanhar logs;
- executar rollback.

---

## Recomendação final

A migração para Base44 é viável e pode simplificar muito a operação futura, pois elimina a necessidade de manter PHP, MySQL, FTP e configuração manual de hospedagem separadamente.

O melhor caminho é:

1. manter o sistema atual como contingência;
2. corrigir imediatamente as credenciais expostas;
3. construir uma versão completa na Base44;
4. migrar e validar os dados;
5. homologar todos os fluxos;
6. configurar domínio e redirecionamentos;
7. publicar em horário controlado;
8. acompanhar o sistema por pelo menos uma semana;
9. desativar a infraestrutura antiga somente depois da estabilização.

O ponto mais crítico não é o frontend. O ponto mais crítico é garantir que a Base44 replique corretamente autenticação, permissões, armazenamento privado de currículos e retenção de dados pessoais.

---

## Glossário

| Termo | Explicação simples |
|---|---|
| Astro | Ferramenta que cria páginas web a partir de componentes e arquivos |
| Backend | Parte do sistema que processa regras, banco de dados e segurança |
| Frontend | Parte que aparece no navegador |
| API | Forma padronizada de comunicação entre frontend e backend |
| Banco de dados | Local organizado onde o sistema guarda informações |
| MySQL | Sistema de banco de dados usado hoje |
| PHP | Linguagem usada pelo backend atual |
| Node.js | Tecnologia usada no computador para gerar o site |
| Static site | Site composto por arquivos que não precisam de processamento no servidor |
| Entidade | Tabela lógica de dados na Base44 |
| Função de backend | Código executado no servidor da plataforma |
| Workflow | Processo automático com várias etapas |
| Autenticação | Processo de confirmar quem é o usuário |
| Autorização | Processo de decidir o que o usuário pode fazer |
| Permissão | Regra que libera ou bloqueia acesso |
| CSRF | Proteção contra ações feitas sem consentimento do usuário |
| Cookie | Pequeno dado enviado pelo navegador ao servidor |
| HttpOnly | Proteção que impede JavaScript de ler um cookie |
| SameSite | Regra que limita envio de cookies entre sites |
| MIME | Identificação do tipo real de um arquivo |
| 301 redirect | Redirecionamento permanente de uma URL antiga para uma nova |
| DNS | Sistema que conecta o domínio aos servidores |
| SSL/HTTPS | Comunicação criptografada entre navegador e servidor |
| SPF/DKIM/DMARC | Regras que ajudam a evitar fraude e melhorar entrega de e-mails |
| SEO | Técnicas para melhorar presença do site em buscadores |
| Core Web Vitals | Indicadores de velocidade e experiência da página |
| Rollback | Voltar para uma versão anterior quando algo dá errado |
| Homologação | Ambiente para testar antes da publicação |
| Backup | Cópia de segurança dos dados |
| LGPD | Lei brasileira sobre tratamento de dados pessoais |

---

## Fontes consultadas

- documentação oficial da Base44;
- documentação oficial do backend da Base44;
- documentação oficial do CLI da Base44;
- documentação oficial de dados, domínio, autenticação e permissões da Base44;
- arquivos do projeto Grupo ABR;
- `README.md`;
- `docs/CONFIGURACAO-RH.md`;
- `docs/MIGRACAO.md`;
- `docs/PENDENCIAS.md`;
- `docs/AUDITORIA.md`;
- `database/schema.sql`;
- `public/api.php`;
- `grupoabr-portal.example.php`;
- `.vscode/sftp.json`.
