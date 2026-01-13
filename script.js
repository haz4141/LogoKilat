document.addEventListener('DOMContentLoaded', function () {
    initIconSelector();
    initFontSelector();
    initColorPicker();
    initFormListeners();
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

function initColorPicker() {
    const colorInput = document.getElementById('primaryColor');
    const colorHex = document.getElementById('colorHex');

    colorInput.addEventListener('input', () => {
        colorHex.textContent = colorInput.value;
        updatePreview();
    });
}

function initFormListeners() {
    document.querySelectorAll('#logoForm input').forEach(el => {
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

    const fontFamilies = {
        modern: "'Space Grotesk', 'Arial', sans-serif",
        elegant: "'Georgia', serif",
        bold: "'Impact', 'Arial Black', sans-serif"
    };

    const preview = document.getElementById('logoPreview');
    preview.innerHTML = `
        <div class="logo-icon" style="color: ${color}">${icon}</div>
        <div class="logo-text">
            <div class="logo-name" style="font-family: ${fontFamilies[font]}; color: ${color}">${name}</div>
            ${tagline ? `<div class="logo-tagline">${tagline}</div>` : ''}
        </div>
    `;

    // Update variants
    document.getElementById('variantLight').innerHTML = `<span style="font-size:20px">${icon}</span><span style="font-family:${fontFamilies[font]};font-weight:700;color:${color};margin-left:8px">${name}</span>`;
    document.getElementById('variantDark').innerHTML = `<span style="font-size:20px">${icon}</span><span style="font-family:${fontFamilies[font]};font-weight:700;color:white;margin-left:8px">${name}</span>`;

    saveLogoData();
}

function saveLogoData() {
    const form = document.getElementById('logoForm');
    const fd = new FormData(form);
    const data = Object.fromEntries(fd);

    const fontFamilies = {
        modern: "'Space Grotesk', 'Arial', sans-serif",
        elegant: "'Georgia', serif",
        bold: "'Impact', 'Arial Black', sans-serif"
    };

    localStorage.setItem('logoData', JSON.stringify({ ...data, fontFamily: fontFamilies[data.font_style] }));
}

function debounce(fn, wait) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), wait); };
}
