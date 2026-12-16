<?php
require 'config.php';
require_login();

$title = 'Kategori Dokumen';
$active = 'categories';

// Mengambil data kategori dan jumlah dokumen
$rows = $pdo->query(
    'SELECT kategori, COUNT(*) jumlah
     FROM documents
     GROUP BY kategori
     ORDER BY kategori'
)->fetchAll();

require 'layout.php';
?>

<section class="panel">

    <div class="panel-head">
        <div>
            <h3>Kategori Arsip</h3>
            <p class="muted">
                Kategori terbentuk otomatis dari dokumen yang ditambahkan
            </p>
        </div>

        <?php if (is_admin()): ?>
            <a class="btn primary" href="add.php">
                ＋ Tambah Dokumen
            </a>
        <?php endif; ?>
    </div>

    <?php if (!$rows): ?>

        <div class="empty">
            <h3>Belum ada kategori</h3>
            <p>
                Tambahkan dokumen untuk mulai membuat kategori.
            </p>
        </div>

    <?php else: ?>

        <div class="category-grid">

            <?php foreach ($rows as $c): ?>

                <a
                    class="category-card"
                    href="documents.php?q=<?= urlencode($c['kategori']) ?>"
                >
                    <div class="cat-icon">▧</div>

                    <div>
                        <strong><?= h($c['kategori']) ?></strong>
                        <small><?= $c['jumlah'] ?> dokumen</small>
                    </div>

                    <span>›</span>
                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php require 'footer.php'; ?>
