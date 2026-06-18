<div
    x-data="{
        length: 16,
        useUpper: true,
        useLower: true,
        useNumbers: true,
        useSymbols: true,
        password: '',
        copied: false,
        error: '',

        charset() {
            const sets = {
                upper: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
                lower: 'abcdefghijklmnopqrstuvwxyz',
                numbers: '0123456789',
                symbols: '!@#$%^&*()_+-=[]{}|;:,.<>?'
            };
            let chars = '';
            if (this.useUpper) chars += sets.upper;
            if (this.useLower) chars += sets.lower;
            if (this.useNumbers) chars += sets.numbers;
            if (this.useSymbols) chars += sets.symbols;
            return chars;
        },

        generate() {
            this.copied = false;
            this.error = '';
            const chars = this.charset();

            if (!chars) {
                this.error = 'Select at least one character type.';
                this.password = '';
                return;
            }

            const array = new Uint32Array(this.length);
            crypto.getRandomValues(array);
            this.password = Array.from(array, n => chars[n % chars.length]).join('');
        },

        copy() {
            if (!this.password) return;
            navigator.clipboard.writeText(this.password).then(() => {
                this.copied = true;
                setTimeout(() => this.copied = false, 1500);
            });
        },

        strength() {
            if (!this.password) return { label: '', color: '', width: '0%' };
            let score = 0;
            if (this.length >= 8) score++;
            if (this.length >= 12) score++;
            if (this.length >= 16) score++;
            if (this.useUpper && this.useLower) score++;
            if (this.useNumbers) score++;
            if (this.useSymbols) score++;

            if (score <= 2) return { label: 'Weak', color: 'bg-red-500', width: '33%' };
            if (score <= 4) return { label: 'Good', color: 'bg-yellow-500', width: '66%' };
            return { label: 'Strong', color: 'bg-green-500', width: '100%' };
        }
    }"
    x-init="generate(); $watch('length', generate); $watch('useUpper', generate); $watch('useLower', generate); $watch('useNumbers', generate); $watch('useSymbols', generate)"
    class="tool-container w-full p-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-6"
>
    <div class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-lg rounded-xl p-6 sm:p-8">

        {{-- Generated password display --}}
        <div class="mb-6">
            <div x-show="error" x-cloak class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-red-700 dark:text-red-400 text-sm flex items-start">
                <i class="fas fa-circle-exclamation mr-2 mt-0.5"></i>
                <span x-text="error"></span>
            </div>

            <div class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                <code class="flex-1 text-lg sm:text-xl font-mono font-semibold text-gray-800 dark:text-white break-all" x-text="password || '—'"></code>
                <button
                    type="button"
                    @click="copy()"
                    :disabled="!password"
                    class="flex-shrink-0 w-11 h-11 rounded-lg bg-purple-600 hover:bg-purple-700 disabled:opacity-40 disabled:cursor-not-allowed text-white flex items-center justify-center transition-colors"
                    :aria-label="copied ? 'Copied' : 'Copy password'"
                >
                    <i class="fas" :class="copied ? 'fa-check' : 'fa-copy'"></i>
                </button>
                <button
                    type="button"
                    @click="generate()"
                    class="flex-shrink-0 w-11 h-11 rounded-lg bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 flex items-center justify-center transition-colors"
                    aria-label="Generate new password"
                >
                    <i class="fas fa-rotate"></i>
                </button>
            </div>

            {{-- Strength meter --}}
            <div class="mt-3" x-show="password">
                <div class="flex items-center justify-between text-xs mb-1">
                    <span class="text-gray-500 dark:text-gray-400">Strength</span>
                    <span class="font-semibold" x-text="strength().label"></span>
                </div>
                <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-300" :class="strength().color" :style="`width: ${strength().width}`"></div>
                </div>
            </div>
        </div>

        {{-- Length slider --}}
        <div class="mb-6">
            <div class="flex justify-between items-center mb-2">
                <label for="length" class="text-sm font-semibold text-gray-700 dark:text-gray-300">Password length</label>
                <span class="text-sm font-bold text-purple-600 dark:text-purple-400" x-text="length"></span>
            </div>
            <input
                type="range"
                id="length"
                x-model.number="length"
                min="4"
                max="64"
                class="w-full h-2 rounded-full appearance-none bg-gray-200 dark:bg-gray-700 accent-purple-600 cursor-pointer"
            >
        </div>

        {{-- Character options --}}
        <div class="grid grid-cols-2 gap-3">
            <label class="flex items-center gap-2.5 p-3 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-purple-300 cursor-pointer transition-colors" :class="useUpper && 'border-purple-400 bg-purple-50 dark:bg-purple-900/10'">
                <input type="checkbox" x-model="useUpper" class="w-4 h-4 rounded text-purple-600 focus:ring-purple-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">Uppercase <span class="text-gray-400 font-mono">ABC</span></span>
            </label>
            <label class="flex items-center gap-2.5 p-3 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-purple-300 cursor-pointer transition-colors" :class="useLower && 'border-purple-400 bg-purple-50 dark:bg-purple-900/10'">
                <input type="checkbox" x-model="useLower" class="w-4 h-4 rounded text-purple-600 focus:ring-purple-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">Lowercase <span class="text-gray-400 font-mono">abc</span></span>
            </label>
            <label class="flex items-center gap-2.5 p-3 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-purple-300 cursor-pointer transition-colors" :class="useNumbers && 'border-purple-400 bg-purple-50 dark:bg-purple-900/10'">
                <input type="checkbox" x-model="useNumbers" class="w-4 h-4 rounded text-purple-600 focus:ring-purple-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">Numbers <span class="text-gray-400 font-mono">123</span></span>
            </label>
            <label class="flex items-center gap-2.5 p-3 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-purple-300 cursor-pointer transition-colors" :class="useSymbols && 'border-purple-400 bg-purple-50 dark:bg-purple-900/10'">
                <input type="checkbox" x-model="useSymbols" class="w-4 h-4 rounded text-purple-600 focus:ring-purple-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">Symbols <span class="text-gray-400 font-mono">!@#</span></span>
            </label>
        </div>
    </div>
</div>