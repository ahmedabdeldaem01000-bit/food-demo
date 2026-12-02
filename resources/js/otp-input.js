function initialiseOtpInput(container) {
    const inputs = [...container.querySelectorAll('[data-otp-digit]')];
    if (inputs.length !== 4) return;

    inputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '').slice(-1);
            if (input.value && index < inputs.length - 1) inputs[index + 1].focus();
        });

        input.addEventListener('keydown', (event) => {
            if (event.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
            if (event.key === 'ArrowLeft' && index > 0) inputs[index - 1].focus();
            if (event.key === 'ArrowRight' && index < inputs.length - 1) inputs[index + 1].focus();
        });

        input.addEventListener('paste', (event) => {
            const pasted = (event.clipboardData?.getData('text') || '').replace(/\D/g, '').slice(0, 4);
            if (!pasted) return;

            event.preventDefault();
            pasted.split('').forEach((digit, digitIndex) => {
                if (inputs[digitIndex]) inputs[digitIndex].value = digit;
            });
            inputs[Math.min(pasted.length, inputs.length - 1)].focus();
        });
    });
}

document.querySelectorAll('[data-otp-input]').forEach(initialiseOtpInput);

document.querySelectorAll('[data-resend-timer]').forEach((timer) => {
    const button = timer.querySelector('button');
    const output = timer.querySelector('[data-resend-countdown]');
    if (!button || !output) return;

    let remaining = 30;
    button.disabled = true;

    const update = () => {
        if (remaining <= 0) {
            output.textContent = '';
            button.disabled = false;
            return;
        }

        output.textContent = `You can request another code in ${remaining}s`;
        remaining -= 1;
        window.setTimeout(update, 1000);
    };

    update();
});
