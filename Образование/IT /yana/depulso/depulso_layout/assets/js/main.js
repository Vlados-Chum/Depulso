//  fb_b2 swiper


const fb_b2Swiper = new Swiper(".fb_b2__swiper", {
  slidesPerView: 'auto',
  loop: true,
  spaceBetween: 10,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false, // Включаем автопрокрутку даже при взаимодействии
  },

  breakpoints: {
    0: {
      slidesPerView: 1,
    },

    360: {
      slidesPerView: 1.5,
    },
    576: {
      slidesPerView: 'auto',
    }
  },

  navigation: {
    nextEl: ".arrow--next.fb_b2__arrow-next",
    prevEl: ".arrow--prev.fb_b2__arrow-prev",
  },
  pagination: {
    el: ".fb_b2__swiper-pagination",
    type: "progressbar",
  },

  on: {
    init: function () {
      this.slides.forEach(slide => {
        const video = slide.querySelector('video');
        if (video) {
          video.pause(); // Останавливаем все видео на старте
        }
      });

      const totalSlides = document.querySelector('.total-slides');
      if (totalSlides) {
        totalSlides.textContent = this.slides.length;
      }
      const currentSlide = document.querySelector('.current-slide');
      if (currentSlide) {
        currentSlide.textContent = this.activeIndex + 1;
      }
    },

    slideChange: function () {
      const currentSlide = this.slides[this.activeIndex];
      const video = currentSlide.querySelector('video');

      // Останавливаем все видео
      this.slides.forEach(slide => {
        const slideVideo = slide.querySelector('video');
        if (slideVideo) {
          slideVideo.pause();
        }
      });

      // Если видео найдено, останавливаем автопрокрутку и запускаем видео
      if (video) {
        this.autoplay.stop(); // Останавливаем автопрокрутку

        // Запускаем видео
        video.play();

        // После завершения видео запускаем автопрокрутку снова
        video.onended = () => {
          this.autoplay.start(); // Запускаем автопрокрутку
        };
      }

      // Обновляем текущий слайд
      const currentSlideElement = document.querySelector('.current-slide');
      if (currentSlideElement) {
        currentSlideElement.textContent = this.activeIndex + 1;
      }
    }
  }
});


//  fb_b3 swiper agency

document.addEventListener('DOMContentLoaded', function () {
  const fb_b3SwiperAgency1 = new Swiper(".fb_b3__agency-swiper1", {
    slidesPerView: 'auto',
    loop: true,
    speed: 8000,
    autoplay: {
      delay: 0,
    },
  });
});

// const fb_b3SwiperAgency2 = new Swiper('.fb_b3__agency-swiper2', {
//     slidesPerView: 4,
//     loop: true,
//     autoplay: {
//     delay: 500,
//     },
// })

const fb_b3SwiperAgency2 = new Swiper(".fb_b3__agency-swiper2", {
  slidesPerView: 'auto',
  loop: true,
  autoplay: {
    delay: 0,  
    // disableOnInteraction: false, // Оставить autoplay активным после взаимодействия
    reverseDirection: true, 
  },
  speed: 8000,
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

// // Функция для проверки видимости элемента
// function isInViewport(element) {
//   const rect = element.getBoundingClientRect();
//   return rect.top <= window.innerHeight && rect.bottom >= 0;
// }

// // Обработчик для скролла с задержкой появления
// function handleScroll() {
//   const hiddenElements = document.querySelectorAll(".right__group.hidden");
//   hiddenElements.forEach((element, index) => {
//     if (isInViewport(element)) {
//       setTimeout(() => {
//         element.classList.add("visible"); // Добавляем класс для анимации
//         element.classList.remove("hidden"); // Убираем "скрытость"
//       }, index * 2000); // Задержка 200ms между элементами
//     }
//   });
// }

// window.addEventListener("scroll", handleScroll);
// handleScroll();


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
                const counter = entry.target.querySelector('.counter');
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

    // Получаем все элементы с классом 'proofs__item' и начинаем их отслеживать
    const proofItems = document.querySelectorAll('.proofs__item');
    proofItems.forEach(item => {
        observer.observe(item);
    });
});

document.addEventListener("DOMContentLoaded", function() {
  // Функция для появления элемента
  function handleIntersection(entries, observer) {
      entries.forEach(entry => {
          if (entry.isIntersecting) {
              // При попадании элемента во вьюпорт удаляем класс 'hidden'
              entry.target.classList.remove('hidden');
              entry.target.classList.add('visible'); // Добавляем класс для видимости
              observer.unobserve(entry.target); // Прекращаем отслеживание
          }
      });
  }

  // Создаем новый IntersectionObserver
  const observer = new IntersectionObserver(handleIntersection, {
      threshold: 0.5 // Элемент считается видимым, когда 50% его площади видны в окне
  });

  // Получаем все элементы с классом 'hidden' и начинаем их отслеживать
  const hiddenElements = document.querySelectorAll('.hidden');
  hiddenElements.forEach(element => {
      observer.observe(element);
  });
});


