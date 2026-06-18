{{--
    Tool Partial: Color Converter
    Slug: color-converter
--}}
<div
    x-data="{
        hex: '#7c3aed',
        r: 124, g: 58, b: 237,
        h: 262, s: 83, l: 58,
        error: '',
        activeInput: 'hex',

        hexToRgb(hex) {
            hex = hex.replace('#', '').trim();
            if (hex.length === 3) hex = hex.split('').map(c => c + c).join('');
            if (!/^[0-9A-Fa-f]{6}$/.test(hex)) return null;
            return {
                r: parseInt(hex.substring(0, 2), 16),
                g: parseInt(hex.substring(2, 4), 16),
                b: parseInt(hex.substring(4, 6), 16),
            };
        },

        rgbToHex(r, g, b) {
            const toHex = n => Math.max(0, Math.min(255, Math.round(n))).toString(16).padStart(2, '0');
            return `#${toHex(r)}${toHex(g)}${toHex(b)}`;
        },

        rgbToHsl(r, g, b) {
            r /= 255; g /= 255; b /= 255;
            const max = Math.max(r, g, b), min = Math.min(r, g, b);
            let h, s, l = (max + min) / 2;
            const d = max - min;
            if (d === 0) { h = 0; s = 0; }
            else {
                s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
                switch (max) {
                    case r: h = ((g - b) / d + (g < b ? 6 : 0)); break;
                    case g: h = ((b - r) / d + 2); break;
                    case b: h = ((r - g) / d + 4); break;
                }
                h *= 60;
            }
            return { h: Math.round(h), s: Math.round(s * 100), l: Math.round(l * 100) };
        },

        hslToRgb(h, s, l) {
            h /= 360; s /= 100; l /= 100;
            let r, g, b;
            if (s === 0) { r = g = b = l; }
            else {
                const hue2rgb = (p, q, t) => {
                    if (t < 0) t += 1;
                    if (t > 1) t -= 1;
                    if (t < 1 / 6) return p + (q - p) * 6 * t;
                    if (t < 1 / 2) return q;
                    if (t < 2 / 3) return p + (q - p) * (2 / 3 - t) * 6;
                    return p;
                };
                const q = l < 0.5 ? l * (1 + s) : l + s - l * s;
                const p = 2 * l - q;
                r = hue2rgb(p, q, h + 1 / 3);
                g = hue2rgb(p, q, h);
                b = hue2rgb(p, q, h - 1 / 3);
            }
            return { r: Math.round(r * 255), g: Math.round(g * 255), b: Math.round(b * 255) };
        },

        fromHex() {
            const rgb = this.hexToRgb(this.hex);
            if (!rgb) { this.error = 'Enter a valid hex color, like #7c3aed.'; return; }
            this.error = '';
            this.r = rgb.r; this.g = rgb.g; this.b = rgb.b;
            const hsl = this.rgbToHsl(rgb.r, rgb.g, rgb.b);
            this.h = hsl.h; this.s = hsl.s; this.l = hsl.l;
        },

        fromRgb() {
            this.error = '';
            this.hex = this.rgbToHex(this.r, this.g, this.b);
            const hsl = this.rgbToHsl(this.r, this.g, this.b);
            this.h = hsl.h; this.s = hsl.s; this.l = hsl.l;
        },

        fromHsl() {
            this.error = '';
            const rgb = this.hslToRgb(this.h, this.s, this.l);
            this.r = rgb.r; this.g = rgb.g; this.b = rgb.b;
            this.hex = this.rgbToHex(rgb.r, rgb.g, rgb.b);
        },

        copy(text) {
            navigator.clipboard.writeText(text);
        }
    }"
    x-init="fromHex()"
    class="tool-container w-full p-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-6"
>
    <div class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-lg rounded-xl p-6 sm:p-8">

        <div x-show="error" x-cloak class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-red-700 dark:text-red-400 text-sm flex items-start">
            <i class="fas fa-circle-exclamation mr-2 mt-0.5"></i>
            <span x-text="error"></span>
        </div>

        {{-- Live preview swatch --}}
        <div class="flex items-center gap-4 mb-8">
            <div class="w-20 h-20 rounded-2xl border border-gray-200 dark:border-gray-700 flex-shrink-0" :style="`background-color: ${hex}`"></div>
            <div>
                <input type="color" x-model="hex" @input="fromHex()" class="w-10 h-10 rounded-lg border border-gray-200 dark:border-gray-700 cursor-pointer">
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Pick visually, or type values below</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            {{-- HEX --}}
            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">HEX</label>
                    <button type="button" @click="copy(hex)" class="text-gray-400 hover:text-purple-600 transition-colors" aria-label="Copy hex value">
                        <i class="fas fa-copy text-sm"></i>
                    </button>
                </div>
                <input
                    type="text"
                    x-model="hex"
                    @input="fromHex()"
                    class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white font-mono text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                >
            </div>

            {{-- RGB --}}
            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">RGB</label>
                    <button type="button" @click="copy(`rgb(${r}, ${g}, ${b})`)" class="text-gray-400 hover:text-purple-600 transition-colors" aria-label="Copy rgb value">
                        <i class="fas fa-copy text-sm"></i>
                    </button>
                </div>
                <div class="grid grid-cols-3 gap-1.5">
                    <input type="number" x-model.number="r" @input="fromRgb()" min="0" max="255" class="w-full px-2 py-2 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white text-sm text-center focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    <input type="number" x-model.number="g" @input="fromRgb()" min="0" max="255" class="w-full px-2 py-2 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white text-sm text-center focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    <input type="number" x-model.number="b" @input="fromRgb()" min="0" max="255" class="w-full px-2 py-2 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white text-sm text-center focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                </div>
            </div>

            {{-- HSL --}}
            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">HSL</label>
                    <button type="button" @click="copy(`hsl(${h}, ${s}%, ${l}%)`)" class="text-gray-400 hover:text-purple-600 transition-colors" aria-label="Copy hsl value">
                        <i class="fas fa-copy text-sm"></i>
                    </button>
                </div>
                <div class="grid grid-cols-3 gap-1.5">
                    <input type="number" x-model.number="h" @input="fromHsl()" min="0" max="360" class="w-full px-2 py-2 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white text-sm text-center focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    <input type="number" x-model.number="s" @input="fromHsl()" min="0" max="100" class="w-full px-2 py-2 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white text-sm text-center focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    <input type="number" x-model.number="l" @input="fromHsl()" min="0" max="100" class="w-full px-2 py-2 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white text-sm text-center focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                </div>
            </div>
        </div>
    </div>
</div>