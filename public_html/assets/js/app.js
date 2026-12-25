const editor = document.querySelector('.editor form');
if (editor) {
    const {purchased_on: day, duration_months: months} = editor.elements;
    const output = editor.querySelector('output');
    function preview() {
        output.value = '';
        if (!day.validity.valid || !months.validity.valid) return;
        const date = day.valueAsDate;
        const original = date.getUTCDate();
        // Нулевой день следующего месяца — последний день целевого.
        date.setUTCMonth(date.getUTCMonth() + months.valueAsNumber + 1, 0);
        date.setUTCDate(Math.min(original, date.getUTCDate()));
        output.value = 'Гарантия до ' + date.toLocaleDateString('ru-RU', {timeZone: 'UTC'});
    }
    editor.addEventListener('input', preview);
    preview();
}
