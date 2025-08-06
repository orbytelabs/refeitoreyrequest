// Escutar campos com classe .money
$(document).on('input', '.money', function () {
    let number = parseFloat($(this).val().replace(/\D/g, '')) / 100;
    if (isNaN(number)) number = 0;
    $(this).val(number.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }))
});

function formatToCurrency(value, lang = 'en', currency = 'USD') {
    if (typeof value === 'string') {
        // Remove qualquer caractere que não seja número ou vírgula/ponto
        value = parseFloat(value.replace(/\D/g, '')) / 100;
    }

    if (isNaN(value)) value = 0;

    return new Intl.NumberFormat(lang, {
        style: 'currency',
        currency: currency
    }).format(value);
}
