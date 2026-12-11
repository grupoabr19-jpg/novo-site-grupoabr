<?php
declare(strict_types=1);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');

$configPath = dirname(__DIR__) . '/grupoabr-portal.php';
if (!is_file($configPath)) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'O portal ainda não foi configurado.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$config = require $configPath;
if (!is_array($config)) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'A configuração do portal é inválida.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('grupoabr_portal');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

header('Content-Type: application/json; charset=utf-8');

final class PortalError extends RuntimeException
{
    public int $status;

    public function __construct(string $message, int $status = 400)
    {
        parent::__construct($message);
        $this->status = $status;
    }
}

function respond(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function requireMethod(string $method): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== $method) {
        header('Allow: ' . $method);
        throw new PortalError('Método não permitido.', 405);
    }
}

function body(): array
{
    if (isset($_POST) && $_POST !== []) {
        return $_POST;
    }
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        throw new PortalError('A solicitação contém dados inválidos.');
    }
    return $data;
}

function clean(mixed $value, int $max = 500): string
{
    if (!is_scalar($value)) {
        return '';
    }
    $text = trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string)$value) ?? '');
    return mb_substr($text, 0, $max, 'UTF-8');
}

function db(): PDO
{
    global $config;
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }
    $database = $config['database'] ?? [];
    foreach (['host', 'name', 'user', 'password'] as $key) {
        if (!isset($database[$key]) || !is_string($database[$key])) {
            throw new PortalError('A conexão com o banco de dados não está configurada.', 503);
        }
    }
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $database['host'],
        $database['name']
    );
    try {
        $connection = new PDO($dsn, $database['user'], $database['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $connection->exec("SET time_zone = '+00:00'");
    } catch (PDOException $error) {
        error_log('Falha ao conectar ao banco do portal: ' . $error->getMessage());
        throw new PortalError('Não foi possível conectar ao banco de dados.', 503);
    }
    return $connection;
}

function requireCsrf(): void
{
    $provided = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $expected = $_SESSION['csrf'] ?? '';
    if (!is_string($provided) || !is_string($expected) || $expected === '' || !hash_equals($expected, $provided)) {
        throw new PortalError('A sessão expirou. Atualize a página e tente novamente.', 419);
    }
}

function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $query = db()->prepare(
        "SELECT id, email, name, role, can_manage_jobs, status
         FROM users WHERE id = :id LIMIT 1"
    );
    $query->execute(['id' => (int)$_SESSION['user_id']]);
    $user = $query->fetch();
    if (!$user || $user['status'] !== 'approved') {
        $_SESSION = [];
        session_regenerate_id(true);
        return null;
    }
    $user['id'] = (int)$user['id'];
    $user['can_manage_jobs'] = (bool)$user['can_manage_jobs'];
    $user['is_admin'] = $user['role'] === 'admin';
    return $user;
}

function requireUser(): array
{
    $user = currentUser();
    if (!$user) {
        throw new PortalError('Entre na intranet para continuar.', 401);
    }
    return $user;
}

function requireAdmin(): array
{
    $user = requireUser();
    if (!$user['is_admin']) {
        throw new PortalError('Apenas o administrador pode executar esta ação.', 403);
    }
    return $user;
}

function requireJobManager(): array
{
    $user = requireUser();
    if (!$user['is_admin'] && !$user['can_manage_jobs']) {
        throw new PortalError('Você não tem permissão para gerir vagas.', 403);
    }
    return $user;
}

function emailIsCorporate(string $email): bool
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $at = strrpos($email, '@');
    return $at !== false && strtolower(substr($email, $at + 1)) === 'grupoabr.com.br';
}

function sendVerification(string $email, string $name, string $token): void
{
    global $config;
    $siteUrl = rtrim((string)($config['site_url'] ?? ''), '/');
    $from = clean($config['mail_from'] ?? '', 254);
    if (!filter_var($from, FILTER_VALIDATE_EMAIL) || !str_ends_with(strtolower($from), '@grupoabr.com.br') || $siteUrl === '') {
        throw new PortalError('O envio de confirmação ainda não foi configurado. Fale com o administrador.', 503);
    }
    $url = $siteUrl . '/api.php?action=verify&token=' . rawurlencode($token);
    $subject = 'Confirme seu acesso à intranet Grupo ABR';
    $message = "Olá, {$name}.\n\nConfirme seu endereço de e-mail corporativo acessando o link abaixo. O link expira em 24 horas.\n\n{$url}\n\nSe você não solicitou este cadastro, ignore esta mensagem.";
    $headers = [
        'From: Grupo ABR <' . $from . '>',
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . PHP_VERSION,
    ];
    if (!mail($email, '=?UTF-8?B?' . base64_encode($subject) . '?=', $message, implode("\r\n", $headers))) {
        throw new PortalError('Não foi possível enviar o e-mail de confirmação. Tente novamente mais tarde.', 503);
    }
}

