</main>
<footer class="pied">
    <div class="conteneur pied-inner">
        <div class="pied-marque">
            <img src="<?= e($racine ?? '') ?>img/favicon.png" alt="" width="36" height="36">
            <div>
                <strong>Médiathèque IPNET</strong>
                <p>Institute of Technology · Lomé</p>
            </div>
        </div>
        <nav class="pied-liens">
            <a href="<?= e($racine ?? '') ?>index.php">Accueil</a>
            <a href="<?= e($racine ?? '') ?>catalogue.php">Catalogue</a>
            <a href="<?= e($racine ?? '') ?>login.php">Bibliothécaire</a>
        </nav>
        <p class="pied-copy">&copy; <?= date('Y') ?> IPNET · IT 231 Développement Web I · TP 3</p>
    </div>
</footer>
</body>
</html>
