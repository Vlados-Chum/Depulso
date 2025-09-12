"use strict";

// Обработчик клика
document.addEventListener("click", handleClick);

function handleClick(e) {
    const targetElement = e.target;

    // Проверка, если клик был по бургер-меню
    if (targetElement.closest('.header__burger')) {
        // Переключаем класс burger-open
        document.body.classList.toggle('burger-open');
        // Добавляем или удаляем класс для блокировки прокрутки
        document.body.classList.toggle('no-scroll');
    }
}

