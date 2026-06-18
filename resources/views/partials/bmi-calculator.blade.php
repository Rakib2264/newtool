
<div
    x-data="{
        units: 'metric', // metric | imperial
        heightCm: '',
        weightKg: '',
        heightFt: '',
        heightIn: '',
        weightLb: '',
        result: null,
        error: '',

        calculate() {
            this.error = '';
            this.result = null;

            let heightM, weightKgVal;

            if (this.units === 'metric') {
                const h = parseFloat(this.heightCm);
                const w = parseFloat(this.weightKg);
                if (!h || !w) { return; }
                if (h <= 0 || w <= 0) { this.error = 'Height and weight must be greater than zero.'; return; }
                heightM = h / 100;
                weightKgVal = w;
            } else {
                const ft = parseFloat(this.heightFt) || 0;
                const inch = parseFloat(this.heightIn) || 0;
                const w = parseFloat(this.weightLb);
                if ((!ft && !inch) || !w) { return; }
                if (w <= 0) { this.error = 'Weight must be greater than zero.'; return; }
                const totalInches = (ft * 12) + inch;
                if (totalInches <= 0) { this.error = 'Height must be greater than zero.'; return; }
                heightM = totalInches * 0.0254;
                weightKgVal = w * 0.453592;
            }

            const bmi = weightKgVal / (heightM * heightM);

            let category, color;
            if (bmi < 18.5) { category = 'Underweight'; color = 'text-blue-600'; }
            else if (bmi < 25) { category = 'Healthy weight'; color = 'text-green-600'; }
            else if (bmi < 30) { category = 'Overweight'; color = 'text-yellow-600'; }
            else { category = 'Obesity'; color = 'text-red-600'; }

            // Healthy weight range for this height (BMI 18.5–24.9)
            const minHealthyKg = 18.5 * heightM * heightM;
            const maxHealthyKg = 24.9 * heightM * heightM;

            this.result = {
                bmi: bmi.toFixed(1),
                category,
                color,
                minHealthyKg: minHealthyKg.toFixed(1),
                maxHealthyKg: maxHealthyKg.toFixed(1),
                minHealthyLb: (minHealthyKg / 0.453592).toFixed(1),
                maxHealthyLb: (maxHealthyKg / 0.453592).toFixed(1),
            };
        },

        reset() {
            this.heightCm = ''; this.weightKg = '';
            this.heightFt = ''; this.heightIn = ''; this.weightLb = '';
            this.result = null; this.error = '';
        }
    }"
    x-init="$watch('units', () => calculate())"
    @input="calculate()"
    class="tool-container w-full p-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-6"
>
    <div class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-lg rounded-xl p-6 sm:p-8">

        {{-- Unit toggle --}}
        <div class="flex mb-6 bg-gray-100 dark:bg-gray-800 rounded-xl p-1 w-fit">
            <button type="button" @click="units = 'metric'" :class="units === 'metric' ? 'bg-white dark:bg-gray-700 shadow text-purple-600' : 'text-gray-500'" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all">Metric (cm/kg)</button>
            <button type="button" @click="units = 'imperial'" :class="units === 'imperial' ? 'bg-white dark:bg-gray-700 shadow text-purple-600' : 'text-gray-500'" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all">Imperial (ft/lb)</button>
        </div>

        {{-- Metric inputs --}}
        <div x-show="units === 'metric'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-ruler-vertical text-purple-600 mr-1"></i> Height (cm)
                </label>
                <input type="number" x-model="heightCm" min="0" step="0.1" placeholder="e.g. 175" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-weight-scale text-purple-600 mr-1"></i> Weight (kg)
                </label>
                <input type="number" x-model="weightKg" min="0" step="0.1" placeholder="e.g. 70" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
            </div>
        </div>

        {{-- Imperial inputs --}}
        <div x-show="units === 'imperial'" class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Height (ft)</label>
                <input type="number" x-model="heightFt" min="0" placeholder="e.g. 5" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Height (in)</label>
                <input type="number" x-model="heightIn" min="0" max="11" placeholder="e.g. 9" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Weight (lb)</label>
                <input type="number" x-model="weightLb" min="0" placeholder="e.g. 154" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
            </div>
        </div>

        <div x-show="error" x-cloak class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-red-700 dark:text-red-400 text-sm flex items-start">
            <i class="fas fa-circle-exclamation mr-2 mt-0.5"></i>
            <span x-text="error"></span>
        </div>

        <div x-show="!result && !error" class="text-center py-10 text-gray-400 dark:text-gray-500">
            <i class="fas fa-weight-scale text-4xl mb-3"></i>
            <p>Enter your height and weight to calculate BMI.</p>
        </div>

        <div x-show="result" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <template x-if="result">
                <div>
                    <div class="text-center mb-6 py-6 bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-xl">
                        <p class="text-sm font-semibold text-purple-600 dark:text-purple-400 uppercase tracking-wide mb-2">Your BMI</p>
                        <p class="text-5xl font-black text-gray-800 dark:text-white" x-text="result.bmi"></p>
                        <p class="text-lg font-bold mt-2" :class="result.color" x-text="result.category"></p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 text-sm text-gray-600 dark:text-gray-400">
                        <p>A healthy weight range for your height is roughly:</p>
                        <p class="font-semibold text-gray-800 dark:text-white mt-1" x-show="units === 'metric'">
                            <span x-text="result.minHealthyKg"></span>–<span x-text="result.maxHealthyKg"></span> kg
                        </p>
                        <p class="font-semibold text-gray-800 dark:text-white mt-1" x-show="units === 'imperial'">
                            <span x-text="result.minHealthyLb"></span>–<span x-text="result.maxHealthyLb"></span> lb
                        </p>
                    </div>
                </div>
            </template>
        </div>

        <div class="flex justify-end mt-6">
            <button type="button" @click="reset()" class="px-5 py-2.5 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
                <i class="fas fa-rotate-left mr-1.5"></i> Reset
            </button>
        </div>
    </div>
</div>