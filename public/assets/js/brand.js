(() => {
    'use strict';

    const root = document.documentElement;
    const colorVariables = {
        brand_primary_color: ['--brand-primary', '--brand-primary-rgb'],
        brand_secondary_color: ['--brand-secondary', '--brand-secondary-rgb'],
        brand_accent_color: ['--brand-accent', '--brand-accent-rgb'],
        brand_background_color: ['--brand-background', '--brand-background-rgb'],
        brand_text_color: ['--brand-text', null],
    };

    const rgb = (hex) => {
        const value = hex.replace('#', '');
        return [0, 2, 4].map((offset) => parseInt(value.slice(offset, offset + 2), 16)).join(',');
    };

    document.querySelectorAll('input[type="color"][name^="brand_"]').forEach((input) => {
        input.addEventListener('input', () => {
            const variables = colorVariables[input.name];
            if (!variables) return;
            root.style.setProperty(variables[0], input.value.toUpperCase());
            if (variables[1]) root.style.setProperty(variables[1], rgb(input.value));
            const value = input.parentElement.querySelector('small');
            if (value) value.textContent = input.value.toUpperCase();
        });
    });

    const font = document.querySelector('select[name="brand_font"]');
    if (font) {
        const fontStacks = {
            kamand: 'Kamand, Vazirmatn, Tahoma, Arial, sans-serif',
            vazirmatn: 'Vazirmatn, Tahoma, Arial, sans-serif',
            system: 'system-ui, -apple-system, BlinkMacSystemFont, Tahoma, Arial, sans-serif',
        };
        font.addEventListener('change', () => {
            root.style.setProperty('--brand-font', fontStacks[font.value] || fontStacks.kamand);
        });
    }

    const logoInput = document.querySelector('input[type="file"][name="brand_logo"]');
    const logoReset = document.querySelector('input[name="brand_logo_reset"]');
    const logoPreview = document.querySelector('.brand-settings-preview');
    if (logoInput && logoPreview) {
        let objectUrl = null;
        const currentLogo = logoPreview.dataset.currentLogo;
        const defaultLogo = logoPreview.dataset.defaultLogo;
        const showLogo = (source) => {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = null;
            logoPreview.src = source;
        };

        logoInput.addEventListener('change', () => {
            const file = logoInput.files && logoInput.files[0];
            if (!file) {
                showLogo(logoReset && logoReset.checked ? defaultLogo : currentLogo);
                return;
            }
            if (logoReset) logoReset.checked = false;
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            logoPreview.src = objectUrl;
        });

        if (logoReset) {
            logoReset.addEventListener('change', () => {
                if (logoReset.checked) {
                    logoInput.value = '';
                    showLogo(defaultLogo);
                } else {
                    showLogo(currentLogo);
                }
            });
        }
    }
})();
