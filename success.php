<?php
session_start();
$refNo = $_GET['refno'] ?? '';
$orderId = $_SESSION['order_id'] ?? '';
$logoData = isset($_SESSION['logo_data']) ? json_decode($_SESSION['logo_data'], true) : null;
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berjaya - LogoKilat</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .success-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .success-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-xl); padding: 48px; max-width: 600px; width: 100%; text-align: center; }
        .success-icon { width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; font-size: 48px; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(139, 92, 246, 0.4); } 50% { box-shadow: 0 0 0 20px rgba(139, 92, 246, 0); } }
        .success-card h1 { font-size: 28px; margin-bottom: 12px; }
        .success-card .subtitle { color: var(--text-secondary); margin-bottom: 32px; }
        .logo-show { background: white; border-radius: var(--radius-lg); padding: 32px; margin-bottom: 24px; display: flex; align-items: center; justify-content: center; gap: 16px; }
        .logo-show .icon { font-size: 48px; }
        .logo-show .name { font-size: 28px; font-weight: 700; }
        .download-btns { display: flex; gap: 12px; justify-content: center; margin-bottom: 24px; flex-wrap: wrap; }
        .download-btn { display: inline-flex; align-items: center; gap: 8px; padding: 14px 24px; background: var(--primary); color: white; border-radius: var(--radius-md); text-decoration: none; font-weight: 600; transition: var(--transition); border: none; cursor: pointer; font-family: inherit; font-size: 14px; }
        .download-btn:hover { transform: translateY(-2px); }
        .download-btn.secondary { background: rgba(255,255,255,0.1); border: 1px solid var(--border-color); }
        .order-info { background: rgba(0,0,0,0.2); border-radius: var(--radius-md); padding: 16px; text-align: left; }
        .order-info div { display: flex; justify-content: space-between; padding: 6px 0; color: var(--text-secondary); font-size: 13px; }
    </style>
</head>
<body>
    <div class="success-page">
        <div class="success-card">
            <div class="success-icon">⚡</div>
            <h1>Logo Anda Sedia! 🎉</h1>
            <p class="subtitle">Terima kasih! Logo profesional anda boleh dimuat turun sekarang.</p>
            
            <div class="logo-show" id="logoDisplay">
                <span class="icon"><?php echo htmlspecialchars($logoData['icon'] ?? '⭐'); ?></span>
                <span class="name" style="color: <?php echo htmlspecialchars($logoData['primary_color'] ?? '#8b5cf6'); ?>">
                    <?php echo htmlspecialchars($logoData['business_name'] ?? 'Logo Anda'); ?>
                </span>
            </div>
            
            <div class="download-btns">
                <button onclick="downloadPNG()" class="download-btn">📥 Muat Turun PNG</button>
                <button onclick="downloadSVG()" class="download-btn secondary">📄 Muat Turun SVG</button>
            </div>
            
            <div class="order-info">
                <div><span>No. Pesanan</span><span><?php echo htmlspecialchars($orderId); ?></span></div>
                <div><span>No. Rujukan</span><span><?php echo htmlspecialchars($refNo); ?></span></div>
                <div><span>Format</span><span>PNG + SVG</span></div>
                <div><span>Status</span><span style="color:var(--primary-light)">✓ Selesai</span></div>
            </div>
            <br>
            <a href="index.php" class="btn btn-secondary">← Cipta Logo Lain</a>
        </div>
    </div>
    <script>
        const logoData = <?php echo $logoData ? json_encode($logoData) : '{}'; ?>;
        
        function downloadPNG() {
            const canvas = document.createElement('canvas');
            canvas.width = 800;
            canvas.height = 400;
            const ctx = canvas.getContext('2d');
            
            // Background
            ctx.fillStyle = 'white';
            ctx.fillRect(0, 0, 800, 400);
            
            // Icon
            ctx.font = '120px Arial';
            ctx.textAlign = 'center';
            ctx.fillText(logoData.icon || '⭐', 250, 230);
            
            // Text
            ctx.font = 'bold 60px ' + (logoData.fontFamily || 'Arial');
            ctx.fillStyle = logoData.primary_color || '#8b5cf6';
            ctx.textAlign = 'left';
            ctx.fillText(logoData.business_name || 'Logo', 340, 200);
            
            // Tagline
            if (logoData.tagline) {
                ctx.font = '20px Arial';
                ctx.fillStyle = '#64748b';
                ctx.fillText(logoData.tagline.toUpperCase(), 340, 240);
            }
            
            // Download
            const link = document.createElement('a');
            link.download = 'logo_' + (logoData.business_name || 'design').replace(/\s+/g, '_') + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        }
        
        function downloadSVG() {
            const name = logoData.business_name || 'Logo';
            const icon = logoData.icon || '⭐';
            const color = logoData.primary_color || '#8b5cf6';
            const tagline = logoData.tagline || '';
            
            const svg = `<?xml version="1.0" encoding="UTF-8"?>
<svg width="800" height="400" xmlns="http://www.w3.org/2000/svg">
    <rect width="100%" height="100%" fill="white"/>
    <text x="250" y="230" font-size="120" text-anchor="middle">${icon}</text>
    <text x="340" y="200" font-size="60" font-weight="bold" fill="${color}">${name}</text>
    ${tagline ? `<text x="340" y="240" font-size="20" fill="#64748b">${tagline.toUpperCase()}</text>` : ''}
</svg>`;
            
            const blob = new Blob([svg], { type: 'image/svg+xml' });
            const link = document.createElement('a');
            link.download = 'logo_' + name.replace(/\s+/g, '_') + '.svg';
            link.href = URL.createObjectURL(blob);
            link.click();
        }
    </script>
</body>
</html>
