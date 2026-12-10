document.addEventListener('DOMContentLoaded', function () {
    const purchaseModal = document.getElementById('purchaseConfirmModal');

    if (purchaseModal) {
        purchaseModal.addEventListener('show.bs.modal', function () {
            const quantity = document.getElementById('quantity').value;

            document.getElementById('confirm-quantity').textContent = quantity;
        });
    }
});