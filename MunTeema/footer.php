<footer>
    <nav class="footer-nav">
        <?php
        wp_nav_menu([
                "menu" => "main-menu",
                "container" => false,
                "menu_class" => "footer-menu"
        ]);
        ?>
    </nav>

    <p>&copy; 2026 Anna</p>
</footer>

<div id="popup-overlay">
    <div id="popup-box">

        <button id="close-popup">✕</button>

        <h1>✨ GLAM SALE ✨</h1>

        <p class="popup-text">
            20% OFF ALL GEL SETS THIS WEEKEND
        </p>

        <div class="promo-code">
            USE CODE: NAILZZZ2000
        </div>

        <p class="small-text">
            Limited Y2K drop 💿💖
        </p>

    </div>
</div>

<?php wp_footer(); ?>
