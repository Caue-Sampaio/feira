<?php
/**
 * AuthController.php
 * Coloca em: controllers/AuthController.php
 */

session_start();
define('BASE_URL', '/Feira/Frontend/');

// Só aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

$matricula = trim($_POST['matricula'] ?? '');
$senha     = trim($_POST['senha']     ?? '');
$perfil    = $_POST['perfil'] ?? 'aluno'; // 'aluno' ou 'gestor'

// Validação básica
if (empty($matricula) || empty($senha)) {
    $_SESSION['login_erro'] = 'Preencha matrícula e senha.';
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

// -------------------------------------------------------
// CONEXÃO COM O BANCO
// Ajuste host/dbname/user/password conforme seu ambiente
// -------------------------------------------------------
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=voz_estudantil;charset=utf8mb4',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    $_SESSION['login_erro'] = 'Erro de conexão com o banco de dados.';
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

// -------------------------------------------------------
// BUSCA O USUÁRIO PELO PERFIL CORRETO
// Tabelas sugeridas: `alunos` e `gestores`
// Ambas devem ter: matricula, senha_hash, nome, escola_id
// -------------------------------------------------------
$tabela = ($perfil === 'gestor') ? 'gestores' : 'alunos';

$stmt = $pdo->prepare("SELECT * FROM {$tabela} WHERE matricula = ? LIMIT 1");
$stmt->execute([$matricula]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica senha com password_hash / password_verify
if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
    $_SESSION['login_erro'] = 'Matrícula ou senha incorretos.';
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

// -------------------------------------------------------
// LOGIN OK — salva sessão
// -------------------------------------------------------
session_regenerate_id(true); // previne session fixation

$_SESSION['usuario_id']    = $usuario['id'];
$_SESSION['usuario_nome']  = $usuario['nome'];
$_SESSION['usuario_perfil'] = $perfil;
$_SESSION['escola_id']     = $usuario['escola_id'] ?? null;

// Redireciona conforme perfil
if ($perfil === 'gestor') {
    header('Location: ' . BASE_URL . 'views/dashboard_gestor.php');
} else {
    header('Location: ' . BASE_URL . 'views/home.php');
}
exit;