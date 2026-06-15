<?php
// Define a URL base do projeto (ajuste conforme sua estrutura)
define('BASE_URL', '/Feira/Frontend/'); // Exemplo: se o projeto estiver em uma subpasta

// Inclui o header
require_once 'views/layouts/header.php';
?>

<!-- CONTEÚDO PRINCIPAL DA HOME -->
<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-left">
                <div class="hero-badge">Plataforma Ativa — Ceará 2026</div>
                <h1>
                    Sua voz transforma<br>
                    <span class="typewriter-container">
                        <em id="typewriter">a escola de amanhã</em>
                    </span>
                </h1>
                <p class="hero-desc">
                    Vote, proponha ideias e participe das decisões da sua escola.
                    Democracia estudantil simples, digital e acessível.
                </p>
                <div class="hero-actions">
                    <a href="<?= BASE_URL ?>views/urna.php" class="btn-hero-primary">Acessar Urna Digital</a>
                    <a href="<?= BASE_URL ?>views/propostas.php" class="btn-hero-secondary">Ver Propostas &rarr;</a>
                </div>
            </div>
            <div class="hero-visual">
                <img src="<?= BASE_URL ?>assets/img/meninofoco.png" alt="Estudante usando plataforma" class="hero-img">
            </div>
        </div>
    </div>
</section>

<div class="container stats-container">
    <div class="stats-bar">
        <div class="stats-bar-inner">
            <div class="stat-item">
                <div class="stat-number">184+</div>
                <div class="stat-label">Escolas</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">62k</div>
                <div class="stat-label">Estudantes</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3.400</div>
                <div class="stat-label">Propostas</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Satisfação</div>
            </div>
        </div>
    </div>
</div>

<section class="about" id="sobre">
    <div class="container">
        <div class="about-inner">
            <div class="about-left">
                <span class="about-label">Sobre o projeto</span>
                <h2>Uma ponte entre estudantes e decisões</h2>
                <p>O <strong>Voz Estudantil</strong> nasceu da necessidade de dar voz aos alunos da rede estadual do Ceará. Aqui, cada estudante pode propor mudanças, votar em pautas importantes e acompanhar o resultado em tempo real.</p>
                <p>A plataforma é gratuita, acessível e segue todas as normas de proteção de dados.</p>
                <div class="about-values">
                    <div class="value-item">
                        <svg class="value-wave" viewBox="0 0 200 30" preserveAspectRatio="none">
                            <path d="M0,15 C40,0 80,30 120,15 C160,0 200,30 200,15 L200,0 L0,0 Z" fill="#FFC805" opacity="0.25" />
                            <path d="M0,18 C30,8 60,24 100,18 C130,12 170,28 200,18 L200,0 L0,0 Z" fill="#FFC805" opacity="0.15" />
                        </svg>
                        <div class="value-icon">
                            <img src="<?= BASE_URL ?>assets/img/diplomado.png" alt="Protagonismo juvenil" class="value-icon-img">
                        </div>
                        <div><strong>Protagonismo juvenil</strong><span>Alunos participam das decisões reais da escola</span></div>
                    </div>
                    <div class="value-item">
                        <svg class="value-wave" viewBox="0 0 200 30" preserveAspectRatio="none">
                            <path d="M0,12 C50,22 100,5 150,18 C180,25 200,10 200,15 L200,0 L0,0 Z" fill="#008241" opacity="0.18" />
                        </svg>
                        <div class="value-icon">
                            <img src="<?= BASE_URL ?>assets/img/escudo.png" alt="Segurança e sigilo" class="value-icon-img">
                        </div>
                        <div><strong>Segurança e sigilo</strong><span>Denúncias anônimas e dados protegidos pela LGPD</span></div>
                    </div>
                    <div class="value-item">
                        <svg class="value-wave" viewBox="0 0 200 30" preserveAspectRatio="none">
                            <path d="M0,10 C35,25 70,8 110,20 C150,30 180,8 200,15 L200,0 L0,0 Z" fill="#86A7B2" opacity="0.2" />
                        </svg>
                        <div class="value-icon">
                            <img src="<?= BASE_URL ?>assets/img/acessibilidade.png" alt="Acessibilidade" class="value-icon-img">
                        </div>
                        <div><strong>Acessibilidade</strong><span>Compatível com VLibras, leitores de tela e alto contraste</span></div>
                    </div>
                </div>
            </div>
            <div class="about-right">
                <div class="about-card-destaque">
                    <div class="destaque-numero">+180</div>
                    <div class="destaque-texto">escolas estaduais conectadas em todo o Ceará</div>
                </div>
                <div class="about-mini-cards">
                    <div class="mini-card">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#008241" stroke-width="2">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                        </svg>
                        <strong>3.400+</strong>
                        <p>propostas enviadas</p>
                    </div>
                    <div class="mini-card">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#008241" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                        <strong>98%</strong>
                        <p>de aprovação</p>
                    </div>
                </div>
                <div class="about-visual">
                    <img src="<?= BASE_URL ?>assets/img/ilustracao.png" alt="Ilustração de estudante colaborativo" class="about-img">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features" id="funcionalidades">
    <div class="container">
        <h2 class="section-title">Funcionalidades</h2>
        <div class="features-grid">
            <div class="feature-card">
                <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="9 11 12 14 22 4"></polyline>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
                <h3>Urna Digital</h3>
                <p>Vote com segurança e rapidez.</p>
            </div>
            <div class="feature-card">
                <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                <h3>Propostas</h3>
                <p>Crie e apoie ideias para sua escola.</p>
            </div>
            <div class="feature-card">
                <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <h3>Denúncias</h3>
                <p>Relatos anônimos e protegidos.</p>
            </div>
            <div class="feature-card">
                <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <h3>Chatbot</h3>
                <p>Suporte 24h para dúvidas.</p>
            </div>
            <div class="feature-card">
                <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <h3>Acessibilidade</h3>
                <p>Inclusão para todos os estudantes.</p>
            </div>
            <div class="feature-card">
                <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                    <line x1="12" y1="18" x2="12.01" y2="18"></line>
                </svg>
                <h3>Mobile</h3>
                <p>Acesso rápido via celular.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section" id="apoio">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-text-content">
                <span class="cta-badge">Apoio Emocional</span>
                <h2 class="cta-title">Sua saúde mental importa</h2>
                <p class="cta-desc">Você não está sozinho. Acesse apoio gratuito, acolhimento especializado e orientação escolar diretamente pela plataforma, com total segurança.</p>
               <ul class="cta-benefits">
    <li><i class="fa-solid fa-heart"></i> Escuta acolhedora</li>
    <li><i class="fa-solid fa-user-group"></i> Apoio psicológico e pedagógico</li>
    <li><i class="fa-solid fa-seedling"></i> Promoção do bem-estar estudantil</li>
