# Requisitos de hospedagem — Grupo ABR

Documento para a pessoa responsável por publicar o site e preparar o portal de vagas/intranet.

## 1. Hospedagem

- Apache com HTTPS ativo.
- PHP 8.1 ou superior; recomendado PHP 8.2 ou 8.3.
- Domínio apontado para a hospedagem.
- Possibilidade de configurar variáveis de ambiente ou arquivo de configuração fora da pasta pública.
- Acesso para configurar extensões PHP, limites de upload e permissões de pastas.

O site público é gerado em Astro e não precisa executar Node.js em produção. O portal de vagas e a intranet precisam de PHP.

## 2. Extensões PHP obrigatórias

Ativar:

- `pdo`
- `pdo_pgsql`
- `pgsql`
- `mbstring`
- `fileinfo`
- `openssl`
- `json`
- `session`
- `filter`

Configurar no `php.ini`:

```ini
upload_max_filesize = 6M
post_max_size = 8M
max_file_uploads = 10
session.cookie_httponly = 1
session.cookie_secure = 1
session.cookie_samesite = Strict
```

## 3. Banco Neon PostgreSQL

Configurar a variável de ambiente:

```env
DATABASE_URL=CONEXAO_DO_NEON
```

Usar a conexão pooled para as requisições normais da aplicação. A conexão direta deve ser reservada para migrations, backups e tarefas administrativas.

A conexão não deve ser colocada em código público, no `dist/`, no GitHub ou em arquivos acessíveis pelo navegador.

## 4. Adaptação do portal

O portal atual possui uma base PHP originalmente preparada para MySQL/MariaDB. Para usar Neon PostgreSQL, é necessário:

1. Alterar a conexão PDO para o driver PostgreSQL.
2. Atualizar o arquivo de configuração do portal.
3. Revisar tipos e sintaxe SQL incompatíveis com PostgreSQL.
4. Criar e executar o schema PostgreSQL no Neon.
5. Testar login, vagas, candidatura, upload e download protegido.

Apenas adicionar `DATABASE_URL` não é suficiente se o código ainda estiver usando `pdo_mysql` ou SQL específico de MySQL.

## 5. Publicação dos arquivos

Gerar o build localmente:

```bash
npm ci
npm run check
npm run build
```

Enviar somente o conteúdo interno de `dist/` para a raiz pública, normalmente:

```text
public_html/
```

Não publicar dentro de `public_html`:

- arquivo de configuração com senha do banco;
- variáveis de ambiente;
- currículos;
- backups;
- logs internos;
- arquivos administrativos.

## 6. Configuração privada do portal

Manter o arquivo de configuração fora da pasta pública, por exemplo:

```text
/home/usuario/grupoabr-portal.php
```

Criar a pasta privada para os currículos também fora da raiz pública:

```text
/home/usuario/private-curriculos/
```

Permissões recomendadas:

- arquivo de configuração: `600` ou `640`;
- pasta de currículos gravável pelo usuário do PHP;
- currículos sem URL pública;
- download somente por endpoint autenticado da intranet.

## 7. Segurança mínima

- HTTPS obrigatório.
- Senhas armazenadas com `password_hash` e verificadas com `password_verify`.
- Sessões com cookies `HttpOnly`, `Secure` e `SameSite=Strict`.
- Proteção CSRF nos formulários e ações administrativas.
- Limite de tentativas de login.
- Validação de extensão, MIME e tamanho dos currículos.
- Currículos com nomes aleatórios, sem exposição direta.
- Backup do banco e da pasta privada.
- Política de retenção e exclusão de candidaturas conforme a LGPD.

## 8. Testes obrigatórios após a publicação

Confirmar:

```text
https://grupoabr.com.br/
https://grupoabr.com.br/intranet/
https://grupoabr.com.br/api.php?action=csrf
```

Testar na prática:

- carregamento da home e das páginas internas;
- login e logout da intranet;
- criação, edição, publicação e encerramento de vaga;
- cadastro de candidato;
- upload de currículo;
- visualização da candidatura;
- download protegido do currículo;
- bloqueio de acesso sem autenticação;
- expiração e renovação de sessão;
- comportamento quando o banco estiver indisponível.

## 9. Credenciais existentes

Não reutilizar credenciais antigas encontradas em arquivos de configuração ou exemplos. Antes da publicação:

1. Revogar senhas que tenham sido expostas.
2. Criar novo usuário ou senha para o banco.
3. Configurar a nova conexão somente no ambiente privado da hospedagem.
4. Confirmar que nenhum segredo está versionado no Git.

## 10. Informações que o responsável pela hospedagem deve devolver

- versão do PHP;
- extensões PHP ativadas;
- caminho da raiz pública;
- caminho da configuração privada;
- caminho da pasta privada de currículos;
- confirmação de HTTPS;
- confirmação da variável `DATABASE_URL` configurada;
- resultado dos testes de login, candidatura e download;
- rotina de backup configurada.
