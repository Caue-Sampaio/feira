    </main> <!-- Fecha o conteúdo principal -->

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <span class="logo-f" style="font-weight:700; font-size: 1.2rem; display:block; margin-bottom:10px;">Voz Estudantil · CE</span>
                    <p>Plataforma oficial estudantil do Ceará.</p>
                </div>
                <div>
                    <h4>Links</h4>
                    <ul class="footer-links">
                        <li><a href="#">Sistema</a></li>
                        <li><a href="#">Urna</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Recursos</h4>
                    <ul class="footer-links">
                        <li><a href="#">LGPD</a></li>
                        <li><a href="#">Acessibilidade</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Projeto</h4>
                    <ul class="footer-links">
                        <li><a href="#sobre">Sobre</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>© 2026 Voz Estudantil CE</p>
            </div>
        </div>
    </footer>

    <!-- Scripts globais -->
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>

    <!-- VLibras -->
    <div vw class="enabled">
        <div vw-access-button class="active"></div>
        <div vw-plugin-wrapper>
            <div class="vw-plugin-top-wrapper"></div>
        </div>
    </div>
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script>
        new window.VLibras.Widget('https://vlibras.gov.br/app');
    </script>
</body>
</html>