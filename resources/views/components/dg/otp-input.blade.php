@props([
    'name' => 'otp',
    'length' => 6,
])

<div
    x-data="{
        digits: Array({{ $length }}).fill(''),
        get value() { return this.digits.join(''); },
        handleInput(index, event) {
            const val = event.target.value.replace(/\D/g, '');
            if (!val) {
                this.digits[index] = '';
                return;
            }
            if (val.length > 1) {
                this.fillFrom(val);
                return;
            }
            this.digits[index] = val[0];
            if (index < {{ $length - 1 }}) {
                this.$refs['otp_' + (index + 1)].focus();
            }
        },
        handleKeydown(index, event) {
            if (event.key === 'Backspace' && !this.digits[index] && index > 0) {
                this.$refs['otp_' + (index - 1)].focus();
            }
        },
        handlePaste(event) {
            const pasted = (event.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
            if (pasted) {
                event.preventDefault();
                this.fillFrom(pasted);
            }
        },
        fillFrom(str) {
            for (let i = 0; i < {{ $length }}; i++) {
                this.digits[i] = str[i] || '';
            }
            const nextIndex = Math.min(str.length, {{ $length - 1 }});
            this.$refs['otp_' + nextIndex].focus();
        }
    }"
    class="space-y-2"
>
    <input type="hidden" name="{{ $name }}" :value="value">
    <div class="grid grid-cols-6 gap-2 sm:gap-3" @paste="handlePaste($event)">
        @for ($i = 0; $i < $length; $i++)
            <input
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                maxlength="6"
                x-ref="otp_{{ $i }}"
                x-model="digits[{{ $i }}]"
                @input="handleInput({{ $i }}, $event)"
                @keydown="handleKeydown({{ $i }}, $event)"
                aria-label="Digit OTP {{ $i + 1 }}"
                class="w-full h-12 sm:h-14 text-center font-mono text-xl sm:text-2xl font-semibold text-slate-900 bg-white border border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition"
            >
        @endfor
    </div>
</div>
