<?php
define('BASE_URL', '/Feira/Frontend/');
require_once 'layouts/header.php';

// Captura mensagem de erro vinda da sessão (se houver)
session_start();
$erro = $_SESSION['login_erro'] ?? '';
unset($_SESSION['login_erro']);
?>

<section class="login-section">
    <div class="login-wrapper">

        <!-- LADO ESQUERDO — visual/branding -->
        <div class="login-left">
            <div class="login-badge">Ceará 2026 — Plataforma Ativa</div>
            <h2>Sua voz transforma <em>a escola</em></h2>
            <p>Vote, proponha ideias e participe das decisões. Democracia estudantil simples, digital e acessível.</p>
            <ul class="login-features">
                <li><span class="feat-dot"><i class="fa-solid fa-check"></i></span> Urna digital segura e anônima</li>
                <li><span class="feat-dot"><i class="fa-solid fa-check"></i></span> Propostas e votações em tempo real</li>
                <li><span class="feat-dot"><i class="fa-solid fa-check"></i></span> Denúncias confidenciais com LGPD</li>
                <li><span class="feat-dot"><i class="fa-solid fa-check"></i></span> Compatível com VLibras e leitores de tela</li>
            </ul>
        </div>

        <!-- LADO DIREITO — formulário -->
        <div class="login-right">
            <div class="login-logo">
                <div class="logo-circle"><i class="fa-solid fa-bullhorn"></i></div>
                <span class="logo-text"><span>Voz</span> Estudantil</span>
            </div>

            <h3>Bem-vindo de volta</h3>
            <p class="login-subtitle">Faça login para acessar a plataforma</p>

            <?php if ($erro): ?>
                <div class="login-erro">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <!-- Seletor de perfil -->
            <div class="role-group">
                <label>Entrar como</label>
                <div class="role-select">
                    <button type="button" class="role-btn active" data-role="aluno"
                            onclick="setRole(this)">
                        <i class="fa-solid fa-user-graduate"></i> Aluno
                    </button>
                    <button type="button" class="role-btn" data-role="gestor"
                            onclick="setRole(this)">
                        <i class="fa-solid fa-briefcase"></i> Gestor
                    </button>
                </div>
            </div>

            <form action="<?= BASE_URL ?>controllers/AuthController.php" method="POST" novalidate>
                <input type="hidden" name="perfil" id="inputPerfil" value="aluno">

                <div class="field-group">
                    <label for="matricula">Matrícula / Código</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-id-badge"></i>
                        <input type="text" id="matricula" name="matricula"
                               placeholder="Ex: 2026001234" required autocomplete="username">
                    </div>
                </div>

                <div class="field-group">
                    <label for="senha">Senha</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="senha" name="senha"
                               placeholder="Sua senha" required autocomplete="current-password">
                        <button type="button" class="toggle-senha" onclick="toggleSenha()"
                                aria-label="Mostrar ou ocultar senha">
                            <i class="fa-solid fa-eye" id="olhoIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="login-forgot">
                    <a href="<?= BASE_URL ?>views/recuperar_senha.php">Esqueci minha senha</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket"></i> Entrar
                </button>
            </form>

            <div class="login-divider"><span>ou</span></div>

            <a href="<?= BASE_URL ?>views/login_govbr.php" class="btn-gov">
                <span class="gov-dot"></span> Entrar com GOV.BR (SEDUC)
            </a>

            <p class="login-register">
                Ainda não tem acesso?
                <a href="<?= BASE_URL ?>views/cadastro.php">Solicitar cadastro</a>
            </p>
        </div>

    </div>
</section>

<style>
/* ===== SEÇÃO DE LOGIN ===== */
.login-section {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    background: var(--bg-light);
}

.login-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    max-width: 900px;
    width: 100%;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.08);
}

/* --- Lado esquerdo --- */
.login-left {
    background: var(--green-primary);
    padding: 56px 44px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.login-left::before {
    content: "";
    position: absolute;
    top: -70px; left: -70px;
    width: 220px; height: 220px;
    background: #fff;
    opacity: .06;
    border-radius: 50%;
}

.login-left::after {
    content: "";
    position: absolute;
    bottom: -80px; right: -80px;
    width: 280px; height: 280px;
    background: var(--yellow);
    opacity: .12;
    border-radius: 50%;
}

.login-badge {
    background: rgba(255,255,255,.15);
    color: #fff;
    font-size: .78rem;
    font-weight: 600;
    padding: 5px 14px;
    border-radius: 20px;
    display: inline-block;
    margin-bottom: 20px;
    width: fit-content;
    position: relative; z-index: 1;
}

.login-left h2 {
    font-size: clamp(1.6rem, 2.5vw, 2.2rem);
    font-weight: 700;
    color: #fff;
    line-height: 1.2;
    margin-bottom: 14px;
    position: relative; z-index: 1;
}

.login-left h2 em {
    color: var(--yellow);
    font-style: normal;
}

.login-left p {
    color: rgba(255,255,255,.85);
    font-size: .95rem;
    line-height: 1.7;
    margin-bottom: 28px;
    position: relative; z-index: 1;
}

.login-features {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 12px;
    position: relative; z-index: 1;
}

.login-features li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: .88rem;
    color: rgba(255,255,255,.9);
}

