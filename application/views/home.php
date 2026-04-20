<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #fafafa; color: #333; line-height: 1.6; }
        .container { max-width: 800px; margin: 0 auto; padding: 0 20px; }
        nav { background-color: #fff; border-bottom: 1px solid #eaeaea; padding: 15px 0; margin-bottom: 40px; }
        nav .container { display: flex; justify-content: space-between; align-items: center; }
        nav .brand { font-size: 1.25rem; font-weight: 600; color: #111; text-decoration: none; }
        nav ul { list-style: none; display: flex; gap: 20px; }
        nav a { text-decoration: none; color: #555; font-size: 0.95rem; }
        nav a:hover, nav a.active { color: #0056b3; }
        
        .header { margin-bottom: 40px; }
        .header h1 { font-size: 2.2rem; color: #111; margin-bottom: 10px; font-weight: 700; }
        .header p { color: #666; font-size: 1.1rem; }
        
        .articles-section { margin-bottom: 40px; }
        .articles-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #111; padding-bottom: 10px; margin-bottom: 25px; }
        .articles-header h2 { font-size: 1.5rem; color: #111; font-weight: 600; }
        .btn-tambah { display: inline-block; background: #111; color: #fff; padding: 6px 14px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; transition: background 0.2s; }
        .btn-tambah:hover { background: #333; }
        
        .article-card { background: #fff; padding: 25px; border: 1px solid #eaeaea; border-radius: 6px; margin-bottom: 25px; transition: box-shadow 0.2s; }
        .article-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .article-meta { font-size: 0.85rem; color: #888; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        .article-card h3 { font-size: 1.5rem; margin-bottom: 12px; font-weight: 600; }
        .article-card h3 a { color: #111; text-decoration: none; }
        .article-card h3 a:hover { color: #0056b3; }
        .article-card p { color: #555; margin-bottom: 15px; font-size: 1rem; }
        
        .read-more { color: #0056b3; text-decoration: none; font-weight: 500; font-size: 0.9rem; }
        .read-more:hover { text-decoration: underline; }
        
        footer { margin-top: 60px; padding: 30px 0; text-align: center; color: #888; font-size: 0.9rem; border-top: 1px solid #eaeaea; }
        
        @media (max-width: 768px) {
            nav .container { flex-direction: column; gap: 15px; }
            .header h1 { font-size: 1.8rem; }
            .articles-header { flex-direction: column; align-items: flex-start; gap: 10px; }
        }
    </style>
</head>
<body>
    <nav>
        <div class="container">
            <a href="<?php echo base_url('blog'); ?>" class="brand">MyBlog</a>
            <ul>
                <li><a href="<?php echo base_url('blog'); ?>" class="active">Home</a></li>
                <li><a href="<?php echo base_url('blog/tentang'); ?>">Tentang</a></li>
                <li><a href="<?php echo base_url('blog/tambah'); ?>">Tambah Artikel</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h1>Blog Personal</h1>
            <p>Catatan belajar CodeIgniter dan Web Development.</p>
        </div>

        <div class="articles-section">
            <div class="articles-header">
                <h2>Artikel Terbaru</h2>
                <a href="<?php echo base_url('blog/tambah'); ?>" class="btn-tambah">Tulis Artikel</a>
            </div>

            <?php if (!empty($articles)): ?>
                <?php foreach ($articles as $article): ?>
                    <div class="article-card">
                        <div class="article-meta">
                            Oleh <?php echo $article['penulis']; ?> &middot; <?php echo date('d M Y', strtotime($article['tanggal'])); ?>
                        </div>
                        <h3>
                            <a href="<?php echo base_url('blog/detail/' . $article['slug']); ?>">
                                <?php echo $article['judul']; ?>
                            </a>
                        </h3>
                        <p><?php echo substr($article['isi'], 0, 160) . '...'; ?></p>
                        <a href="<?php echo base_url('blog/detail/' . $article['slug']); ?>" class="read-more">
                            Baca selengkapnya
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #888; padding: 40px 0;">Belum ada artikel yang dipublikasikan.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <div class="container">
            &copy; 2026 MyBlog. Dibangun dengan CodeIgniter.
        </div>
    </footer>
</body>
</html>