</ul>
               <div class="cta-actions">
    <a href="<?= BASE_URL ?>views/bem_estar.php"
       class="btn-cta-primary">
       Procurar Apoio
    </a>
</div>
                <br>
                <div class="cvv-box">
                    <div class="cvv-icon"><i class="fa-solid fa-phone-volume"></i></div>
                    <div class="cvv-text">
                        <strong>Precisa de apoio agora? Ligue 188</strong>
                        <span>CVV - Apoio emocional 24h gratuito</span>
                    </div>
                </div>
            </div>
            <div class="cta-image-content">
                <div class="cta-image-wrapper">
                    <div class="cta-shape"></div>
                    <img src="<?= BASE_URL ?>assets/img/saude-mental.png" alt="Estudantes conversando e recebendo apoio" class="cta-img">
                    <div class="cta-floating-card">
                        <i class="fa-solid fa-headset"></i>
                        <div><strong>Apoio Constante</strong><span>Sempre aqui por você</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Widget chatbot (fora do main para posicionamento fixo, mas pode ficar aqui) -->
<div class="chatbot-widget" id="chatbotBtn">
    <img src="<?= BASE_URL ?>assets/img/corujaestudantil.png" alt="Assistente Coruja" class="chatbot-icon-img">
</div>
<div class="chatbot-popup" id="chatbotPopup">
    <div class="chatbot-header">
        <span>🦉 Assistente Coruja</span>
        <button id="closeChat" aria-label="Fechar chat">&times;</button>
    </div>
    <div class="chatbot-body">
        <p>Olá! Nosso chatbot inteligente ainda está em desenvolvimento. Em breve você poderá tirar todas as suas dúvidas por aqui!</p>
    </div>
</div>
<section class="denuncia-section" id="denuncia">
    <div class="container">
        <div class="denuncia-wrapper">

            <div class="denuncia-content">

                <span class="denuncia-subtitle">
                    Canal de acolhimento
                </span>

                <h2>
                    Sua voz merece ser
                    <span>ouvida</span>
                </h2>

                <p>
                    Bullying, discriminação, violência, assédio ou qualquer situação
                    que esteja afetando estudantes podem ser comunicados de forma
                    segura e confidencial. Nossa equipe fará o encaminhamento
                    adequado para cada caso.
                </p>

                <div class="denuncia-tags">
                    <span><i class="fa-solid fa-user-secret"></i> Anônimo</span>
                    <span><i class="fa-solid fa-shield-halved"></i> Protegido</span>
                    <span><i class="fa-solid fa-heart"></i> Acolhedor</span>
                </div>

                <a href="<?= BASE_URL ?>views/denuncia.php"
                   class="btn-denuncia">
                    Fazer denúncia
                </a>

            </div>

            <div class="denuncia-image">

                <div class="bg-word word1">EMPATIA</div>
                <div class="bg-word word2">RESPEITO</div>
                <div class="bg-word word3">ACOLHIMENTO</div>

                <img src="<?= BASE_URL ?>assets/img/estudante-denuncia.png"
                     alt="Estudante">

            </div>

        </div>
    </div>
</section>
<?php
// Inclui o footer
require_once 'views/layouts/footer.php';
?>