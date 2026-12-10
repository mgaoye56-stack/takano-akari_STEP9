document.addEventListener('DOMContentLoaded', function () {
    const searchForm = document.getElementById('search-form');

    if (!searchForm) {
        return;
    }

    searchForm.addEventListener('submit', function (event) {
        // 通常のページ遷移を止める
        event.preventDefault();

        // 入力された検索条件を取得する
        const form = this;
        const params = new URLSearchParams(new FormData(form));

        // Ajaxで検索結果を取得する
        fetch(form.action + '?' + params.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
        .then(response => response.text())
        .then(html => {
            // 商品一覧だけを差し替える
            document.getElementById('product-list').innerHTML = html;
        })
        .catch(error => {
            console.error('検索エラー:', error);
        });
    });
});