<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$lock = $root.'/storage/app/install.lock';
$envPath = $root.'/.env';
$installed = is_file($lock);
$success = false;
$errors = [];
$outputs = [];

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$defaultUrl = $scheme.'://'.($_SERVER['HTTP_HOST'] ?? 'localhost');

$values = [
    'db_host' => $_POST['db_host'] ?? '',
    'db_port' => $_POST['db_port'] ?? '3306',
    'db_name' => $_POST['db_name'] ?? '',
    'db_user' => $_POST['db_user'] ?? '',
    'db_pass' => $_POST['db_pass'] ?? '',
    'app_url' => $_POST['app_url'] ?? $defaultUrl,
    'admin_email' => $_POST['admin_email'] ?? '',
];

function h(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function env_value(string $v): string
{
    if ($v === '') {
        return '';
    }
    if (preg_match('/^[A-Za-z0-9._:\/@+=,\-]+$/', $v)) {
        return $v;
    }
    return '"'.str_replace(['\\', '"', '$'], ['\\\\', '\\"', '\\$'], $v).'"';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$installed) {
    $host = trim($values['db_host']);
    $port = trim($values['db_port']) ?: '3306';
    $name = trim($values['db_name']);
    $user = trim($values['db_user']);
    $pass = (string) $values['db_pass'];
    $appUrl = rtrim(trim($values['app_url']), '/');
    $adminEmail = strtolower(trim($values['admin_email']));
    $adminPassword = (string) ($_POST['admin_password'] ?? '');
    $adminPasswordConfirm = (string) ($_POST['admin_password_confirmation'] ?? '');

    if ($host === '') { $errors[] = 'L’hôte MySQL est obligatoire.'; }
    if ($name === '') { $errors[] = 'Le nom de la base est obligatoire.'; }
    if ($user === '') { $errors[] = 'L’utilisateur MySQL est obligatoire.'; }
    if (!preg_match('#^https?://#i', $appUrl)) { $errors[] = 'L’URL du site doit commencer par http:// ou https://.'; }
    if (!ctype_digit($port)) { $errors[] = 'Le port MySQL est invalide.'; }
    if ($adminEmail === '' || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) { $errors[] = 'L’adresse email de l’administrateur est invalide.'; }
    if (strlen($adminPassword) < 10 || !preg_match('/[A-Za-z]/', $adminPassword) || !preg_match('/\d/', $adminPassword)) {
        $errors[] = 'Le mot de passe administrateur doit contenir au moins 10 caractères, avec des lettres et des chiffres.';
    }
    if ($adminPassword !== $adminPasswordConfirm) { $errors[] = 'La confirmation du mot de passe administrateur ne correspond pas.'; }

    if (!$errors) {
        try {
            $pdo = new PDO(
                sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name),
                $user,
                $pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 8]
            );
            $pdo = null;
        } catch (Throwable $e) {
            $errors[] = 'Connexion MySQL impossible : '.$e->getMessage();
        }
    }

    if (!$errors) {
        foreach (['storage/framework/views', 'storage/framework/sessions', 'storage/framework/cache/data', 'storage/logs', 'bootstrap/cache'] as $dir) {
            $path = $root.'/'.$dir;
            if (!is_dir($path)) {
                @mkdir($path, 0775, true);
            }
            if (!is_dir($path) || !is_writable($path)) {
                $errors[] = 'Le dossier '.$dir.' n’est pas accessible en écriture.';
            }
        }
    }

    if (!$errors) {
        $env = implode("\n", [
            'APP_NAME=MediRendezVous',
            'APP_ENV=production',
            'APP_KEY=base64:'.base64_encode(random_bytes(32)),
            'APP_DEBUG=false',
            'APP_URL='.env_value($appUrl),
            'APP_LOCALE=fr',
            'APP_FALLBACK_LOCALE=fr',
            'APP_FAKER_LOCALE=fr_FR',
            'APP_MAINTENANCE_DRIVER=file',
            'BCRYPT_ROUNDS=12',
            'LOG_CHANNEL=single',
            'LOG_LEVEL=warning',
            'DB_CONNECTION=mysql',
            'DB_HOST='.env_value($host),
            'DB_PORT='.env_value($port),
            'DB_DATABASE='.env_value($name),
            'DB_USERNAME='.env_value($user),
            'DB_PASSWORD='.env_value($pass),
            'SESSION_DRIVER=file',
            'SESSION_LIFETIME=120',
            'SESSION_ENCRYPT=true',
            'SESSION_SECURE_COOKIE=true',
            'SESSION_SAME_SITE=lax',
            'SESSION_PATH=/',
            'SESSION_DOMAIN=null',
            'BROADCAST_CONNECTION=log',
            'FILESYSTEM_DISK=local',
            'QUEUE_CONNECTION=sync',
            'CACHE_STORE=file',
            'MAIL_MAILER=log',
        ])."\n";

        if (@file_put_contents($envPath, $env) === false) {
            $errors[] = 'Impossible d’écrire le fichier .env à la racine du site.';
        } else {
            @chmod($envPath, 0644);
            try {
                require $root.'/vendor/autoload.php';
                /** @var \Illuminate\Foundation\Application $app */
                $app = require $root.'/bootstrap/app.php';
                $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
                $kernel->bootstrap();

                $out = '';

                $code = $kernel->call('migrate', ['--force' => true]);
                $out .= "Migration (code $code) :\n".$kernel->output()."\n";
                if ($code !== 0) {
                    throw new RuntimeException('La migration de la base a échoué.');
                }

                $code = $kernel->call('db:seed', ['--force' => true]);
                $out .= "Données de démonstration (code $code) :\n".$kernel->output()."\n";
                if ($code !== 0) {
                    throw new RuntimeException('L’insertion des données de démonstration a échoué.');
                }

                $admin = \App\Models\User::where('role', 'admin')->orderBy('id')->first();
                if (\App\Models\User::where('email', $adminEmail)->when($admin, fn ($q) => $q->where('id', '!=', $admin->id))->exists()) {
                    throw new RuntimeException('L’adresse email administrateur est déjà utilisée par un autre compte de démonstration. Choisissez une autre adresse.');
                }
                if ($admin) {
                    $admin->update(['name' => 'Administrateur', 'email' => $adminEmail, 'password' => \Illuminate\Support\Facades\Hash::make($adminPassword)]);
                } else {
                    \App\Models\User::create(['name' => 'Administrateur', 'email' => $adminEmail, 'password' => \Illuminate\Support\Facades\Hash::make($adminPassword), 'role' => 'admin']);
                }
                $out .= "Compte administrateur : ".$adminEmail."\n";

                $outputs[] = trim($out);
                @file_put_contents($lock, date('c')."\n");
                $success = true;
            } catch (Throwable $e) {
                $errors[] = 'Installation interrompue : '.$e->getMessage();
            }
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Installation MediRendezVous</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 32px 16px; background: #0A1120; color: #F4EEE2; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; font-size: 14px; line-height: 1.6; }
        .wrap { max-width: 620px; margin: 0 auto; }
        .card { background: #0F1A31; border: 1px solid rgba(244,238,226,.14); border-radius: 22px; padding: 28px; box-shadow: 0 30px 70px -40px rgba(0,0,0,.8); }
        .kicker { margin: 0 0 8px; font-size: 11px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: rgba(244,238,226,.55); }
        h1 { margin: 0 0 8px; font-size: 26px; letter-spacing: -.02em; color: #FBF7EF; }
        p { margin: 0 0 16px; color: rgba(244,238,226,.72); }
        label { display: block; margin: 14px 0 5px; font-size: 12.5px; font-weight: 600; color: #F4EEE2; }
        input { width: 100%; padding: 11px 12px; border-radius: 10px; border: 1px solid rgba(244,238,226,.2); background: #0A1120; color: #F4EEE2; font-size: 14px; }
        input:focus { outline: 2px solid #2563EB; outline-offset: 1px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .hint { margin: 4px 0 0; font-size: 12px; color: rgba(244,238,226,.5); }
        button { margin-top: 22px; width: 100%; padding: 13px 18px; border: 0; border-radius: 12px; background: #2563EB; color: #fff; font-size: 15px; font-weight: 600; cursor: pointer; }
        button:hover { background: #1D4FD7; }
        .errors { margin: 0 0 16px; padding: 12px 14px; border-radius: 12px; background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.4); color: #FCA5A5; }
        .errors ul { margin: 0; padding-left: 18px; }
        .ok { padding: 12px 14px; border-radius: 12px; background: rgba(16,185,129,.12); border: 1px solid rgba(16,185,129,.4); color: #6EE7B7; margin-bottom: 16px; }
        .btn-link { display: inline-flex; align-items: center; justify-content: center; margin-top: 8px; padding: 12px 22px; border-radius: 12px; background: #2563EB; color: #fff; font-weight: 600; text-decoration: none; }
        pre { margin: 16px 0 0; padding: 12px; max-height: 220px; overflow: auto; border-radius: 10px; background: #0A1120; border: 1px solid rgba(244,238,226,.12); font-size: 11.5px; color: rgba(244,238,226,.75); white-space: pre-wrap; }
        code { background: rgba(244,238,226,.1); padding: 1px 5px; border-radius: 4px; }
        strong { color: #FBF7EF; }
        @media (max-width: 520px) { .card { padding: 20px; } .row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <p class="kicker">MediRendezVous</p>
<?php if ($success): ?>
        <h1>Installation terminée</h1>
        <div class="ok">La base de données a été créée et votre compte administrateur est prêt.</div>
        <p><strong>Administrateur :</strong> <code><?= h($adminEmail) ?></code> avec le mot de passe que vous venez de choisir.</p>
        <p class="hint"><strong>Comptes de démonstration restants</strong> (médecins et patients, mot de passe : <code>Password123!</code>) : <code>medecin1@medirdv.test</code>, <code>patient1@medirdv.test</code>… Pour un site réel, changez leurs mots de passe ou supprimez-les avant d’encaisser des paiements.</p>
        <p class="hint">Pour recevoir les emails de confirmation dans Gmail : connectez-vous en administrateur, ouvrez <strong>Paramètres email</strong> et renseignez votre adresse Gmail + un mot de passe d’application Google (16 caractères). Pour les paiements par carte : ouvrez <strong>Paiements</strong> et saisissez vos accès marchand CMI.</p>
        <p class="hint">Sécurité : supprimez le fichier <code>public/install.php</code> une fois l’installation confirmée, et vérifiez que le SSL (https) est actif sur le domaine.</p>
        <a class="btn-link" href="<?= h($values['app_url']) ?>">Ouvrir le site</a>
        <?php foreach ($outputs as $o): ?><pre><?= h($o) ?></pre><?php endforeach; ?>
<?php elseif ($installed): ?>
        <h1>Déjà installé</h1>
        <p>L’application est déjà installée sur ce compte. Pour réinstaller, supprimez le fichier <code>storage/app/install.lock</code> puis rechargez cette page.</p>
        <a class="btn-link" href="/">Ouvrir le site</a>
<?php else: ?>
        <h1>Installer MediRendezVous</h1>
        <p>Créez d’abord une base de données MySQL dans le panneau InfinityFree, puis recopiez ici les informations affichées (hôte, nom de la base, utilisateur, mot de passe).</p>

        <?php if ($errors): ?>
            <div class="errors"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>

        <form method="post" action="">
            <label for="db_host">Hôte MySQL</label>
            <input id="db_host" name="db_host" type="text" value="<?= h($values['db_host']) ?>" placeholder="sqlXXX.infinityfree.com" required autocomplete="off">

            <div class="row">
                <div>
                    <label for="db_name">Nom de la base</label>
                    <input id="db_name" name="db_name" type="text" value="<?= h($values['db_name']) ?>" placeholder="if0_XXXXXXXX_medirdv" required autocomplete="off">
                </div>
                <div>
                    <label for="db_port">Port</label>
                    <input id="db_port" name="db_port" type="text" value="<?= h($values['db_port']) ?>" required>
                </div>
            </div>

            <label for="db_user">Utilisateur MySQL</label>
            <input id="db_user" name="db_user" type="text" value="<?= h($values['db_user']) ?>" placeholder="if0_XXXXXXXX" required autocomplete="off">

            <label for="db_pass">Mot de passe MySQL</label>
            <input id="db_pass" name="db_pass" type="text" value="<?= h($values['db_pass']) ?>" required autocomplete="off">
            <p class="hint">Astuce : le mot de passe est visible en clair dans le panneau InfinityFree ; recopiez-le tel quel.</p>

            <label for="app_url">URL du site</label>
            <input id="app_url" name="app_url" type="url" value="<?= h($values['app_url']) ?>" required>
            <p class="hint">Laissez l’adresse détectée automatiquement (avec https:// si le SSL est actif).</p>

            <label for="admin_email">Email de l’administrateur</label>
            <input id="admin_email" name="admin_email" type="email" value="<?= h($values['admin_email']) ?>" placeholder="vous@votresite.ma" required autocomplete="off">
            <p class="hint">Ce compte remplace l’administrateur de démonstration : utilisez une adresse réelle et un mot de passe fort.</p>

            <div class="row">
                <div>
                    <label for="admin_password">Mot de passe administrateur</label>
                    <input id="admin_password" name="admin_password" type="password" minlength="10" required autocomplete="new-password">
                </div>
                <div>
                    <label for="admin_password_confirmation">Confirmer</label>
                    <input id="admin_password_confirmation" name="admin_password_confirmation" type="password" minlength="10" required autocomplete="new-password">
                </div>
            </div>
            <p class="hint">10 caractères minimum, avec des lettres et des chiffres.</p>

            <button type="submit">Installer la base et démarrer</button>
        </form>
<?php endif; ?>
    </div>
</div>
</body>
</html>
