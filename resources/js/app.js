export function formatPhone(value) {
    let digits = value.replace(/\D/g, '');
    if (!digits) return '';
    if (digits.length === 10 && !['7', '8'].includes(digits[0])) digits = '7' + digits;
    if (digits[0] === '8') digits = '7' + digits.slice(1);
    if (digits[0] !== '7') digits = '7' + digits;
    digits = digits.slice(0, 11);
    const local = digits.slice(1);
    let result = '+7';
    if (local.length) result += ' (' + local.slice(0, 3);
    if (local.length >= 3) result += ')';
    if (local.length > 3) result += ' ' + local.slice(3, 6);
    if (local.length > 6) result += '-' + local.slice(6, 8);
    if (local.length > 8) result += '-' + local.slice(8, 10);
    return result;
}

document.addEventListener('input', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || !input.matches('[data-phone-mask]')) return;
    const caret = input.selectionStart ?? input.value.length;
    const digitsBeforeCaret = input.value.slice(0, caret).replace(/\D/g, '').length;
    const atEnd = caret === input.value.length;
    input.value = formatPhone(input.value);
    let position = input.value.length;
    if (!atEnd) {
        let count = 0;
        position = 0;
        while (position < input.value.length && count < digitsBeforeCaret) {
            if (/\d/.test(input.value[position])) count++;
            position++;
        }
    }
    input.setSelectionRange(position, position);
});
