
<div
    x-data="{
        birthDate: '',
        compareDate: new Date().toISOString().split('T')[0],
        result: null,
        error: '',

        calculate() {
            this.error = '';
            this.result = null;

            if (!this.birthDate) {
                this.error = 'Enter a date of birth to calculate age.';
                return;
            }

            const birth = new Date(this.birthDate + 'T00:00:00');
            const compare = new Date(this.compareDate + 'T00:00:00');

            if (isNaN(birth.getTime())) {
                this.error = 'That date of birth doesn\'t look valid.';
                return;
            }
            if (isNaN(compare.getTime())) {
                this.error = 'That comparison date doesn\'t look valid.';
                return;
            }
            if (birth > compare) {
                this.error = 'Date of birth can\'t be after the comparison date.';
                return;
            }

            let years = compare.getFullYear() - birth.getFullYear();
            let months = compare.getMonth() - birth.getMonth();
            let days = compare.getDate() - birth.getDate();

            if (days < 0) {
                months -= 1;
                const prevMonth = new Date(compare.getFullYear(), compare.getMonth(), 0);
                days += prevMonth.getDate();
            }
            if (months < 0) {
                years -= 1;
                months += 12;
            }

            const msPerDay = 24 * 60 * 60 * 1000;
            const totalDays = Math.floor((compare - birth) / msPerDay);
            const totalWeeks = Math.floor(totalDays / 7);
            const totalMonths = years * 12 + months;
            const totalHours = totalDays * 24;

            // Next birthday
            let nextBday = new Date(compare.getFullYear(), birth.getMonth(), birth.getDate());
            if (nextBday < compare || (nextBday.getMonth() === compare.getMonth() && nextBday.getDate() === compare.getDate())) {
                nextBday.setFullYear(compare.getFullYear() + 1);
            }
            const daysToNextBday = Math.ceil((nextBday - compare) / msPerDay);

            const weekdayNames = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
            const birthWeekday = weekdayNames[birth.getDay()];

            this.result = {
                years, months, days,
                totalDays, totalWeeks, totalMonths, totalHours,
                daysToNextBday,
                birthWeekday,
            };
        },

        reset() {
            this.birthDate = '';
            this.compareDate = new Date().toISOString().split('T')[0];
            this.result = null;
            this.error = '';
        }
    }"
    x-init="$watch('birthDate', () => calculate()); $watch('compareDate', () => calculate())"
    class="tool-container w-full p-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-6"
>
    <div class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-lg rounded-xl p-6 sm:p-8">

        {{-- Inputs --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div>
                <label for="birthDate" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-cake-candles text-purple-600 mr-1"></i> Date of birth
                </label>
                <input
                    type="date"
                    id="birthDate"
                    x-model="birthDate"
                    max="{{ now()->format('Y-m-d') }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                >
            </div>
            <div>
                <label for="compareDate" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-calendar-day text-purple-600 mr-1"></i> Calculate age on
                </label>
                <input
                    type="date"
                    id="compareDate"
                    x-model="compareDate"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                >
            </div>
        </div>

        {{-- Error --}}
        <div x-show="error" x-cloak class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-red-700 dark:text-red-400 text-sm flex items-start">
            <i class="fas fa-circle-exclamation mr-2 mt-0.5"></i>
            <span x-text="error"></span>
        </div>

        {{-- Empty state --}}
        <div x-show="!result && !error" class="text-center py-10 text-gray-400 dark:text-gray-500">
            <i class="fas fa-hourglass-half text-4xl mb-3"></i>
            <p>Pick a date of birth above to see the result.</p>
        </div>

        {{-- Result --}}
        <div x-show="result" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <template x-if="result">
                <div>
                    {{-- Headline --}}
                    <div class="text-center mb-8 py-6 bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-xl">
                        <p class="text-sm font-semibold text-purple-600 dark:text-purple-400 uppercase tracking-wide mb-2">Your age is</p>
                        <p class="text-4xl sm:text-5xl font-black text-gray-800 dark:text-white">
                            <span x-text="result.years"></span><span class="text-2xl text-gray-500 dark:text-gray-400"> yrs</span>
                            <span x-text="result.months"></span><span class="text-2xl text-gray-500 dark:text-gray-400"> mo</span>
                            <span x-text="result.days"></span><span class="text-2xl text-gray-500 dark:text-gray-400"> days</span>
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-3">
                            Born on a <span class="font-semibold" x-text="result.birthWeekday"></span> &middot;
                            <span x-text="result.daysToNextBday"></span> day<span x-show="result.daysToNextBday !== 1">s</span> until next birthday
                        </p>
                    </div>

                    {{-- Breakdown grid --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-gray-800 dark:text-white" x-text="result.totalMonths.toLocaleString()"></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total months</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-gray-800 dark:text-white" x-text="result.totalWeeks.toLocaleString()"></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total weeks</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-gray-800 dark:text-white" x-text="result.totalDays.toLocaleString()"></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total days</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-gray-800 dark:text-white" x-text="result.totalHours.toLocaleString()"></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total hours</p>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Actions --}}
        <div class="flex justify-end mt-6">
            <button
                type="button"
                @click="reset()"
                class="px-5 py-2.5 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 transition-colors"
            >
                <i class="fas fa-rotate-left mr-1.5"></i> Reset
            </button>
        </div>
    </div>
</div>