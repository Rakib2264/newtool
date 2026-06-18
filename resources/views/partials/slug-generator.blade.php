<div
    x-data="{
        input: '',
        separator: '-',
        lowercase: true,
        slug: '',
        copied: false,

        generate() {
            let text = this.input.trim();

            if (this.lowercase) {
                text = text.toLowerCase();
            }

            try {
                text = text.normalize('NFKD').replace(/[\u0300-\u036f]/g, '');
            } catch (e) {}

            text = text.replace(/[^a-zA-Z0-9]+/g, this.separator);

            const sepEscaped = this.separator.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

            text = text.replace(
                new RegExp(`${sepEscaped}{2,}`, 'g'),
                this.separator
            );

            text = text.replace(
                new RegExp(`^${sepEscaped}+|${sepEscaped}+$`, 'g'),
                ''
            );

            this.slug = text;
        },

        copy() {
            if (!this.slug) return;

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(this.slug).then(() => {
                    this.copied = true;
                    setTimeout(() => {
                        this.copied = false;
                    }, 1500);
                });
            } else {
                const textArea = document.createElement('textarea');
                textArea.value = this.slug;

                textArea.style.position = 'fixed';
                textArea.style.left = '-999999px';

                document.body.appendChild(textArea);

                textArea.focus();
                textArea.select();

                try {
                    document.execCommand('copy');

                    this.copied = true;

                    setTimeout(() => {
                        this.copied = false;
                    }, 1500);
                } catch (err) {
                    console.error('Copy failed', err);
                }

                document.body.removeChild(textArea);
            }
        }
    }"

    x-init="
        generate();

        $watch('input', () => generate());
        $watch('separator', () => generate());
        $watch('lowercase', () => generate());
    "

    class="tool-container w-full p-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-6"
>
    <div class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-lg rounded-xl p-6 sm:p-8">

        <!-- Input -->
        <div class="mb-6">
            <label
                for="slug-input"
                class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
            >
                <i class="fas fa-font text-purple-600 mr-1"></i>
                Text to convert
            </label>

            <input
                type="text"
                id="slug-input"
                x-model="input"
                placeholder="e.g. My Awesome Blog Post!"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
            >
        </div>

        <!-- Options -->
        <div class="flex flex-wrap items-center gap-6 mb-6">

            <div class="flex items-center gap-2">
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                    Separator
                </label>

                <select
                    x-model="separator"
                    class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                >
                    <option value="-">Hyphen (-)</option>
                    <option value="_">Underscore (_)</option>
                </select>
            </div>

            <label class="flex items-center gap-2 cursor-pointer">
                <input
                    type="checkbox"
                    x-model="lowercase"
                    class="w-4 h-4 rounded text-purple-600 focus:ring-purple-500"
                >

                <span class="text-sm text-gray-700 dark:text-gray-300">
                    Lowercase
                </span>
            </label>

        </div>

        <!-- Result -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                Result
            </label>

            <div class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">

                <code
                    class="flex-1 font-mono text-gray-800 dark:text-white break-all"
                    x-text="slug || 'your-slug-appears-here'"
                ></code>

                <button
                    type="button"
                    @click="copy()"
                    :disabled="!slug"
                    class="flex-shrink-0 w-11 h-11 rounded-lg bg-purple-600 hover:bg-purple-700 disabled:opacity-40 disabled:cursor-not-allowed text-white flex items-center justify-center transition-colors"
                    :title="copied ? 'Copied!' : 'Copy Slug'"
                >
                    <i
                        class="fas"
                        :class="copied ? 'fa-check' : 'fa-copy'"
                    ></i>
                </button>

            </div>
        </div>

    </div>
</div>