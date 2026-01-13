document.addEventListener('DOMContentLoaded', function () {
    initIconSelector();
    initFontSelector();
    initLayoutSelector();
    initColorPicker();
    initFormListeners();
    initCheckout();
    updatePreview();
});

function initIconSelector() {
    const grid = document.getElementById('iconsGrid');
    const hidden = document.getElementById('selectedIcon');

    grid.addEventListener('click', e => {
        const option = e.target.closest('.icon-option');
        if (!option) return;

        grid.querySelectorAll('.icon-option').forEach(o => o.classList.remove('active'));
        option.classList.add('active');
        hidden.value = option.dataset.icon;
        updatePreview();
    });
}

function initFontSelector() {
    const container = document.getElementById('fontOptions');
    const hidden = document.getElementById('selectedFont');

    container.addEventListener('click', e => {
        const option = e.target.closest('.font-option');
        if (!option) return;

        container.querySelectorAll('.font-option').forEach(o => o.classList.remove('active'));
        option.classList.add('active');
        hidden.value = option.dataset.font;
        updatePreview();
    });
}

function initLayoutSelector() {
    const container = document.getElementById('layoutOptions');
    const hidden = document.getElementById('selectedLayout');

    container.addEventListener('click', e => {
        const option = e.target.closest('.layout-option');
        if (!option) return;

        container.querySelectorAll('.layout-option').forEach(o => o.classList.remove('active'));
        option.classList.add('active');
        hidden.value = option.dataset.layout;
        updatePreview();
    });
}

function initColorPicker() {
    const colorInput = document.getElementById('primaryColor');
    const colorHex = document.getElementById('colorHex');

    colorInput.addEventListener('input', () => {
        colorHex.textContent = colorInput.value;
        updatePreview();
    });
}

function initFormListeners() {
    document.querySelectorAll('#logoForm input, #logoForm select').forEach(el => {
        el.addEventListener('input', debounce(updatePreview, 200));
    });
    document.getElementById('refreshBtn')?.addEventListener('click', updatePreview);
}

function updatePreview() {
    const form = document.getElementById('logoForm');
    const fd = new FormData(form);
    const data = Object.fromEntries(fd);

    const name = data.business_name || 'Nama Bisnes';
    const tagline = data.tagline || '';
    const icon = data.icon || '⭐';
    const color = data.primary_color || '#8b5cf6';
    const font = data.font_style || 'modern';
    const layout = data.layout || 'horizontal';
    const bg = data.bg_color || 'transparent';

    const fontFamilies = {
        modern: "'Space Grotesk', 'Arial', sans-serif",
        elegant: "'Georgia', serif",
        bold: "'Impact', 'Arial Black', sans-serif",
        playful: "'Comic Sans MS', cursive"
    };

    const preview = document.getElementById('logoPreview');
    preview.className = `logo-preview ${layout}`;

    preview.innerHTML = `
        <div class="logo-icon" style="color: ${color}">${icon}</div>
        <div class="logo-text">
            <div class="logo-name" style="font-family: ${fontFamilies[font]}; color: ${color}">${name}</div>
            ${tagline ? `<div class="logo-tagline">${tagline}</div>` : ''}
        </div>
    `;

    // Update container background
    const container = document.getElementById('previewContainer');
    switch (bg) {
        case 'white': container.style.background = 'white'; break;
        case 'light': container.style.background = '#f8fafc'; break;
        case 'dark': container.style.background = '#1e293b'; preview.querySelectorAll('.logo-name, .logo-tagline').forEach(el => el.style.color = el.classList.contains('logo-tagline') ? '#94a3b8' : 'white'); break;
        default: container.style.background = 'white';
    }

    // Update variants
    document.getElementById('variantLight').innerHTML = `<span style="font-size:20px">${icon}</span><span style="font-family:${fontFamilies[font]};font-weight:700;color:${color};margin-left:8px">${name}</span>`;
    document.getElementById('variantDark').innerHTML = `<span style="font-size:20px">${icon}</span><span style="font-family:${fontFamilies[font]};font-weight:700;color:white;margin-left:8px">${name}</span>`;

    // Store data for checkout
    const logoData = { ...data, fontFamily: fontFamilies[font] };
    document.getElementById('logoDataField').value = JSON.stringify(logoData);
    document.getElementById('checkoutLogoData').value = JSON.stringify(logoData);
}

function initCheckout() {
    document.getElementById('checkoutForm')?.addEventListener('submit', function (e) {
        const name = document.getElementById('businessName').value.trim();
        if (!name) {
            e.preventDefault();
            alert('Sila masukkan nama perniagaan.');
            return false;
        }
        updatePreview();
    });
}

function debounce(fn, wait) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), wait); };
}
