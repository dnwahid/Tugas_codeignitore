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
        .page-header h1 { font-size: 2.2rem; color: #111; font-weight: 700; line-height: 1.3; }
        
        .page-body { font-size: 1.05rem; color: #444; line-height: 1.8; }
        .page-body h2 { font-size: 1.4rem; color: #111; margin: 30px 0 15px 0; font-weight: 600; }
        .page-body p { margin-bottom: 20px; }
        .page-body ul { margin-bottom: 20px; padding-left: 25px; }
        .page-body li { margin-bottom: 10px; }
        
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
        .team-member { background: #fafafa; padding: 20px; border: 1px solid #eaeaea; border-radius: 4px; }
        .team-member h3 { font-size: 1rem; color: #111; margin-bottom: 5px; }
        .team-member p { font-size: 0.9rem; color: #666; margin: 0; }
        
        .back-link { display: inline-block; margin-top: 30px; color: #0056b3; text-decoration: none; font-weight: 500; }
        .back-link:hover { text-decoration: underline; }
        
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
                <li><a href="<?php echo base_url('blog/tentang'); ?>" class="active">Tentang</a></li>
                <li><a href="<?php echo base_url('blog/tambah'); ?>">Tambah Artikel</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="page-content">
            <div class="page-header">
                <h1>Tentang Website</h1>
            </div>

            <div class="page-body">
                <p>
                    MyBlog adalah platform blog personal sederhana yang dibangun dengan CodeIgniter 3. 
                    Website ini merupakan implementasi dari tugas mata kuliah pemrogaman web, dengan 
                    fokus pada penerapan arsitektur Model-View-Controller (MVC).
                </p>

                <h2>Tujuan Project</h2>
                <ul>
                    <li>Mendemonstrasikan pemahaman framework MVC.</li>
                    <li>Membangun antarmuka pengguna yang bersih dan mudah dibaca (Clean UI).</li>
                    <li>Mengelola data array statis di dalam controller sebagai simulasi database.</li>
                    <li>Mengimplementasikan sistem routing CodeIgniter.</li>
                </ul>

                <h2>Teknologi</h2>
                <ul>
                    <li><strong>Backend:</strong> PHP &amp; CodeIgniter 3</li>
                    <li><strong>Frontend:</strong> HTML5 &amp; CSS3 murni tanpa library eksternal</li>
                    <li><strong>Arsitektur:</strong> MVC Pattern</li>
                </ul>

                <h2>Informasi Project</h2>
                <div class="team-grid">
                    <div class="team-member">
                        <h3>Tugas Kuliah</h3>
                        <p>Pemrograman Web Framework</p>
                    </div>
                    <div class="team-member">
                        <h3>Tahun</h3>
                        <p>2026</p>
                    </div>
                </div>

                <a href="<?php echo base_url('blog'); ?>" class="back-link">&larr; Kembali ke halaman utama</a>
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
