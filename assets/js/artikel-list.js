
const keywordInput = document.getElementById('keyword');
const articleList = document.getElementById('article-list');
const pagination = document.getElementById('pagination');
const statusText = document.getElementById('status');

let currentPage = 1;
let searchTimer;

async function loadArticles(page = 1) {
    const keyword = keywordInput.value.trim();

    statusText.textContent = 'Memuat artikel...';
    articleList.replaceChildren();
    pagination.replaceChildren();

    try {
        const params = new URLSearchParams({
            q: keyword,
            page: page
        });

        const response = await fetch(
    '/lab10_php_oop/api/artikel-list.php?' + params.toString()
);
        if (!response.ok) {
            throw new Error('Gagal mengambil data artikel.');
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error('Data artikel gagal dimuat.');
        }

        articleList.replaceChildren();

        if (result.data.length === 0) {
            statusText.textContent = 'Artikel tidak ditemukan.';
            return;
        }

        result.data.forEach(article => {
            const item = document.createElement('div');
            const title = document.createElement('h3');
            const content = document.createElement('p');

            title.textContent = article.judul;
            content.textContent = article.isi;

            
item.appendChild(title);
item.appendChild(content);

// Membuat tombol Edit
const editLink = document.createElement('a');
editLink.textContent = 'Edit';
editLink.href =
    `/lab10_php_oop/index.php/artikel/ubah?id=${encodeURIComponent(article.id)}`;

// Membuat tombol Hapus
const deleteLink = document.createElement('a');
deleteLink.textContent = 'Hapus';
deleteLink.href =
    `/lab10_php_oop/index.php/artikel/hapus?id=${encodeURIComponent(article.id)}`;

item.appendChild(editLink);
item.appendChild(document.createTextNode(' | '));
item.appendChild(deleteLink);

articleList.appendChild(item);

        });

        currentPage = result.pagination.current_page;

        statusText.textContent =
            `Menampilkan ${result.data.length} artikel dari ${result.pagination.total} data.`;

        renderPagination(result.pagination);

    } catch (error) {
        statusText.textContent = error.message;
        console.error(error);
    }
}

function renderPagination(info) {
    pagination.replaceChildren();

    const previousButton = document.createElement('button');
    previousButton.textContent = 'Sebelumnya';
    previousButton.disabled = info.current_page <= 1;

    previousButton.addEventListener('click', () => {
        loadArticles(info.current_page - 1);
    });

    const pageText = document.createElement('span');
    pageText.textContent =
        ` Halaman ${info.current_page} dari ${info.total_pages} `;

    const nextButton = document.createElement('button');
    nextButton.textContent = 'Selanjutnya';
    nextButton.disabled =
        info.current_page >= info.total_pages;

    nextButton.addEventListener('click', () => {
        loadArticles(info.current_page + 1);
    });

    pagination.append(
        previousButton,
        pageText,
        nextButton
    );
}

keywordInput.addEventListener('input', () => {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {
        loadArticles(1);
    }, 350);
});

loadArticles(1);
