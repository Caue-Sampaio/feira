// ── MENU MOBILE ──
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById("hamburger");
    const navMenu = document.getElementById("navMenu");

    if (hamburger && navMenu) {
        hamburger.addEventListener("click", function(e) {
            e.stopPropagation();
            hamburger.classList.toggle("active");
            navMenu.classList.toggle("active");
            
            // Previne scroll quando menu aberto
            if (navMenu.classList.contains("active")) {
                document.body.style.overflow = "hidden";
            } else {
                document.body.style.overflow = "";
            }
        });

        // Fecha menu ao clicar nos links
        document.querySelectorAll(".nav-link, .btn-nav").forEach(link => {
            link.addEventListener("click", () => {
                hamburger.classList.remove("active");
                navMenu.classList.remove("active");
                document.body.style.overflow = "";
            });
        });

        // Fecha menu ao clicar fora
        document.addEventListener("click", function(e) {
            if (navMenu.classList.contains("active") && 
                !navMenu.contains(e.target) && 
                !hamburger.contains(e.target)) {
                hamburger.classList.remove("active");
                navMenu.classList.remove("active");
                document.body.style.overflow = "";
            }
        });
    }

    // ── CHATBOT ──
    const chatbotBtn = document.getElementById('chatbotBtn');
    const chatbotPopup = document.getElementById('chatbotPopup');
    const closeChat = document.getElementById('closeChat');

    if (chatbotBtn && chatbotPopup && closeChat) {
        chatbotBtn.addEventListener('click', () => {
            if (chatbotPopup.style.display !== 'flex') {
                chatbotPopup.style.display = 'flex';
                setTimeout(() => chatbotPopup.classList.add('active'), 10);
            } else {
                chatbotPopup.classList.remove('active');
                setTimeout(() => chatbotPopup.style.display = 'none', 300);
            }
        });

        closeChat.addEventListener('click', () => {
            chatbotPopup.classList.remove('active');
            setTimeout(() => chatbotPopup.style.display = 'none', 300);
        });
    }

    // ── TYPEWRITER (Efeito de Digitação) ──
    // Incluímos os artigos "a" e "o" aqui para concordar perfeitamente com cada palavra!
    const words = ['a escola de amanhã', 'o futuro', 'a comunidade', 'o Ceará'];
    let wordIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const typewriter = document.getElementById('typewriter');
    
    if (typewriter) {
        // CORREÇÃO: Limpa o texto inicial do HTML para evitar duplicação
        typewriter.textContent = '';
        
        // Isso aqui já calcula o tamanho dinamicamente, então vai funcionar perfeitamente com os artigos inclusos.
        const maxWidth = Math.max(...words.map(w => w.length)) + 2;
        typewriter.style.maxWidth = `${maxWidth}ch`;
        
        function type() {
            const currentWord = words[wordIndex];
            
            if (isDeleting) {
                typewriter.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typewriter.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
            }
            
            let speed = isDeleting ? 40 : 80;
            
            if (!isDeleting && charIndex === currentWord.length) {
                speed = 1800;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                speed = 400;
            }
            
            setTimeout(type, speed);
        }
        
        // Inicia o efeito após 500ms (reduzido um pouco para começar mais rápido)
        setTimeout(type, 500);
    }

    // ── ANIMAÇÕES FADE-UP ──
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
            }
        });
    }, { threshold: 0.1, rootMargin: "0px 0px -40px 0px" });

    document.querySelectorAll(".fade-up").forEach(el => observer.observe(el));

    setTimeout(() => {
        document.querySelectorAll(".hero .fade-up").forEach(el => el.classList.add("visible"));
    }, 100);
});