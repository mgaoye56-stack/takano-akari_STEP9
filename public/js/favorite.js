document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.like-button');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            const productId = button.dataset.productId;

            fetch('/product/' + productId + '/like', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('いいねの登録に失敗しました');
                }
                return response.json();
            })
            .then(data => {
                button.textContent = data.isLiked ? '❤︎' : '♡';
                button.classList.toggle('text-danger', data.isLiked);
                button.classList.toggle('btn-outline-danger', !data.isLiked);
            })
            .catch(error => {
                console.error('いいね登録エラー:', error);
            });
        });
    });
});