<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voz Estudantil | Ceará</title>
    <meta name="description" content="Vote, proponha ideias e transforme sua escola. Plataforma estudantil do Ceará.">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>

<header>
    <div class="container-header">
        <nav>
            <a href="<?= BASE_URL ?>" class="logo">
                <div class="logo-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    </svg>
                </div>
                Voz Estudantil
                <span class="logo-tagline">Rede Estadual · Ceará</span>
            </a>

            <ul class="nav-menu" id="navMenu">
                <li><a href="#sobre" class="nav-link">Sobre</a></li>
                <li><a href="#funcionalidades" class="nav-link">Funcionalidades</a></li>
                <li><a href="#apoio" class="nav-link">Bem-Estar</a></li>
                <li><a href="<?= BASE_URL ?>views/login.php" class="btn-nav">Entrar →</a></li>
            </ul>

            <div class="hamburger" id="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    </div>
</header>

<main> <!-- Abre o conteúdo principal -->