function listValues(mixed $value, int $limit = 20): array
{
    if (is_array($value)) {
        $items = $value;
    } else {
        $items = preg_split('/\r\n|\r|\n|\|/', (string)$value) ?: [];
    }
    $result = [];
    foreach ($items as $item) {
        $cleaned = clean($item, 220);
        if ($cleaned !== '') {
            $result[] = $cleaned;
        }
        if (count($result) >= $limit) {
            break;
        }
    }
    return $result;
}

function enforceRateLimit(string $category, string $target, int $targetLimit, int $sourceLimit, int $windowSeconds): void
{
    global $config;
    $secret = (string)($config['app_key'] ?? '');
    if (strlen($secret) < 32) {
        throw new PortalError('A chave de segurança do portal não está configurada.', 503);
    }
    $targetHash = hash_hmac('sha256', $target, $secret);
    $sourceHash = hash_hmac('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? ''), $secret);
    $query = db()->prepare(
        'SELECT
           SUM(target_hash = :target_hash) AS target_count,
           SUM(source_hash = :source_hash) AS source_count
         FROM rate_events
         WHERE category = :category
           AND attempted_at > DATE_SUB(NOW(), INTERVAL ' . (int)$windowSeconds . ' SECOND)'
    );
    $query->execute([
        'target_hash' => $targetHash,
        'source_hash' => $sourceHash,
        'category' => $category,
    ]);
    $counts = $query->fetch() ?: [];
    if ((int)($counts['target_count'] ?? 0) >= $targetLimit || (int)($counts['source_count'] ?? 0) >= $sourceLimit) {
        throw new PortalError('Muitas solicitações. Aguarde um pouco e tente novamente.', 429);
    }
    db()->prepare(
        'INSERT INTO rate_events (category, target_hash, source_hash) VALUES (:category, :target, :source)'
    )->execute(['category' => $category, 'target' => $targetHash, 'source' => $sourceHash]);
    if (random_int(1, 100) === 1) {
        db()->exec('DELETE FROM rate_events WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 30 DAY)');
        db()->exec('DELETE FROM login_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 30 DAY)');
    }
}

function vacancyPayload(array $row): array
{
    return [
        'id' => (string)$row['id'],
        'title' => $row['title'],
        'area' => $row['area'],
        'location' => $row['location'],
        'type' => $row['employment_type'],
        'summary' => $row['summary'],
        'requirements' => json_decode($row['requirements_json'], true) ?: [],
        'responsibilities' => json_decode($row['responsibilities_json'], true) ?: [],
        'benefits' => json_decode($row['benefits_json'], true) ?: [],
        'status' => $row['status'],
    ];
}

function fetchVacancies(bool $publicOnly): array
{
    $sql = 'SELECT id, title, area, location, employment_type, summary, requirements_json, responsibilities_json, benefits_json, status FROM vacancies';
    if ($publicOnly) {
        $sql .= " WHERE status = 'published'";
    }
    $sql .= ' ORDER BY updated_at DESC, id DESC';
    $rows = db()->query($sql)->fetchAll();
    return array_map('vacancyPayload', $rows);
}

function validateUpload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
        throw new PortalError('Selecione um currículo válido para enviar.');
    }
    if ((int)$file['size'] <= 0 || (int)$file['size'] > 5 * 1024 * 1024) {
        throw new PortalError('O currículo deve ter no máximo 5 MB.');
    }
    $extension = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
    $allowed = [
        'pdf' => ['application/pdf'],
        'doc' => ['application/msword', 'application/x-ole-storage'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'txt' => ['text/plain'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
    ];
    if (!isset($allowed[$extension])) {
        throw new PortalError('Formato não permitido. Envie PDF, Word, TXT, JPG, PNG ou WEBP.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!is_string($mime) || !in_array($mime, $allowed[$extension], true)) {
        throw new PortalError('O conteúdo do arquivo não corresponde ao formato informado.');
    }
    $extension = $extension === 'jpeg' ? 'jpg' : $extension;
    return [$extension, $mime];
}

function resumeDirectory(): string
{
    global $config;
    $directory = (string)($config['resume_directory'] ?? (dirname(__DIR__) . '/private-curriculos'));
    $documentRoot = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $resolvedDirectory = realpath($directory);
    if ($documentRoot !== false && $resolvedDirectory !== false) {
        $publicPath = rtrim($documentRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if ($resolvedDirectory === $documentRoot || str_starts_with($resolvedDirectory . DIRECTORY_SEPARATOR, $publicPath)) {
            throw new PortalError('O armazenamento de currículos precisa ficar fora da pasta pública.', 503);
        }
    }
    return $directory;
}

function requirePostAndCsrf(): array
{
    requireMethod('POST');
    requireCsrf();
    return body();
}

try {
    $action = clean($_GET['action'] ?? '', 40);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($action === 'verify') {
        requireMethod('GET');
        $token = clean($_GET['token'] ?? '', 128);
        if ($token === '') {
            header('Location: /intranet/?verified=invalid', true, 303);
            exit;
        }
        $query = db()->prepare(
            "SELECT id, email, role FROM users
             WHERE verification_token_hash = :token
               AND verification_expires_at > NOW()
               AND status = 'pending_email'
             LIMIT 1"
        );
        $query->execute(['token' => hash('sha256', $token)]);
        $user = $query->fetch();
        if (!$user) {
            header('Location: /intranet/?verified=invalid', true, 303);
            exit;
        }
        $adminEmail = strtolower((string)($config['admin_email'] ?? ''));
        $isAdmin = strtolower($user['email']) === $adminEmail;
        $update = db()->prepare(
            "UPDATE users SET email_verified_at = NOW(), verification_token_hash = NULL,
             verification_expires_at = NULL, status = :status, role = :role,
             can_manage_jobs = :manager WHERE id = :id"
        );
        $update->execute([
            'status' => $isAdmin ? 'approved' : 'pending_approval',
            'role' => $isAdmin ? 'admin' : 'user',
            'manager' => $isAdmin ? 1 : 0,
            'id' => (int)$user['id'],
        ]);
        header('Location: /intranet/?verified=' . ($isAdmin ? 'admin' : 'pending'), true, 303);
        exit;
    }

    if ($action === 'csrf') {
        requireMethod('GET');
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        respond(['csrf' => $_SESSION['csrf']]);
    }

    if ($action === 'jobs') {
        requireMethod('GET');
        respond(['jobs' => fetchVacancies(true)]);
    }

    if ($action === 'session') {
        requireMethod('GET');
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        respond(['user' => currentUser(), 'csrf' => $_SESSION['csrf']]);
    }

    if ($action === 'apply') {
        requireMethod('POST');
        requireCsrf();
        if (clean($_POST['website'] ?? '', 100) !== '') {
            respond(['ok' => true, 'protocol' => '']);
        }
        $name = clean($_POST['nome'] ?? '', 120);
        $phone = clean($_POST['telefone'] ?? '', 30);
        $email = clean($_POST['email'] ?? '', 254);
        $city = clean($_POST['cidade'] ?? '', 100);
        $vacancyId = clean($_POST['vagaId'] ?? '', 20);
        if (mb_strlen($name, 'UTF-8') < 3 || strlen(preg_replace('/\D/', '', $phone) ?? '') < 10) {
            throw new PortalError('Revise seu nome e telefone.');
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new PortalError('Informe um endereço de e-mail válido.');
        }
        enforceRateLimit('application', 'all', 100, 5, 900);
        if (clean($_POST['consentimento'] ?? '', 10) !== 'sim') {
            throw new PortalError('É necessário autorizar o uso dos dados para recrutamento.');
        }
        [$extension, $mime] = validateUpload($_FILES['curriculo'] ?? []);

        $vacancy = null;
        if ($vacancyId !== '' && $vacancyId !== 'banco-de-talentos') {
            $query = db()->prepare("SELECT id, title FROM vacancies WHERE id = :id AND status = 'published' LIMIT 1");
            $query->execute(['id' => $vacancyId]);
            $vacancy = $query->fetch();
            if (!$vacancy) {
                throw new PortalError('A vaga selecionada não está mais disponível. Atualize a página e escolha outra.');
            }
        }

        $directory = resumeDirectory();
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new PortalError('O armazenamento privado de currículos não está disponível.', 503);
        }
        $directory = resumeDirectory();
        if (!is_writable($directory)) {
            throw new PortalError('O armazenamento privado de currículos não permite gravação.', 503);
        }

        $protocol = 'ABR-' . gmdate('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $storedName = bin2hex(random_bytes(24)) . '.' . $extension;
        $destination = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $storedName;
        if (!move_uploaded_file($_FILES['curriculo']['tmp_name'], $destination)) {
            throw new PortalError('Não foi possível armazenar o currículo. Tente novamente.', 503);
        }
        try {
            $insert = db()->prepare(
                'INSERT INTO applications
                 (protocol, vacancy_id, vacancy_title, name, phone, email, city, original_filename, stored_filename, mime_type, consented_at)
                 VALUES (:protocol, :vacancy_id, :vacancy_title, :name, :phone, :email, :city, :original_filename, :stored_filename, :mime_type, NOW())'
            );
            $insert->execute([
                'protocol' => $protocol,
                'vacancy_id' => $vacancy ? (int)$vacancy['id'] : null,
                'vacancy_title' => $vacancy ? $vacancy['title'] : 'Banco de talentos',
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'city' => $city,
                'original_filename' => clean($_FILES['curriculo']['name'] ?? '', 180),
                'stored_filename' => $storedName,
                'mime_type' => $mime,
            ]);
        } catch (Throwable $error) {
            if (is_file($destination)) {
                unlink($destination);
            }
            throw $error;
        }
        respond(['ok' => true, 'protocol' => $protocol], 201);
    }

    if ($action === 'register') {
        $data = requirePostAndCsrf();
        $name = clean($data['name'] ?? '', 120);
        $email = strtolower(clean($data['email'] ?? '', 254));
        $password = is_string($data['password'] ?? null) ? $data['password'] : '';
        if (mb_strlen($name, 'UTF-8') < 3 || !emailIsCorporate($email)) {
            throw new PortalError('Informe seu nome e um e-mail válido @grupoabr.com.br.');
        }
        if (strlen($password) < 12 || strlen($password) > 200) {
            throw new PortalError('A senha deve ter entre 12 e 200 caracteres.');
        }
        enforceRateLimit('registration', $email, 3, 8, 3600);
        $token = bin2hex(random_bytes(32));
        $adminEmail = strtolower((string)($config['admin_email'] ?? ''));
        if (!emailIsCorporate($adminEmail)) {
            throw new PortalError('O e-mail do administrador não está configurado corretamente.', 503);
        }
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $existing = db()->prepare('SELECT id, status FROM users WHERE email = :email LIMIT 1');
        $existing->execute(['email' => $email]);
        $existingUser = $existing->fetch();
        if ($existingUser && $existingUser['status'] !== 'pending_email') {
            throw new PortalError('Este e-mail já possui cadastro. Entre em contato com o administrador se precisar de ajuda.', 409);
        }
        try {
            if ($existingUser) {
                $insert = db()->prepare(
                    "UPDATE users SET name = :name, password_hash = :password, verification_token_hash = :token,
                     verification_expires_at = DATE_ADD(NOW(), INTERVAL 24 HOUR)
                     WHERE id = :id AND status = 'pending_email'"
                );
                $insert->execute([
                    'name' => $name,
                    'password' => $passwordHash,
                    'token' => hash('sha256', $token),
                    'id' => (int)$existingUser['id'],
                ]);
            } else {
                $insert = db()->prepare(
                    "INSERT INTO users (email, name, password_hash, status, verification_token_hash, verification_expires_at)
                     VALUES (:email, :name, :password, 'pending_email', :token, DATE_ADD(NOW(), INTERVAL 24 HOUR))"
                );
                $insert->execute([
                    'email' => $email,
                    'name' => $name,
                    'password' => $passwordHash,
                    'token' => hash('sha256', $token),
                ]);
            }
        } catch (PDOException $error) {
            if ($error->getCode() === '23000') {
                throw new PortalError('Não foi possível iniciar o cadastro. Tente novamente.', 409);
            }
            throw $error;
        }
        sendVerification($email, $name, $token);
        respond(['ok' => true, 'message' => 'Enviamos um link de confirmação para seu e-mail corporativo.']);
    }

    if ($action === 'login') {
        $data = requirePostAndCsrf();
        $email = strtolower(clean($data['email'] ?? '', 254));
        $password = is_string($data['password'] ?? null) ? $data['password'] : '';
        if (!emailIsCorporate($email) || $password === '') {
            throw new PortalError('E-mail ou senha inválidos.', 401);
        }
        $secret = (string)($config['app_key'] ?? '');
        if (strlen($secret) < 32) {
            throw new PortalError('A chave de segurança do portal não está configurada.', 503);
        }
        $emailHash = hash_hmac('sha256', $email, $secret);
        $ipHash = hash_hmac('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? ''), $secret);
        $attempts = db()->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE email_hash = :email AND ip_hash = :ip AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)'
        );
        $attempts->execute(['email' => $emailHash, 'ip' => $ipHash]);
        if ((int)$attempts->fetchColumn() >= 8) {
            throw new PortalError('Muitas tentativas de acesso. Aguarde 15 minutos e tente novamente.', 429);
        }
        $query = db()->prepare('SELECT id, password_hash, status FROM users WHERE email = :email LIMIT 1');
        $query->execute(['email' => $email]);
        $user = $query->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            db()->prepare('INSERT INTO login_attempts (email_hash, ip_hash) VALUES (:email, :ip)')
                ->execute(['email' => $emailHash, 'ip' => $ipHash]);
            throw new PortalError('E-mail ou senha inválidos.', 401);
        }
        if ($user['status'] === 'pending_email') {
            throw new PortalError('Confirme seu endereço pelo link enviado ao e-mail corporativo.', 403);
        }
        if ($user['status'] === 'pending_approval') {
            throw new PortalError('Seu cadastro ainda aguarda aprovação do administrador.', 403);
        }
        if ($user['status'] !== 'approved') {
            throw new PortalError('O acesso deste cadastro não está ativo. Entre em contato com o administrador.', 403);
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        respond(['user' => currentUser(), 'csrf' => $_SESSION['csrf']]);
    }

    if ($action === 'logout') {
        requirePostAndCsrf();
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        respond(['ok' => true]);
    }

    if ($action === 'users') {
        requireMethod('GET');
        requireAdmin();
        $rows = db()->query(
            "SELECT id, email, name, status, can_manage_jobs, created_at
             FROM users WHERE role <> 'admin' ORDER BY created_at DESC"
        )->fetchAll();
        respond(['users' => $rows]);
    }

    if ($action === 'approve-user') {
        $data = requirePostAndCsrf();
        requireAdmin();
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        $status = clean($data['status'] ?? '', 20);
        $canManage = !empty($data['can_manage_jobs']) ? 1 : 0;
        if (!$id || !in_array($status, ['approved', 'rejected', 'disabled'], true)) {
            throw new PortalError('Ação de aprovação inválida.');
        }
        $update = db()->prepare(
            "UPDATE users SET status = :status, can_manage_jobs = :manager
             WHERE id = :id AND role <> 'admin' AND email_verified_at IS NOT NULL"
        );
        $exists = db()->prepare(
            "SELECT id FROM users WHERE id = :id AND role <> 'admin' AND email_verified_at IS NOT NULL LIMIT 1"
        );
        $exists->execute(['id' => $id]);
        if (!$exists->fetch()) {
            throw new PortalError('Cadastro não encontrado ou ainda sem e-mail confirmado.', 404);
        }
        $update->execute(['status' => $status, 'manager' => $status === 'approved' ? $canManage : 0, 'id' => $id]);
        respond(['ok' => true]);
    }

    if ($action === 'vacancies') {
        requireMethod('GET');
        requireJobManager();
        respond(['jobs' => fetchVacancies(false)]);
    }

    if ($action === 'save-vacancy') {
        $data = requirePostAndCsrf();
        $user = requireJobManager();
        $id = null;
        if (isset($data['id']) && $data['id'] !== '') {
            $id = filter_var($data['id'], FILTER_VALIDATE_INT);
            if (!$id) {
                throw new PortalError('Identificador de vaga inválido.');
            }
        }
        $title = clean($data['title'] ?? '', 160);
        $area = clean($data['area'] ?? '', 100);
        $location = clean($data['location'] ?? '', 160);
        $type = clean($data['type'] ?? '', 100);
        $summary = clean($data['summary'] ?? '', 1000);
        $status = clean($data['status'] ?? 'draft', 20);
        if (mb_strlen($title, 'UTF-8') < 3 || $location === '' || mb_strlen($summary, 'UTF-8') < 10) {
            throw new PortalError('Preencha título, local e um resumo com pelo menos 10 caracteres.');
        }
        if (!in_array($status, ['draft', 'published', 'closed'], true)) {
            throw new PortalError('Status de vaga inválido.');
        }
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $title) ?: $title), '-'));
        $requirements = json_encode(listValues($data['requirements'] ?? ''), JSON_UNESCAPED_UNICODE);
        $responsibilities = json_encode(listValues($data['responsibilities'] ?? ''), JSON_UNESCAPED_UNICODE);
        $benefits = json_encode(listValues($data['benefits'] ?? ''), JSON_UNESCAPED_UNICODE);
        if ($id) {
            $existing = db()->prepare('SELECT id FROM vacancies WHERE id = :id');
            $existing->execute(['id' => $id]);
            if (!$existing->fetch()) {
                throw new PortalError('Vaga não encontrada.', 404);
            }
            $save = db()->prepare(
                'UPDATE vacancies SET title=:title, area=:area, location=:location, employment_type=:type,
                 summary=:summary, requirements_json=:requirements, responsibilities_json=:responsibilities,
                 benefits_json=:benefits, status=:status, updated_by=:user WHERE id=:id'
            );
            $save->execute([
                'title' => $title, 'area' => $area, 'location' => $location, 'type' => $type, 'summary' => $summary,
                'requirements' => $requirements, 'responsibilities' => $responsibilities, 'benefits' => $benefits,
                'status' => $status, 'user' => $user['id'], 'id' => $id,
            ]);
            respond(['ok' => true, 'id' => (string)$id]);
        }
        $slug = $slug !== '' ? $slug : 'vaga';
        $slug .= '-' . bin2hex(random_bytes(3));
        $save = db()->prepare(
            'INSERT INTO vacancies
             (slug, title, area, location, employment_type, summary, requirements_json, responsibilities_json, benefits_json, status, created_by, updated_by)
             VALUES (:slug, :title, :area, :location, :type, :summary, :requirements, :responsibilities, :benefits, :status, :created_by, :updated_by)'
        );
        $save->execute([
            'slug' => $slug, 'title' => $title, 'area' => $area, 'location' => $location, 'type' => $type,
            'summary' => $summary, 'requirements' => $requirements, 'responsibilities' => $responsibilities,
            'benefits' => $benefits, 'status' => $status, 'created_by' => $user['id'], 'updated_by' => $user['id'],
        ]);
        respond(['ok' => true, 'id' => (string)db()->lastInsertId()], 201);
    }

    if ($action === 'applications') {
        requireMethod('GET');
        requireAdmin();
        $rows = db()->query(
            'SELECT id, protocol, vacancy_title, name, phone, email, city, original_filename, received_at
             FROM applications ORDER BY received_at DESC LIMIT 500'
        )->fetchAll();
        respond(['applications' => $rows]);
    }

    if ($action === 'resume') {
        requireMethod('GET');
        requireAdmin();
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            throw new PortalError('Currículo não encontrado.', 404);
        }
        $query = db()->prepare('SELECT original_filename, stored_filename, mime_type FROM applications WHERE id = :id LIMIT 1');
        $query->execute(['id' => $id]);
        $resume = $query->fetch();
        if (!$resume || !preg_match('/^[a-f0-9]{48}\.[a-z0-9]{2,5}$/', $resume['stored_filename'])) {
            throw new PortalError('Currículo não encontrado.', 404);
        }
        $directory = resumeDirectory();
        $path = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $resume['stored_filename'];
        if (!is_file($path)) {
            throw new PortalError('O arquivo do currículo não está disponível.', 404);
        }
        header_remove('Content-Type');
        header('Content-Type: ' . $resume['mime_type']);
        header('Content-Disposition: attachment; filename="curriculo"; filename*=UTF-8\'\'' . rawurlencode($resume['original_filename']));
        header('Content-Length: ' . (string)filesize($path));
        readfile($path);
        exit;
    }

    throw new PortalError('Ação não encontrada.', 404);
} catch (PortalError $error) {
    respond(['error' => $error->getMessage()], $error->status);
} catch (Throwable $error) {
    error_log('Erro no portal Grupo ABR: ' . $error->getMessage());
    respond(['error' => 'Não foi possível concluir a solicitação. Tente novamente mais tarde.'], 500);
}
