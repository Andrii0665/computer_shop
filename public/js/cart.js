// Пересчитывает суммы в корзине сразу при изменении количества.
// Итоговую цену всё равно считает сервер.
(function () {
    const cart = document.getElementById('cart');

    if (!cart) {
        return;
    }

    const format = (cents) => (cents / 100).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }) + ' zł';

    cart.addEventListener('input', () => {
        let total = 0;

        cart.querySelectorAll('tr[data-price]').forEach((row) => {
            const quantity = Math.max(0, parseInt(row.querySelector('.quantity-input').value, 10) || 0);
            const line = Math.round(Number(row.dataset.price) * 100) * quantity;

            row.querySelector('[data-line-total]').textContent = format(line);
            total += line;
        });

        cart.querySelector('[data-cart-total]').textContent = format(total);
    });
})();
