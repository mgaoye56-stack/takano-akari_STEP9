document.addEventListener('DOMContentLoaded', function () {
    const guestLikeButton = document.querySelector('.guest-like-button');

    if (guestLikeButton) {
        guestLikeButton.addEventListener('click', function () {
            this.classList.toggle('btn-outline-danger');
            this.classList.toggle('btn-danger');

            this.innerText = this.classList.contains('btn-danger') ? '❤︎' : '♡';
        });
    }
});