.feat-dot {
    width: 22px; height: 22px; min-width: 22px;
    background: rgba(255,200,5,.25);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
}

.feat-dot i { color: var(--yellow); font-size: 10px; }

/* --- Lado direito --- */
.login-right {
    background: var(--white);
    padding: 52px 44px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 28px;
}

.logo-circle {
    width: 38px; height: 38px;
    background: var(--green-primary);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
}

.logo-circle i { color: #fff; font-size: 16px; }

.logo-text {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--text-dark);
}

.logo-text span { color: var(--green-primary); }

.login-right h3 {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 4px;
}

.login-subtitle {
    font-size: .88rem;
    color: var(--text-light);
    margin-bottom: 24px;
}

/* Erro */
.login-erro {
    background: #fff0f0;
    border: 1px solid #ffc0c0;
    color: #c0392b;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: .88rem;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Seletor de perfil */
.role-group { margin-bottom: 18px; }
.role-group label {
    display: block;
    font-size: .82rem;
    font-weight: 600;
    color: var(--text-light);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: .04em;
}

.role-select {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}

.role-btn {
    padding: 9px 8px;
    border: 1.5px solid #dde5e0;
    border-radius: 8px;
    background: var(--bg-light);
    color: var(--text-light);
    font-family: 'Kanit', sans-serif;
    font-size: .85rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: var(--transition);
}

.role-btn:hover { border-color: var(--green-primary); color: var(--green-primary); }

.role-btn.active {
    background: var(--green-primary);
    color: #fff;
    border-color: var(--green-primary);
}

/* Campos */
.field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 16px;
}

.field-group label {
    font-size: .82rem;
    font-weight: 600;
    color: var(--text-light);
    text-transform: uppercase;
    letter-spacing: .04em;
}

.input-wrap { position: relative; }

.input-wrap > i:first-child {
    position: absolute;
    left: 12px; top: 50%;
    transform: translateY(-50%);
    color: var(--green-primary);
    font-size: 15px;
    pointer-events: none;
}

.input-wrap input {
    width: 100%;
    padding: 11px 40px 11px 36px;
    border: 1.5px solid #dde5e0;
    border-radius: 8px;
    font-family: 'Kanit', sans-serif;
    font-size: .92rem;
    color: var(--text-dark);
    background: var(--bg-light);
    transition: border-color .2s, box-shadow .2s;
    outline: none;
}

.input-wrap input:focus {
    border-color: var(--green-primary);
    box-shadow: 0 0 0 3px rgba(0,130,65,.1);
}

.toggle-senha {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    cursor: pointer;
    color: var(--text-light);
    font-size: 14px;
    padding: 0;
    transition: color .2s;
}

.toggle-senha:hover { color: var(--green-primary); }

.login-forgot {
    text-align: right;
    margin-bottom: 20px;
}

.login-forgot a {
    font-size: .82rem;
    color: var(--green-primary);
    text-decoration: none;
    font-weight: 600;
}

.login-forgot a:hover { text-decoration: underline; }

/* Botão principal */
.btn-login {
    width: 100%;
    padding: 13px;
    background: var(--green-primary);
    color: #fff;
    font-family: 'Kanit', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-login:hover {
    background: var(--green-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,130,65,.25);
}

/* Divider */
.login-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 18px 0;
    font-size: .78rem;
    color: var(--text-light);
}

.login-divider::before,
.login-divider::after {
    content: "";
    flex: 1;
    height: 1px;
    background: #e0e8e3;
}

/* Botão GOV.BR */
.btn-gov {
    width: 100%;
    padding: 11px;
    background: #fff;
    border: 1.5px solid #dde5e0;
    border-radius: 8px;
    font-family: 'Kanit', sans-serif;
    font-size: .88rem;
    font-weight: 600;
    color: var(--text-dark);
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: var(--transition);
    cursor: pointer;
}

.btn-gov:hover { border-color: var(--green-primary); }

.gov-dot {
    width: 10px; height: 10px;
    background: #009c3b;
    border-radius: 50%;
}

/* Link de cadastro */
.login-register {
    text-align: center;
    margin-top: 18px;
    font-size: .82rem;
    color: var(--text-light);
}

.login-register a {
    color: var(--green-primary);
    font-weight: 700;
    text-decoration: none;
}

/* ===== RESPONSIVO ===== */
@media (max-width: 768px) {
    .login-wrapper {
        grid-template-columns: 1fr;
    }

    .login-left { display: none; }

    .login-right {
        padding: 40px 28px;
    }
}

@media (max-width: 400px) {
    .login-right { padding: 32px 20px; }
}
</style>

<script>
function setRole(btn) {
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('inputPerfil').value = btn.dataset.role;

    const mat = document.getElementById('matricula');
    mat.placeholder = btn.dataset.role === 'gestor'
        ? 'Ex: SEDUC-2026-001'
        : 'Ex: 2026001234';
}

function toggleSenha() {
    const input = document.getElementById('senha');
    const icon  = document.getElementById('olhoIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

<?php require_once 'views/layouts/footer.php'; ?>