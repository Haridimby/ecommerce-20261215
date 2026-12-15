<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="Hexashop">
                    </a>
                    <ul class="nav">
                        <?php foreach ($categories as $categorie) { ?>
                            <li class="scroll-to-section">
                                <a href="/categorie/<?= $categorie['id'] ?>">
                                    <?= htmlspecialchars($categorie['nom']) ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                    <a class="menu-trigger" href="#"><span>Menu</span></a>
                </nav>
            </div>
        </div>
    </div>
</header>