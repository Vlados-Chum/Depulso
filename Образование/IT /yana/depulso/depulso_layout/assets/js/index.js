"use strict";

//  fb_b5 SLIDER

document.addEventListener("DOMContentLoaded", function () {
    const sliderContainers = document.querySelectorAll(".fb_5__swiper");

    if (sliderContainers.length) {
        sliderContainers.forEach((container) => {
            new Swiper(container, {
                slidesPerView: 1, 
                spaceBetween: 36, 
                loop: true, 
                autoplay: {
                    delay: 5000, 
                    disableOnInteraction: false, 
                },
                
                navigation: {
                    nextEl: container.querySelector(".swiper-button-next"),
                    prevEl: container.querySelector(".swiper-button-prev"),
                },

                breakpoints: {
                    768: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 3, 
                    },
                    1440: {
                        slidesPerView: 3, 
                    },
                    1600: {
                        slidesPerView: 3, 
                    },
                    1900: {
                        slidesPerView: 3, 
                    },
                },
            });
        });
    }
});




// SMOOTH SCROLL

document.addEventListener("DOMContentLoaded", function () {
  // Получаем все ссылки, начинающиеся с #
  const anchorLinks = document.querySelectorAll('a[href^="#"]');

  anchorLinks.forEach((link) => {
    link.addEventListener("click", function (event) {
      // Предотвращаем стандартное поведение ссылки
      event.preventDefault();

      // Получаем ID элемента, к которому нужно прокрутить
      const targetID = this.getAttribute("href").slice(1);
      const targetElement = document.getElementById(targetID);

      if (targetElement) {
        // Плавный скролл к элементу
        window.scrollTo({
          top: targetElement.offsetTop,
          behavior: "smooth",
        });
      }
    });
  });
});

// ЭФФЕКТ ПОЯВЛЕНИЯ ПРИ СКРОЛЕ

document.addEventListener('DOMContentLoaded', () => {
  const elements = document.querySelectorAll('.right__group.hidden');

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        // Добавляем задержку для каждого элемента
        setTimeout(() => {
          entry.target.classList.add('visible');
          entry.target.classList.remove('hidden');
          observer.unobserve(entry.target); // перестаём следить за этим элементом
        }, index * 1000);
      }
    });
  }, { threshold: 0.9 }); // срабатывает, когда элемент виден на 10%

  elements.forEach(el => observer.observe(el));
});



// СЧЕТЧИК, СРАБАТЫВАЮЩИЙ ПРИ ПОПАДАНИИ В ВИДИМУЮ ОБЛАСТЬ ЭКРАНА

document.addEventListener("DOMContentLoaded", function() {
    // Функция для анимации счетчика
    function animateCounter(element, start, end, duration) {
        let startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = timestamp - startTime;
            const value = Math.min(start + (end - start) * (progress / duration), end);
            element.textContent = Math.floor(value);

            if (progress < duration) {
                window.requestAnimationFrame(step);
            }
        }

        window.requestAnimationFrame(step);
    }

 
    // Функция, которая будет отслеживать попадание во вьюпорт
    function handleIntersection(entries, observer) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Запуск анимации, когда элемент становится видимым
                const counter = entry.target.querySelector('span.counter');
                const endValue = parseInt(counter.textContent, 10);
                animateCounter(counter, 0, endValue, 2000); // 2000 ms (2 секунды)
                observer.unobserve(entry.target); // Остановить отслеживание после анимации
            }
        });
    }

    // Создаем новый IntersectionObserver
    const observer = new IntersectionObserver(handleIntersection, {
        threshold: 0.5 // Элемент считается видимым, когда 50% его площади видны в окне
    });

    // Получаем все элементы с классом 'body__block' и начинаем их отслеживать
    const proofItems = document.querySelectorAll('div.body__block');
    proofItems.forEach(item => {
        observer.observe(item);
    });
});



// Пявление полоски под тайтлом

document.addEventListener("DOMContentLoaded", function() {
    // Функция для отслеживания попадания элемента в вьюпорт
    function handleIntersection(entries, observer) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Когда элемент в видимой области, добавляем класс для анимации
                entry.target.classList.add('animate');
                observer.unobserve(entry.target); // Останавливаем отслеживание
            }
        });
    }

    // Создаем новый IntersectionObserver
    const observer = new IntersectionObserver(handleIntersection, {
        threshold: 0.5 // Элемент считается видимым, когда хотя бы 50% его области видно
    });

    // Получаем все элементы с классом 'title' и начинаем их отслеживать
    const titles = document.querySelectorAll('.title');
    titles.forEach(title => {
        observer.observe(title);
    });
});



