<?php wp_head(); ?>

<header class="header">
    <div class="header__container">
        <nav class="header__navigation">
            <?php
                wp_nav_menu(array(
                        'theme_location' => 'header_menu',
                    'menu_class' => 'header__navigation-menu',
                    'container' => false,
                    'fallback_cb' => false,
                ));
            ?>
        </nav>
    </div>
</header>
