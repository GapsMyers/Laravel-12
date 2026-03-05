<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - Mahasiswa Teknik Informatika PENS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Inter, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
            min-height: 100vh;
            color: #1e293b;
        }
        .navbar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
        }
        .navbar-content {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo { font-weight: 700; font-size: 1.25rem; color: #2563eb; }
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a { text-decoration: none; color: #64748b; font-weight: 500; transition: color 0.3s; }
        .nav-links a:hover { color: #2563eb; }
        .hero { padding: 8rem 2rem 4rem; max-width: 1100px; margin: 0 auto; }
        .hero-content { display: flex; align-items: center; gap: 4rem; flex-wrap: wrap; }
        .hero-text { flex: 1; min-width: 300px; }
        .greeting { color: #2563eb; font-weight: 600; margin-bottom: 0.5rem; }
        .hero-title { font-size: 2.75rem; font-weight: 700; line-height: 1.2; margin-bottom: 1rem; }
        .hero-subtitle { font-size: 1.1rem; color: #64748b; margin-bottom: 1.5rem; line-height: 1.7; }
        .highlight { color: #2563eb; }
        .hero-image { flex: 1; min-width: 260px; display: flex; justify-content: center; }
        .profile-img {
            width: 260px; height: 260px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 25px 50px -12px rgba(37,99,235,0.25);
        }
        .profile-img-inner {
            width: 240px; height: 240px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            font-size: 5rem;
        }
        .btn-group { display: flex; gap: 1rem; flex-wrap: wrap; }
        .btn {
            padding: 0.875rem 1.75rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            box-shadow: 0 4px 14px rgba(37,99,235,0.3);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(37,99,235,0.4); }
        .btn-secondary { background: white; color: #1e293b; border: 2px solid #e2e8f0; }
        .btn-secondary:hover { border-color: #2563eb; color: #2563eb; }
        .section { padding: 4rem 2rem; max-width: 1100px; margin: 0 auto; }
        .section-title { font-size: 1.875rem; font-weight: 700; text-align: center; margin-bottom: 0.75rem; }
        .section-subtitle { text-align: center; color: #64748b; margin-bottom: 2.5rem; }
        .card { background: white; border-radius: 1rem; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .about-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; }
        .about-item { display: flex; gap: 1rem; align-items: flex-start; }
        .about-icon {
            width: 44px; height: 44px;
            background: #eff6ff;
            border-radius: 0.75rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .about-item h3 { font-size: 0.95rem; font-weight: 600; margin-bottom: 0.25rem; }
        .about-item p { color: #64748b; font-size: 0.875rem; }
        .skills-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem; }
        .skill-card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .skill-card:hover { transform: translateY(-5px); }
        .skill-header { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; }
        .skill-icon { width: 42px; height: 42px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        .skill-icon.blue { background: #eff6ff; }
        .skill-icon.green { background: #f0fdf4; }
        .skill-icon.purple { background: #faf5ff; }
        .skill-icon.orange { background: #fff7ed; }
        .skill-card h3 { font-size: 1rem; font-weight: 600; }
        .skill-tags { display: flex; flex-wrap: wrap; gap: 0.5rem; }
        .skill-tag { background: #f1f5f9; color: #475569; padding: 0.35rem 0.75rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 500; }
        .projects-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        .project-card { background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .project-card:hover { transform: translateY(-5px); }
        .project-image { height: 160px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; }
        .project-content { padding: 1.25rem; }
        .project-content h3 { font-size: 1.05rem; font-weight: 600; margin-bottom: 0.5rem; }
        .project-content p { color: #64748b; font-size: 0.875rem; line-height: 1.6; margin-bottom: 0.75rem; }
        .project-tech { display: flex; flex-wrap: wrap; gap: 0.5rem; }
        .project-tech span { background: #eff6ff; color: #2563eb; padding: 0.25rem 0.65rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 500; }
        .contact-card { text-align: center; }
        .contact-links { display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; margin-top: 1.5rem; }
        .contact-link {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.875rem 1.25rem;
            background: #f8fafc;
            border-radius: 0.75rem;
            text-decoration: none;
            color: #1e293b;
            font-weight: 500;
            transition: all 0.3s;
        }
        .contact-link:hover { background: #2563eb; color: white; }
        .contact-link svg { width: 18px; height: 18px; }
        .footer { text-align: center; padding: 2rem; color: #64748b; font-size: 0.875rem; }
        @media (max-width: 768px) {
            .hero-title { font-size: 2rem; }
            .hero-content { flex-direction: column-reverse; text-align: center; }
            .btn-group { justify-content: center; }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <div class="logo">MyPortfolio</div>
            <ul class="nav-links">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#skills">Keahlian</a></li>
                <li><a href="#projects">Proyek</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </div>
    </nav>

    <section class="hero" id="home">
        <div class="hero-content">
            <div class="hero-text">
                <p class="greeting">Halo, Saya</p>
                <h1 class="hero-title">Mahasiswa <span class="highlight">Teknik Informatika</span></h1>
                <p class="hero-subtitle">
                    Mahasiswa aktif di <strong>Politeknik Elektronika Negeri Surabaya (PENS)</strong>. 
                    Passionate dalam pengembangan web, mobile, dan teknologi terkini.
                </p>
                <div class="btn-group">
                    <a href="#contact" class="btn btn-primary">Hubungi Saya</a>
                    <a href="#projects" class="btn btn-secondary">Lihat Proyek</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="profile-img">
                    <div class="profile-img-inner">
                        <img src="{{ asset('images/profile.jpg') }}" alt="Foto Profil" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="about">
        <h2 class="section-title">Tentang Saya</h2>
        <p class="section-subtitle">Mengenal lebih dekat tentang latar belakang saya</p>
        <div class="card">
            <div class="about-grid">
                <div class="about-item">
                    <div class="about-icon">🎓</div>
                    <div>
                        <h3>Pendidikan</h3>
                        <p>D3 Teknik Informatika - PENS</p>
                    </div>
                </div>
                <div class="about-item">
                    <div class="about-icon">📍</div>
                    <div>
                        <h3>Lokasi</h3>
                        <p>Surabaya, Jawa Timur</p>
                    </div>
                </div>
                <div class="about-item">
                    <div class="about-icon">💡</div>
                    <div>
                        <h3>Minat</h3>
                        <p>Web Development, Cloud Computing, Networking</p>
                    </div>
                </div>
                <div class="about-item">
                    <div class="about-icon">🎮</div>
                    <div>
                        <h3>Hobi</h3>
                        <p>Coding, Hiking, Gaming</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="skills">
        <h2 class="section-title">Keahlian</h2>
        <p class="section-subtitle">Teknologi dan tools yang saya kuasai</p>
        <div class="skills-grid">
            <div class="skill-card">
                <div class="skill-header">
                    <div class="skill-icon blue">💻</div>
                    <h3>Frontend Development</h3>
                </div>
                <div class="skill-tags">
                    <span class="skill-tag">HTML5</span>
                    <span class="skill-tag">CSS3</span>
                    <span class="skill-tag">JavaScript</span>
                    <span class="skill-tag">React</span>
                    <span class="skill-tag">Vue.js</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-header">
                    <div class="skill-icon green">⚙️</div>
                    <h3>Backend Development</h3>
                </div>
                <div class="skill-tags">
                    <span class="skill-tag">PHP</span>
                    <span class="skill-tag">Laravel</span>
                    <span class="skill-tag">GoLang</span>
                    <span class="skill-tag">MySQL</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-header">
                    <div class="skill-icon purple">📱</div>
                    <h3>Mobile Development</h3>
                </div>
                <div class="skill-tags">
                    <span class="skill-tag">Flutter</span>
                    <span class="skill-tag">Dart</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-header">
                    <div class="skill-icon orange">🛠️</div>
                    <h3>Tools</h3>
                </div>
                <div class="skill-tags">
                    <span class="skill-tag">Git</span>
                    <span class="skill-tag">GitHub</span>
                    <span class="skill-tag">VS Code</span>
                    <span class="skill-tag">Docker</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="projects">
        <h2 class="section-title">Proyek</h2>
        <p class="section-subtitle">Beberapa proyek yang telah saya kerjakan</p>
        <div class="projects-grid">
            <div class="project-card">
                <div class="project-image" style="background: linear-gradient(135deg, #2563eb, #7c3aed);">🛒</div>
                <div class="project-content">
                    <h3>E-Commerce Website</h3>
                    <p>Platform jual beli online dengan fitur keranjang belanja, manajemen produk, dan sistem pembayaran terintegrasi.</p>
                    <div class="project-tech">
                        <span>Laravel</span>
                        <span>MySQL</span>
                        <span>Tailwind</span>
                    </div>
                </div>
            </div>
            <div class="project-card">
                <div class="project-image" style="background: linear-gradient(135deg, #10b981, #059669);">🏘️</div>
                <div class="project-content">
                    <h3>Website Desa Kemendung</h3>
                    <p>Website profil Desa Kemendung, Lamongan dengan informasi desa, layanan administrasi, dan berita terkini.</p>
                    <div class="project-tech">
                        <span>PHP</span>
                        <span>Bootstrap</span>
                        <span>MySQL</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="contact">
        <h2 class="section-title">Hubungi Saya</h2>
        <p class="section-subtitle">Mari terhubung dan berdiskusi bersama</p>
        <div class="card contact-card">
            <p style="color: #64748b;">Saya selalu terbuka untuk peluang baru dan kolaborasi menarik.</p>
            <div class="contact-links">
                <a href="mailto:gavindwiaurora@it.student.pens.ac.id" class="contact-link">📧 Email</a>
                <a href="https://github.com/GapsMyers" target="_blank" class="contact-link">💻 GitHub</a>
                <a href="https://www.linkedin.com/in/gavin-dwi-aurora-putra-8a564736a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank" class="contact-link">💼 LinkedIn</a>
                <a href="https://www.instagram.com/gaps.js?igsh=MWJxcXB4YWcwcTJvcw==" target="_blank" class="contact-link">📷 Instagram</a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>© 2026 - Mahasiswa Teknik Informatika PENS. Built with Laravel.</p>
    </footer>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>
</body>
</html>
