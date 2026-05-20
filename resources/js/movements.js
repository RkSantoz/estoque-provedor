document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantity');
    const unitPriceInput = document.getElementById('unit_price');
    const totalPriceInput = document.getElementById('total_price');

    function calculateTotal() {
        const quantity = parseFloat(quantityInput?.value) || 0;
        const unitPrice = parseFloat(unitPriceInput?.value) || 0;
        const total = quantity * unitPrice;
        if (totalPriceInput) totalPriceInput.value = total.toFixed(2);
    }

    function calculateUnitPrice() {
        const quantity = parseFloat(quantityInput?.value) || 0;
        const totalPrice = parseFloat(totalPriceInput?.value) || 0;
        if (quantity > 0) {
            const unitPrice = totalPrice / quantity;
            if (unitPriceInput) unitPriceInput.value = unitPrice.toFixed(2);
        }
    }

    quantityInput?.addEventListener('input', calculateTotal);
    unitPriceInput?.addEventListener('input', calculateTotal);
    totalPriceInput?.addEventListener('input', calculateUnitPrice);
});