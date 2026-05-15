function calcularPeloUnitario() {
    var unitario = parseFloat(document.getElementById('unit_price').value) || 0;
    var qtd = parseInt(document.getElementById('quantity').value) || 1;
    document.getElementById('total_price').value = (unitario * qtd).toFixed(2);
}

function calcularPeloTotal() {
    var total = parseFloat(document.getElementById('total_price').value) || 0;
    var qtd = parseInt(document.getElementById('quantity').value) || 1;
    document.getElementById('unit_price').value = qtd > 0 ? (total / qtd).toFixed(2) : '0.00';
}