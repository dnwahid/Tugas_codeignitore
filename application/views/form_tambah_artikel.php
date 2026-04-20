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
        
        .page-content { background: #fff; padding: 40px; border: 1px solid #eaeaea; border-radius: 6px; }
        
        .page-header { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eaeaea; }
        .page-header h1 { font-size: 2.2rem; color: #111; font-weight: 700; line-height: 1.3; margin-bottom: 10px; }
        .page-header p { color: #666; font-size: 1.05rem; }
        
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; font-weight: 500; margin-bottom: 8px; color: #333; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 1rem; font-family: inherit; transition: border-color 0.2s; }
        .form-control:focus { outline: none; border-color: #0056b3; }
        textarea.form-control { resize: vertical; min-height: 150px; }
        
        .alert { background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 25px; border: 1px solid #f5c6cb; }
        
        .btn-submit { display: inline-block; background: #111; color: #fff; padding: 12px 24px; border: none; border-radius: 4px; font-size: 1rem; cursor: pointer; transition: background 0.2s; font-weight: 500; }
        .btn-submit:hover { background: #333; }
        
        footer { margin-top: 60px; padding: 30px 0; text-align: center; color: #888; font-size: 0.9rem; border-top: 1px solid #eaeaea; }
        
        @media (max-width: 768px) {
            .page-content { padding: 25px; }
            .page-header h1 { font-size: 1.8rem; }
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
                <li><a href="<?php echo base_url('blog/tambah'); ?>" class="active">Tambah Artikel</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="page-content">
            <div class="page-header">
                <h1>Tambah Artikel Baru</h1>
                <p>Silakan isi form di bawah ini untuk mempublikasikan tulisan Anda.</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo base_url('blog/simpan_artikel'); ?>" method="POST">
                <div class="form-group">
                    <label for="judul">Judul Artikel</label>
                    <input type="text" id="judul" name="judul" class="form-control" required placeholder="Masukkan judul yang menarik">
                </div>

                <div class="form-group">
                    <label for="penulis">Nama Penulis</label>
                    <input type="text" id="penulis" name="penulis" class="form-control" required placeholder="Masukkan nama Anda">
                </div>

                <div class="form-group">
                    <label for="isi">Isi Artikel</label>
                    <textarea id="isi" name="isi" class="form-control" required placeholder="Ketikkan isi artikel Anda di sini..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Publikasikan Artikel</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            &copy; 2026 MyBlog. Dibangun dengan CodeIgniter.
        </div>
    </footer>
</body>
</html>
