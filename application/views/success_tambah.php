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
        
        .page-content { background: #fff; padding: 40px; border: 1px solid #eaeaea; border-radius: 6px; text-align: center; }
        
        .alert-success { background-color: #d4edda; color: #155724; padding: 20px; border-radius: 4px; border: 1px solid #c3e6cb; margin-bottom: 30px; }
        .alert-success h2 { margin-bottom: 10px; font-size: 1.5rem; }
        .alert-success p { font-size: 1.05rem; margin: 0; }
        
        .summary-box { text-align: left; background: #fafafa; padding: 25px; border: 1px solid #eaeaea; border-radius: 4px; margin-bottom: 30px; }
        .summary-box h3 { margin-bottom: 15px; font-size: 1.2rem; border-bottom: 1px solid #eaeaea; padding-bottom: 10px; }
        .summary-box p { margin-bottom: 10px; }
        .summary-box strong { font-weight: 600; color: #111; }
        
        .btn-home { display: inline-block; background: #111; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 4px; transition: background 0.2s; font-weight: 500; }
        .btn-home:hover { background: #333; }
        
        footer { margin-top: 60px; padding: 30px 0; text-align: center; color: #888; font-size: 0.9rem; border-top: 1px solid #eaeaea; }
        
        @media (max-width: 768px) {
            .page-content { padding: 25px; }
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
        <div class="page-content">
            <div class="alert-success">
                <h2>Berhasil!</h2>
                <p><?php echo $message; ?></p>
            </div>
            
            <div class="summary-box">
                <h3>Ringkasan Artikel:</h3>
                <p><strong>Judul:</strong> <?php echo $judul; ?></p>
                <p><strong>Penulis:</strong> <?php echo $penulis; ?></p>
                <p><strong>Isi Artikel:</strong></p>
                <p style="color: #666; font-size: 0.95rem; margin-top: 10px;"><?php echo nl2br(htmlspecialchars(substr($isi, 0, 200))); ?><?php echo strlen($isi) > 200 ? '...' : ''; ?></p>
            </div>

            <a href="<?php echo base_url('blog'); ?>" class="btn-home">Kembali ke Halaman Utama</a>
        </div>
    </div>

    <footer>
        <div class="container">
            &copy; 2026 MyBlog. Dibangun dengan CodeIgniter.
        </div>
    </footer>
</body>
</html>
