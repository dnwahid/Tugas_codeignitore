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
        nav a:hover { color: #0056b3; }
        
        .content-wrapper { display: grid; grid-template-columns: 1fr 280px; gap: 40px; }
        
        .article-content { background: #fff; padding: 40px; border: 1px solid #eaeaea; border-radius: 6px; }
        .article-header { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eaeaea; }
        .article-header h1 { font-size: 2.2rem; color: #111; margin-bottom: 15px; font-weight: 700; line-height: 1.3; }
        .article-meta { color: #888; font-size: 0.9rem; }
        .article-meta strong { color: #555; font-weight: 500; }
        
        .article-body { font-size: 1.1rem; color: #444; line-height: 1.8; }
        .article-body p { margin-bottom: 20px; }
        
        .back-link { display: inline-block; margin-top: 30px; color: #0056b3; text-decoration: none; font-weight: 500; }
        .back-link:hover { text-decoration: underline; }
        
        .sidebar-box { background: #fff; padding: 25px; border: 1px solid #eaeaea; border-radius: 6px; margin-bottom: 25px; }
        .sidebar-box h3 { font-size: 1.1rem; color: #111; margin-bottom: 15px; font-weight: 600; border-bottom: 1px solid #eaeaea; padding-bottom: 10px; }
        .sidebar-box p { font-size: 0.95rem; color: #555; margin-bottom: 15px; line-height: 1.5; }
        
        .sidebar-articles { list-style: none; }
        .sidebar-articles li { margin-bottom: 12px; }
        .sidebar-articles li:last-child { margin-bottom: 0; }
        .sidebar-articles a { color: #0056b3; text-decoration: none; font-size: 0.95rem; line-height: 1.4; display: block; }
        .sidebar-articles a:hover { text-decoration: underline; }
        
        footer { margin-top: 60px; padding: 30px 0; text-align: center; color: #888; font-size: 0.9rem; border-top: 1px solid #eaeaea; }
        
        @media (max-width: 850px) {
            .content-wrapper { grid-template-columns: 1fr; }
            .article-content { padding: 25px; }
            .article-header h1 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
    <nav>
        <div class="container">
            <a href="<?php echo base_url('blog'); ?>" class="brand">MyBlog</a>
            <ul>
                <li><a href="<?php echo base_url('blog'); ?>">Home</a></li>
                <li><a href="<?php echo base_url('blog/tentang'); ?>">Tentang</a></li>
                <li><a href="<?php echo base_url('blog/tambah'); ?>">Tambah Artikel</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="content-wrapper">
            <div class="article-content">
                <div class="article-header">
                    <h1><?php echo $article['judul']; ?></h1>
                    <div class="article-meta">
                        Ditulis oleh <strong><?php echo $article['penulis']; ?></strong> &middot; <?php echo date('d F Y', strtotime($article['tanggal'])); ?>
                    </div>
                </div>

                <div class="article-body">
                    <?php echo nl2br(htmlspecialchars($article['isi'])); ?>
                </div>

                <a href="<?php echo base_url('blog'); ?>" class="back-link">&larr; Kembali ke halaman utama</a>
            </div>

            <div class="sidebar">
                <div class="sidebar-box">
                    <h3>Tentang Penulis</h3>
                    <p>Tulisan ini merupakan bagian dari tugas CodeIgniter yang mendemonstrasikan konsep MVC dalam pembuatan aplikasi web blog.</p>
                </div>

                <div class="sidebar-box">
                    <h3>Artikel Lainnya</h3>
                    <ul class="sidebar-articles">
                        <?php 
                        $count = 0;
                        foreach ($articles as $other_article): 
                            if ($other_article['id'] !== $article['id'] && $count < 5):
                        ?>
                            <li>
                                <a href="<?php echo base_url('blog/detail/' . $other_article['slug']); ?>">
                                    <?php echo $other_article['judul']; ?>
                                </a>
                            </li>
                        <?php 
                            $count++;
                            endif;
                        endforeach; 
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            &copy; 2026 MyBlog. Dibangun dengan CodeIgniter.
        </div>
    </footer>
</body>
</html>
