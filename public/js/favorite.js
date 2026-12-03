document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.favorite-button');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            const productId = button.dataset.productId;

            fetch(`/product/${productId}/favorite`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                button.textContent = data.isFavorite ? '❤︎' : '♡';
                button.classList.toggle('text-danger', data.isFavorite);
            })
            .catch(error =>{
                console.error('お気に入り登録エラー:', error);
            });
        });
    });
});