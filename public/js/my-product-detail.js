document.addEventListener('DOMContentLoaded', function () {
    const deleteForm = document.getElementById('delete-product-form');

    if (deleteForm) {
        deleteForm.addEventListener('submit', function (event) {
            const confirmed = confirm('この商品を削除しますか？');

            if (!confirmed) {
                event.preventDefault();
            }
        });
    }
});