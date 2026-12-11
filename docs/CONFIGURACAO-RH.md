# Portal de vagas e intranet na HostGator

O site público é estático e a API do portal é PHP, no mesmo domínio. Vagas, contas e candidaturas ficam em MySQL; os currículos ficam em uma pasta privada, fora de `public_html`. A hospedagem de produção não precisa executar Node.js.

## Requisitos

- PHP 8.1 ou superior, com PDO MySQL (`pdo_mysql`), `mbstring` e `fileinfo`;
- banco MySQL/MariaDB com suporte a InnoDB;
- envio de e-mail PHP habilitado para confirmação dos endereços corporativos;
- HTTPS ativo no domínio;
- pasta gravável fora da raiz pública para os currículos.

## Preparar a hospedagem

1. No cPanel, crie banco e usuário MySQL e conceda ao usuário todos os privilégios sobre esse banco.
2. Importe `database/schema.sql` pelo phpMyAdmin.
3. Copie `grupoabr-portal.example.php` para um arquivo chamado `grupoabr-portal.php` **um nível acima de `public_html`**. Preencha credenciais do banco, URL do site, e-mail remetente e gere um `app_key` aleatório com pelo menos 32 caracteres. Nunca publique nem versione o arquivo com credenciais.
   Use como `mail_from` um endereço remetente válido do domínio, configurado para envio na HostGator.
4. Crie, também fora de `public_html`, a pasta `private-curriculos` e garanta que o usuário PHP da hospedagem possa gravar nela. O caminho padrão configurado no exemplo corresponde a essa localização.
5. No cPanel, selecione PHP 8.1+ e confirme as extensões `pdo_mysql`, `mbstring` e `fileinfo`.
   Configure também `upload_max_filesize` para pelo menos `6M` e `post_max_size` para pelo menos `8M`, para que o limite de currículo de 5 MB funcione.
6. Gere o build e envie o conteúdo de `dist/` para `public_html`. Não envie o arquivo de configuração nem currículos para a pasta pública.
7. Confirme HTTPS e que `https://grupoabr.com.br/api.php?action=csrf` responde JSON.

## Primeiro acesso e permissões

1. Acesse `/intranet/` e cadastre o e-mail administrador configurado em `admin_email`.
2. Confirme o endereço pelo link enviado. O cadastro desse e-mail exato é ativado como administrador após a confirmação.
3. Outros endereços `@grupoabr.com.br` também precisam confirmar o e-mail e, depois, aguardam a aprovação do administrador.
4. Na intranet, o administrador pode aprovar/rejeitar contas e conceder ou retirar a permissão de gestão de vagas.
5. Contas aprovadas sem essa permissão não podem criar, editar, publicar ou encerrar vagas. Os dados e currículos de candidatos são visíveis somente ao administrador.

As senhas são armazenadas com `password_hash` do PHP e verificadas com `password_verify`; não são guardadas em texto nem criptografadas de forma reversível. Sessões usam cookie `HttpOnly`, `SameSite=Strict`, proteção CSRF e HTTPS.

## Vagas e candidaturas

- Visitantes consultam somente vagas publicadas e podem se candidatar a uma vaga ou ao banco de talentos.
- Usuários autorizados gerem rascunhos, publicação e encerramento na intranet.
- Encerrar uma vaga a retira do site sem apagar o histórico de candidaturas.
- O formulário aceita PDF, DOC, DOCX, TXT, JPG, JPEG, PNG e WEBP até 5 MB.
- O sistema valida extensão e tipo MIME, limita tentativas e gera protocolo de candidatura.
- Dados de candidatos ficam no banco; currículos recebem nomes aleatórios e não têm URL pública.
- A área de candidaturas e o download de currículos exigem sessão de administrador.

## Operação e cuidados

- `database/schema.sql` cria tabelas vazias; não importa automaticamente vagas, candidaturas ou currículos que estejam nas planilhas/pastas Google atuais. Exporte e migre o que precisar ser preservado antes de desativar esses recursos.
- Faça backup do banco e da pasta privada de currículos com controle de acesso.
- Nunca coloque `grupoabr-portal.php` ou `private-curriculos` dentro de `public_html`.
- A página `/intranet/` não é indexada, mas isso não substitui autenticação e autorização na API.
- Uma prévia hospedada apenas como site estático não executa PHP; a intranet e os formulários só funcionam no ambiente PHP configurado.
- Revise retenção e exclusão de candidaturas conforme as regras internas e a política de privacidade.
