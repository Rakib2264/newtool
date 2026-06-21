{{--
    Tool Partial: Slug Generator
    Slug: slug-generator
--}}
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

    class="tool-container w-full p-4 sm:p-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-6"
>
    <div class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-lg rounded-xl p-4 sm:p-8">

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
                class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white text-base focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
            >
        </div>

        <!-- Options — separator select grows on mobile instead of sitting
             cramped next to its label; lowercase toggle gets a full row below. -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 mb-6">

            <div class="flex items-center gap-2 sm:gap-3">
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 whitespace-nowrap">
                    Separator
                </label>

                <select
                    x-model="separator"
                    class="flex-1 sm:flex-initial px-3 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                >
                    <option value="-">Hyphen (-)</option>
                    <option value="_">Underscore (_)</option>
                </select>
            </div>

            <label class="flex items-center gap-3 cursor-pointer p-1">
                <input
                    type="checkbox"
                    x-model="lowercase"
                    class="w-5 h-5 rounded text-purple-600 focus:ring-purple-500 flex-shrink-0"
                >

                <span class="text-sm text-gray-700 dark:text-gray-300">
                    Lowercase
                </span>
            </label>

        </div>

        <!-- Result — slug text gets its own row above the copy button on
             mobile, so a long input never squeezes the button into a sliver. -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                Result
            </label>

            <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">

                <code
                    class="block font-mono text-gray-800 dark:text-white break-all leading-relaxed"
                    x-text="slug || 'your-slug-appears-here'"
                ></code>

                <button
                    type="button"
                    @click="copy()"
                    :disabled="!slug"
                    class="w-full sm:w-auto mt-3 h-11 px-5 rounded-lg bg-purple-600 hover:bg-purple-700 disabled:opacity-40 disabled:cursor-not-allowed text-white flex items-center justify-center gap-2 text-sm font-semibold transition-colors"
                >
                    <i
                        class="fas"
                        :class="copied ? 'fa-check' : 'fa-copy'"
                    ></i>
                    <span x-text="copied ? 'Copied' : 'Copy slug'"></span>
                </button>

            </div>
        </div>

    </div>
</div>