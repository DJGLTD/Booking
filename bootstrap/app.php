<?php
use Dotenv\Dotenv;

$vendorAutoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($vendorAutoload)) {
  require_once $vendorAutoload;
} else {
  require_once __DIR__ . '/support/autoload.php';
}

if (!class_exists(Dotenv::class)) {
  require_once __DIR__ . '/support/SimpleDotenv.php';
}

if (file_exists(__DIR__ . '/../.env')) {
  $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
  $dotenv->load();
}
session_name($_ENV['SESSION_NAME'] ?? 'bnb_sid');
session_start([
  'cookie_httponly' => true,
  'cookie_samesite' => 'Strict',
  'cookie_secure' => isset($_SERVER['HTTPS'])
]);

function env($key, $default=null){ return $_ENV[$key] ?? $default; }
function csrf_token(){
  if (empty($_SESSION['_csrf'])) { $_SESSION['_csrf'] = bin2hex(random_bytes(16)); }
  return $_SESSION['_csrf'];
}
function csrf_validate($token){
  return isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token ?? '');
}
function redirect($path){ header("Location: $path"); exit; }
function view($template, $data=[]){
  extract($data);
  include __DIR__ . '/../app/Views/layout/header.php';
  include __DIR__ . '/../app/Views/' . $template . '.php';
  include __DIR__ . '/../app/Views/layout/footer.php';
}


function app_config_get($key, $default=null){
  $file = __DIR__ . '/../storage/config.json';
  if (file_exists($file)){
    $cfg = json_decode(file_get_contents($file), true);
    if (is_array($cfg) && array_key_exists($key, $cfg)) return $cfg[$key];
  }
  return $default;
}
function app_name(){
  return app_config_get('APP_NAME', env('APP_NAME','Booking Portal'));
}


function db_pdo(){
  static $pdo=null;
  if ($pdo) return $pdo;
  $dsn = sprintf('%s:host=%s;port=%s;dbname=%s;charset=%s',
      getenv('DB_DRIVER') ?: 'mysql',
      getenv('DB_HOST') ?: 'localhost',
      getenv('DB_PORT') ?: '3306',
      getenv('DB_DATABASE') ?: 'bnb_portal',
      getenv('DB_CHARSET') ?: 'utf8mb4'
  );
  $pdo = new PDO($dsn, getenv('DB_USERNAME'), getenv('DB_PASSWORD'), [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
  return $pdo;
}

function current_org_flags(){
  if (empty($_SESSION['user']['organisation_id'])) return ['block_user_creation'=>0,'financial_stop'=>0,'is_disabled'=>0];
  $stmt = db_pdo()->prepare("SELECT block_user_creation, financial_stop, is_disabled FROM organisations WHERE id=?");
  $stmt->execute([ $_SESSION['user']['organisation_id'] ]);
  $row = $stmt->fetch();
  return $row ?: ['block_user_creation'=>0,'financial_stop'=>0,'is_disabled'=>0];
}
