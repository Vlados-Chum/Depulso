document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    const clearButton = document.querySelector('.custom-clear-button'); // Крестик

    let timer;
    let isActive = false; // Флаг состояния активности поиска

    searchInput.addEventListener('input', function () {
        const query = searchInput.value.trim();

        if (query.length < 3) {
            resetSearch();
            return;
        }

        clearTimeout(timer);
        timer = setTimeout(() => {
            if (isActive) {
                resetSearch(); // Сбрасываем состояние, если поиск активен
            } else {
                fetchSearchResults(query);
            }
        }, 300);
    });

    clearButton.addEventListener('click', function () {
        resetSearch(); // Сбрасываем результаты
        searchInput.value = ''; // Очищаем поле ввода
    });

    function fetchSearchResults(query) {
        const nonce = searchInput.getAttribute('data-nonce');
        isActive = true; // Устанавливаем активное состояние

        fetch(searchParams.ajax_url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'search_products',
                nonce: searchParams.nonce,
                query: query,
            }),
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    renderResults(data.data);
                } else {
                    showNoResults(data.data.message || 'Nothing found');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                showNoResults(`Error: ${error.message}`);
            });
    }

    function renderResults(results) {
        if (!results.length) {
            showNoResults('Nothing found');
            return;
        }

        searchResults.classList.add('active');
        searchResults.innerHTML = results
            .map(result => {
                return `
                    <li class="header__form-result-item">
                        <a href="${result.url}">
                            <div class="top">
                                <div class="img-wrapper">
                                    <img src="${result.image}" alt="${result.title}">
                                </div>
                                <h3 class="title">${result.title}</h3>
                            </div>
                            <span class="item-price">${result.price}</span>
                        </a>
                    </li>`;
            })
            .join('');

        const listItems = searchResults.querySelectorAll('li');
        if (listItems.length >= 3) {
            let totalHeight = 0;

            for (let i = 0; i < 3; i++) {
                const li = listItems[i];
                const style = getComputedStyle(li);

                const marginTop = parseFloat(style.marginTop);
                const marginBottom = parseFloat(style.marginBottom);
                const height = li.offsetHeight;

                totalHeight += height + marginTop + marginBottom;
            }

            searchResults.style.maxHeight = `${totalHeight}px`;
            searchResults.style.overflowY = 'auto';
        } else {
            searchResults.style.maxHeight = '';
            searchResults.style.overflowY = '';
        }
    }

    function showNoResults(message) {
        searchResults.classList.add('active');
        searchResults.innerHTML = `<li class="no-results">${message}</li>`;
        searchResults.style.maxHeight = '';
        searchResults.style.overflowY = '';
    }

    function resetSearch() {
        isActive = false; // Сбрасываем активное состояние
        searchResults.classList.remove('active');
        searchResults.innerHTML = '';
    }
});



// mobile search

document.addEventListener('DOMContentLoaded', function () {
    const searchBlocks = document.querySelectorAll('.mobail__form'); // Все блоки с формами поиска

    searchBlocks.forEach(block => {
        const searchInput = block.querySelector('.mobail__input');
        const searchResults = block.querySelector('.mobail__form-results');
        const clearButton = block.querySelector('.custom-clear-button'); // Крестик в этом блоке

        let timer;
        let isActive = false; // Флаг состояния активности поиска

        // Обработчик ввода текста в поле поиска
        searchInput.addEventListener('input', function () {
            const query = searchInput.value.trim();

            if (query.length < 3) {
                resetSearch(searchResults);
                return;
            }

            clearTimeout(timer);
            timer = setTimeout(() => {
                if (isActive) {
                    resetSearch(searchResults); // Сбрасываем состояние, если поиск активен
                } else {
                    fetchSearchResults(query, searchResults);
                }
            }, 300);
        });

        // Обработчик нажатия на крестик
        clearButton.addEventListener('click', function () {
            resetSearch(searchResults); // Сбрасываем результаты в текущем блоке
            searchInput.value = ''; // Очищаем поле ввода
        });

        // Функция для выполнения AJAX-запроса
        function fetchSearchResults(query, resultsContainer) {
            const nonce = searchInput.getAttribute('data-nonce');
            isActive = true; // Устанавливаем активное состояние

            fetch(searchParams.ajax_url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: 'search_products',
                    nonce: searchParams.nonce,
                    query: query,
                }),
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        renderResults(data.data, resultsContainer);
                    } else {
                        showNoResults(data.data.message || 'Nothing found', resultsContainer);
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    showNoResults(`Error: ${error.message}`, resultsContainer);
                });
        }

        // Функция для отображения результатов
        function renderResults(results, resultsContainer) {
            if (!results.length) {
                showNoResults('Nothing found', resultsContainer);
                return;
            }

            resultsContainer.classList.add('active');
            resultsContainer.innerHTML = results
                .map(result => {
                    return `
                        <li class="mobail__form-results-item">
                            <a href="${result.url}">
                                <div class="top">
                                    <div class="img-wrapper">
                                        <img src="${result.image}" alt="${result.title}">
                                    </div>
                                    <h3 class="title">${result.title}</h3>
                                </div>
                                <span class="item-price">${result.price}</span>
                            </a>
                        </li>`;
                })
                .join('');

            // Динамическое выставление max-height для ul
            const listItems = resultsContainer.querySelectorAll('li');
            if (listItems.length >= 3) {
                let totalHeight = 0;

                for (let i = 0; i < 3; i++) {
                    const li = listItems[i];
                    const style = getComputedStyle(li);

                    const marginTop = parseFloat(style.marginTop);
                    const marginBottom = parseFloat(style.marginBottom);
                    const height = li.offsetHeight;

                    totalHeight += height + marginTop + marginBottom;
                }

                resultsContainer.style.maxHeight = `${totalHeight}px`;
                resultsContainer.style.overflowY = 'auto';
            } else {
                resultsContainer.style.maxHeight = '';
                resultsContainer.style.overflowY = '';
            }
        }

        // Функция для отображения сообщения "Результаты не найдены"
        function showNoResults(message, resultsContainer) {
            resultsContainer.classList.add('active');
            resultsContainer.innerHTML = `<li class="no-results">${message}</li>`;
        }

        // Функция для сброса состояния поиска
        function resetSearch(resultsContainer) {
            isActive = false; // Сбрасываем активное состояние
            resultsContainer.classList.remove('active');
            resultsContainer.innerHTML = '';
            resultsContainer.style.maxHeight = ''; // Сброс высоты
            resultsContainer.style.overflowY = ''; // Сброс прокрутки
        }
    });
});

// Clear Function when you click on X in input type search

document.querySelectorAll('.custom-clear-button').forEach(button => {
    button.addEventListener('click', function () {
        const searchInput = this.closest('form').querySelector('input[type="search"]'); 
        if (searchInput) {
            searchInput.value = ''; 
            searchInput.focus(); 
        }
    });
});
