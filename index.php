<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LogoKilat - Jana logo profesional untuk perniagaan anda dalam 60 saat. Mampu milik, pantas, dan berkualiti.">
    <title>LogoKilat - Logo Profesional Dalam 60 Saat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">⚡ Logo<span>Kilat</span></a>
            <div class="nav-links">
                <a href="#how">Cara Guna</a>
                <a href="#pricing">Harga</a>
                <a href="#generator" class="btn btn-primary">Cipta Logo</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-bg"></div>
        <div class="container hero-content">
            <span class="badge">⚡ Jana Logo Dalam 60 Saat</span>
            <h1>Logo <span class="gradient-text">Profesional</span><br>Untuk Perniagaan Anda</h1>
            <p class="subtitle">Tidak perlu kemahiran design. Pilih industri, masukkan nama, dan dapatkan logo profesional dengan harga mampu milik.</p>
            <div class="hero-cta">
                <a href="#generator" class="btn btn-primary btn-large">
                    Cipta Logo Sekarang
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat"><span class="num">RM29</span><span>Sahaja</span></div>
                <div class="stat"><span class="num">60sec</span><span>Siap</span></div>
                <div class="stat"><span class="num">PNG+SVG</span><span>Format</span></div>
            </div>
        </div>
    </section>

    <section id="how" class="how">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">CARA GUNA</span>
                <h2>3 Langkah Mudah</h2>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-num">1</div>
                    <h3>Masukkan Maklumat</h3>
                    <p>Taipkan nama perniagaan dan pilih industri anda.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">2</div>
                    <h3>Pilih Gaya</h3>
                    <p>Pilih ikon, warna, dan fon yang sesuai dengan jenama anda.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">3</div>
                    <h3>Muat Turun</h3>
                    <p>Bayar dan muat turun logo dalam format PNG dan SVG.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="generator" class="generator">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">CIPTA LOGO</span>
                <h2>Reka Logo Anda</h2>
            </div>
            <div class="generator-container">
                <div class="generator-form">
                    <form id="logoForm">
                        <div class="form-section">
                            <h3><span class="num">1</span> Maklumat Perniagaan</h3>
                            <div class="form-group">
                                <label>Nama Perniagaan</label>
                                <input type="text" name="business_name" id="businessName" required placeholder="Contoh: Kedai Makan Ali" maxlength="30">
                            </div>
                            <div class="form-group">
                                <label>Tagline (pilihan)</label>
                                <input type="text" name="tagline" id="tagline" placeholder="Contoh: Sedap & Murah" maxlength="40">
                            </div>
                            <div class="form-group">
                                <label>Industri</label>
                                <select name="industry" id="industry">
                                    <option value="food">Makanan & Minuman</option>
                                    <option value="retail">Kedai & Runcit</option>
                                    <option value="tech">Teknologi</option>
                                    <option value="creative">Kreatif & Design</option>
                                    <option value="health">Kesihatan & Kecantikan</option>
                                    <option value="education">Pendidikan</option>
                                    <option value="construction">Pembinaan</option>
                                    <option value="automotive">Automotif</option>
                                    <option value="general">Umum</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><span class="num">2</span> Pilih Ikon</h3>
                            <div class="icons-grid" id="iconsGrid">
                                <div class="icon-option active" data-icon="🍽️">🍽️</div>
                                <div class="icon-option" data-icon="☕">☕</div>
                                <div class="icon-option" data-icon="🍜">🍜</div>
                                <div class="icon-option" data-icon="🍕">🍕</div>
                                <div class="icon-option" data-icon="🛒">🛒</div>
                                <div class="icon-option" data-icon="🏪">🏪</div>
                                <div class="icon-option" data-icon="💻">💻</div>
                                <div class="icon-option" data-icon="📱">📱</div>
                                <div class="icon-option" data-icon="🎨">🎨</div>
                                <div class="icon-option" data-icon="✂️">✂️</div>
                                <div class="icon-option" data-icon="💪">💪</div>
                                <div class="icon-option" data-icon="📚">📚</div>
                                <div class="icon-option" data-icon="🔧">🔧</div>
                                <div class="icon-option" data-icon="🚗">🚗</div>
                                <div class="icon-option" data-icon="⭐">⭐</div>
                                <div class="icon-option" data-icon="💎">💎</div>
                            </div>
                            <input type="hidden" name="icon" id="selectedIcon" value="🍽️">
                        </div>

                        <div class="form-section">
                            <h3><span class="num">3</span> Warna & Gaya</h3>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Warna Utama</label>
                                    <div class="color-picker">
                                        <input type="color" name="primary_color" id="primaryColor" value="#6366f1">
                                        <span id="colorHex">#6366f1</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Warna Latar</label>
                                    <select name="bg_color" id="bgColor">
                                        <option value="transparent">Transparent</option>
                                        <option value="white">Putih</option>
                                        <option value="light">Kelabu Muda</option>
                                        <option value="dark">Gelap</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Gaya Fon</label>
                                <div class="font-options" id="fontOptions">
                                    <div class="font-option active" data-font="modern">
                                        <span style="font-family: 'Arial', sans-serif; font-weight: 700;">Moden</span>
                                    </div>
                                    <div class="font-option" data-font="elegant">
                                        <span style="font-family: 'Georgia', serif;">Elegan</span>
                                    </div>
                                    <div class="font-option" data-font="bold">
                                        <span style="font-family: 'Impact', sans-serif;">Bold</span>
                                    </div>
                                    <div class="font-option" data-font="playful">
                                        <span style="font-family: 'Comic Sans MS', cursive;">Playful</span>
                                    </div>
                                </div>
                                <input type="hidden" name="font_style" id="selectedFont" value="modern">
                            </div>

                            <div class="form-group">
                                <label>Susun Atur</label>
                                <div class="layout-options" id="layoutOptions">
                                    <div class="layout-option active" data-layout="horizontal">
                                        <div class="layout-preview horizontal">
                                            <div class="l-icon"></div>
                                            <div class="l-text"></div>
                                        </div>
                                        <span>Mendatar</span>
                                    </div>
                                    <div class="layout-option" data-layout="stacked">
                                        <div class="layout-preview stacked">
                                            <div class="l-icon"></div>
                                            <div class="l-text"></div>
                                        </div>
                                        <span>Bertingkat</span>
                                    </div>
                                    <div class="layout-option" data-layout="icon-only">
                                        <div class="layout-preview icon-only">
                                            <div class="l-icon"></div>
                                        </div>
                                        <span>Ikon Sahaja</span>
                                    </div>
                                </div>
                                <input type="hidden" name="layout" id="selectedLayout" value="horizontal">
                            </div>
                        </div>

                        <input type="hidden" name="logo_data" id="logoDataField">
                    </form>
                </div>

                <div class="generator-preview">
                    <div class="preview-header">
                        <h4>Pratonton Logo</h4>
                        <button type="button" id="refreshBtn" class="btn btn-small">🔄</button>
                    </div>
                    <div class="preview-container" id="previewContainer">
                        <div id="logoPreview" class="logo-preview horizontal">
                            <div class="logo-icon">🍽️</div>
                            <div class="logo-text">
                                <div class="logo-name">Nama Bisnes</div>
                                <div class="logo-tagline">Tagline</div>
                            </div>
                        </div>
                    </div>
                    <div class="preview-variants">
                        <h5>Variasi:</h5>
                        <div class="variants-grid">
                            <div class="variant light" id="variantLight"></div>
                            <div class="variant dark" id="variantDark"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="pricing" class="pricing">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">HARGA</span>
                <h2>Harga Berpatutan</h2>
                <p>Jimat berbanding agensi design (RM300-5000)</p>
            </div>
            <div class="pricing-card">
                <div class="price-tag">
                    <span class="currency">RM</span>
                    <span class="amount">29</span>
                    <span class="period">sekali bayar</span>
                </div>
                <h3>Pakej Logo Lengkap</h3>
                <ul class="features-list">
                    <li>✓ Logo dalam format PNG (berkualiti tinggi)</li>
                    <li>✓ Logo dalam format SVG (boleh skala)</li>
                    <li>✓ Variasi warna (terang & gelap)</li>
                    <li>✓ Hak milik penuh</li>
                    <li>✓ Pratonton tanpa had sebelum beli</li>
                </ul>
                <form action="checkout.php" method="POST" id="checkoutForm">
                    <input type="hidden" name="amount" value="29">
                    <input type="hidden" name="logo_data" id="checkoutLogoData">
                    <button type="submit" class="btn btn-primary btn-large btn-full">
                        Beli Logo Sekarang
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>
                <p class="note">💳 Pembayaran selamat via ToyyibPay</p>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <span class="logo">⚡ LogoKilat</span>
                    <p>Logo profesional untuk setiap perniagaan Malaysia.</p>
                </div>
                <div class="footer-links">
                    <h4>Pautan</h4>
                    <a href="#how">Cara Guna</a>
                    <a href="#pricing">Harga</a>
                    <a href="#generator">Cipta Logo</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 LogoKilat. Hak cipta terpelihara.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
