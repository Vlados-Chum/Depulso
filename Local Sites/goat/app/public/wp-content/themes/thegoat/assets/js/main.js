// smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// header
const headerBtn = document.querySelector('.header__menu-btn');
const headerMenu = document.querySelector('.header__mobile');
const bodyElem = document.querySelector('body');
const closeBtn = document.querySelector('.header__mobile-close'); 
const bodyOverlay = document.querySelector('.header__mobile-body-overlay'); 

// Добавление классов при нажатии на .header__menu-btn
headerBtn.addEventListener('click', (e) => {
    e.preventDefault();
    headerBtn.classList.add('active'); 
    headerMenu.classList.add('active');
    bodyOverlay.classList.add('active'); 
    bodyElem.classList.add('no-scroll');
});

// Удаление классов при нажатии на .header__mobile-close
if (closeBtn) {
    closeBtn.addEventListener('click', (e) => {
        e.preventDefault();
        headerBtn.classList.remove('active');
        headerMenu.classList.remove('active');
        bodyOverlay.classList.remove('active');
        bodyElem.classList.remove('no-scroll');
    });
}

// Закрытие при клике вне .header__mobile-inner
document.addEventListener('click', (e) => {
    const isClickInsideMenu = e.target.closest('.header__mobile-inner') || e.target.closest('.header__menu-btn');
    
    if (!isClickInsideMenu) {
        headerBtn.classList.remove('active');
        headerMenu.classList.remove('active');
        bodyOverlay.classList.remove('active');
        bodyElem.classList.remove('no-scroll');
    }
});

// gt_b0 swiper
const gt_b0Swiper = new Swiper('.gt_b0__swiper', {
    speed: 800,
    slidesPerView: 'auto',
    spaceBetween: 10,
    loop: true,
    autoplay: {
        delay: 5000
    },
    /* breakpoints: {
        320: {
            slidesPerView: 2.5,
            spaceBetween: 8,
        },
        576: {
            slidesPerView: 3,
            spaceBetween: 10,
        },
        768: {
            slidesPerView: 4,
            spaceBetween: 10,
        },
        992: {
            slidesPerView: 5,
            spaceBetween: 10,
        },
        1099: {
            slidesPerView: 6,
            spaceBetween: 10,
        },
        1402: {
            slidesPerView: 7.6,
            spaceBetween: 10,
        },
        1920: {
            slidesPerView: 10,
            spaceBetween: 10,
        },
    } */
});


// gt_b1 swiper
const gt_b1Swiper = new Swiper('.gt_b1__swiper', {
    slidesPerView: 1,
    speed: 800,
    effect: "fade",
    pagination: {
        clickable: true,
        el: ".gt_b1__pagination",
    },
    loop: true,
    autoplay: {
        delay: 5000
    }
});

const productSwiper = new Swiper('.raffle-sec__swiper', {
    slidesPerView: 1,
    speed: 800,
    effect: "fade",
    pagination: {
        clickable: true,
        el: ".raffle-sec__pagination",
    },
    loop: true,
    autoplay: {
        delay: 5000
    }
});

const gt_b4Swiper = new Swiper('.gt_b4__swiper', {
    effect: 'slide',
    loop: true,
    freeMode: false,
    slidesPerView: 'auto',
    speed: 4000,
  
    // allowTouchMove: false,
  
    autoplay: {
      delay: 0,
  
      disableOnInteraction: false,
      waitForTransition: true,
      reverseDirection: false,
  
    },
    on: {
        // reachEnd: function () {
        //     this.autoplay.stop(); // Stop autoplay
        //     this.params.autoplay.reverseDirection = true; // Reverse direction
        //     this.autoplay.start(); // Restart autoplay with reversed direction
        // },
        // reachBeginning: function () {
        //     if (this.params.autoplay.reverseDirection) {
        //         this.autoplay.stop(); // Stop autoplay
        //         this.params.autoplay.reverseDirection = false; // Reset to forward direction
        //         this.autoplay.start(); // Restart autoplay with forward direction
        //     }
        // }
    }
})

// gt_b4Swiper.on("slideChange", function () {
//     console.log("slide changed");
//     window.setTimeout(() => {
//       swiper.update();
//     }, 50);
//   });


// Переменная для хранения экземпляра Swiper
let raffleGiveawayUpcoming;

// Функция для включения/выключения слайдера
function toggleSwiper() {
    const screenWidth = window.innerWidth;

    if (screenWidth <= 768) {
        // Если ширина экрана меньше или равна 768px, уничтожаем Swiper
        if (raffleGiveawayUpcoming) {
            raffleGiveawayUpcoming.destroy(true, true); // Уничтожение Swiper
            raffleGiveawayUpcoming = null;

            // Убираем классы Swiper, чтобы стилизовать элементы как обычный список
            const swiperContainer = document.querySelector('.swiper.raffle-major');
            swiperContainer.classList.remove('swiper-initialized', 'swiper-horizontal');
            const slides = swiperContainer.querySelectorAll('.swiper-slide');
        }
    } else {
        // Если ширина экрана больше 768px, инициализируем Swiper
        if (!raffleGiveawayUpcoming) {
            raffleGiveawayUpcoming = new Swiper('.swiper.raffle-major', {
                slidesPerView: 'auto',
                spaceBetween: 24,
                speed: 800,
                navigation: {
                    nextEl: '.swiper-navigation-raffle-next',
                    prevEl: '.swiper-navigation-raffle-prev',
                },
            });
        }
    }
}

// Выполняем проверку при загрузке страницы и изменении размера экрана
window.addEventListener('load', toggleSwiper);
window.addEventListener('resize', toggleSwiper);

const raffleGiveawayPrevious = new Swiper('.swiper.raffle-major-previous', {
    slidesPerView: 'auto',
    spaceBetween: 16,  // Значение по умолчанию для экранов до 768px
    speed: 800,        // Скорость всегда будет 800
    grid: {
        rows: 2,       // Два ряда всегда
        fill: 'row',    // Заполнение рядов
    },
    navigation: {
        nextEl: '.swiper-navigation-previous-next',
        prevEl: '.swiper-navigation-previous-prev',
    },
    breakpoints: {
        768: {
            spaceBetween: 24, // Для экранов больше 768px
            speed: 800,        // Скорость всегда будет 800
            grid: {
                rows: 2,       // Два ряда всегда
                fill: 'row',    // Заполнение рядов
            },
        },
    },
});

const animBtns = document.querySelectorAll('.anim-btn');

function throttle(func, limit) {
    let lastFunc;
    let lastRan;
    return function() {
        const context = this;
        const args = arguments;
        if (!lastRan) {
            func.apply(context, args);
            lastRan = Date.now();
        } else {
            clearTimeout(lastFunc);
            lastFunc = setTimeout(function() {
                if ((Date.now() - lastRan) >= limit) {
                    func.apply(context, args);
                    lastRan = Date.now();
                }
            }, limit - (Date.now() - lastRan));
        }
    };
}

animBtns.forEach(animBtn => {
    animBtn.addEventListener('mousemove', throttle((e) => {
        // Get the closest button element in case the event is fired on a child element
        const button = e.target.closest('.anim-btn');
        
        if (!button) return;

        const rect = button.getBoundingClientRect();
        const x = e.clientX - rect.left - animBtn.dataset.animSize / 2;
        const y = e.clientY - rect.top - animBtn.dataset.animSize / 2;
        
        // Apply the adjusted position to the CSS variables on the button element
        button.style.setProperty('--before-left', `${x}px`);
        button.style.setProperty('--before-top', `${y}px`);
    }, 16));

    animBtn.addEventListener('mouseenter', (e) => {
        animBtn.classList.add('anim')
    })
    animBtn.addEventListener('mouseleave', (e) => {
        animBtn.classList.remove('anim')
    })
});

// nums
const numsWrap = document.querySelectorAll('.gt_b2__list')
let numsStatus = false
    if(numsWrap) {
    const nums = document.querySelectorAll('[data-num]')

    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    const iterator = async (numElem, number, initial) => {
        let realNumber = number
        if(number > initial) {
            realNumber = initial
            numsStatus = true
        }

        if(initial > 100000) {
            numElem.textContent = '$' + realNumber.toLocaleString('en-US')
        } else {
            numElem.textContent = realNumber.toLocaleString('en-US')
        }
        
        await sleep(10);
        if(initial > realNumber) {
            if(initial > 100000) {
                iterator(numElem, realNumber + 3500, initial)
            } else {
                iterator(numElem, realNumber + 1, initial)
            }
        } else {
            numsStatus = true
        }
    }
    let options = {
        rootMargin: "0px",
        threshold: 1.0,
      };
      
      let observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if(entry.isIntersecting && !numsStatus) {
                nums.forEach(num => {
                    const initial = num.dataset.num

                    iterator(num, 0, parseInt(initial))
                })
            }
        })
      }, options)

      numsWrap.forEach(numWrap => {
          observer.observe(numWrap)
      })
}

// how it works anim
const cardsContainers = document.querySelectorAll(".gt_b3__items");
cardsContainers.forEach(cardsContainer => {
    if(cardsContainer) {
        const cardsContainerInner = cardsContainer.querySelector(".gt_b3__inner");
        const cardsList = Array.from(cardsContainer.querySelectorAll(".gt_b3__item"));
        const overlay = cardsContainer.querySelector(".overlay");

        const applyOverlayMask = (e) => {
        const overlayEl = e.currentTarget;
        const x = e.pageX - cardsContainer.offsetLeft;
        const y = e.pageY - cardsContainer.offsetTop;

        overlayEl.style = `--opacity: 1; --x: ${x}px; --y:${y}px;`;
        };


        const observer = new ResizeObserver((entries) => {
        entries.forEach((entry) => {
            const cardIndex = cardsList.indexOf(entry.target);
            let width = entry.borderBoxSize[0].inlineSize;
            let height = entry.borderBoxSize[0].blockSize;

            if (cardIndex >= 0) {
            overlay.children[cardIndex].style.width = `${width}px`;
            overlay.children[cardIndex].style.height = `${height}px`;
            }
        });
        });

        const initOverlayCard = (cardEl) => {
        const overlayCard = document.createElement("div");
        overlayCard.classList.add("gt_b3__item");

        overlayCard.style.setProperty('--rgb', cardEl.style.getPropertyValue('--rgb'))
        overlay.append(overlayCard);
        observer.observe(cardEl);
        }

        cardsList.forEach(initOverlayCard);
        cardsContainer.addEventListener("pointermove", applyOverlayMask);
    }
})

const cardsContainers15 = document.querySelectorAll(".gt_b15__items");
cardsContainers15.forEach(cardsContainer => {
    if(cardsContainer) {
        const cardsContainerInner = cardsContainer.querySelector(".gt_b15__inner");
        const cardsList = Array.from(cardsContainer.querySelectorAll(".gt_b15__item"));
        const overlay = cardsContainer.querySelector(".overlay");

        const applyOverlayMask = (e) => {
        const overlayEl = e.currentTarget;
        const x = e.pageX - cardsContainer.offsetLeft;
        const y = e.pageY - cardsContainer.offsetTop;

        overlayEl.style = `--opacity: 1; --x: ${x}px; --y:${y}px;`;
        };


        const observer = new ResizeObserver((entries) => {
        entries.forEach((entry) => {
            const cardIndex = cardsList.indexOf(entry.target);
            let width = entry.borderBoxSize[0].inlineSize;
            let height = entry.borderBoxSize[0].blockSize;

            if (cardIndex >= 0) {
            overlay.children[cardIndex].style.width = `${width}px`;
            overlay.children[cardIndex].style.height = `${height}px`;
            }
        });
        });

        const initOverlayCard = (cardEl) => {
        const overlayCard = document.createElement("div");
        overlayCard.classList.add("gt_b15__item");

        overlayCard.style.setProperty('--rgb', cardEl.style.getPropertyValue('--rgb'))
        overlay.append(overlayCard);
        observer.observe(cardEl);
        }

        cardsList.forEach(initOverlayCard);
        cardsContainer.addEventListener("pointermove", applyOverlayMask);
    }
})

// raffle single
const raffleSections = document.querySelectorAll('.raffle-sec')
raffleSections.forEach(section => {
    const modals = section.querySelectorAll('.raffle-sec__modal')
    const closers = section.querySelectorAll('.raffle-sec__modal-close')
    const handlers = section.querySelectorAll('.raffle-sec__tab')

    handlers.forEach((handler, i) => {
        handler.addEventListener('click', (e) => {
            e.preventDefault()
            
            modals[i].classList.add('active')
            document.querySelector('body').classList.add('no-scroll')
        })
    })

    closers.forEach((closer, i) => {
        closer.addEventListener('click', (e) => {
            e.preventDefault()
            
            modals[i].classList.remove('active')
            document.querySelector('body').classList.remove('no-scroll')
        })
    })
    
    modals.forEach(modal => {
        modal.addEventListener('click', (e) => {
            if(e.target === e.currentTarget) {
                modal.classList.remove('active')
                document.querySelector('body').classList.remove('no-scroll')
            }
        })
    })
})

const faqs = document.querySelectorAll('.raffle-sec__faq-item')
faqs.forEach(faq => {
    faq.querySelector('h3').addEventListener('click', (e) => {
        faq.classList.toggle('active')
    })
})

// animation
function animateGradientAngleInfinitely(element, bg) {
    let angle = 0; // Starting angle
    
    setInterval(() => {
        // Increment the angle by 1 degree
        angle = (angle + 1) % 360; // Ensure it stays within 0 - 359 degrees
        
        // Replace the angle value with the updated one
        const updatedGradient = bg.replace(/(0deg|360deg|[0-9]+deg)/, `${angle}deg`);
        
        // Apply the updated gradient to the element
        element.style.setProperty('--bg', updatedGradient);
    }, 10);
}

const raffleCards = document.querySelectorAll('.raffle-card')
const giveawaysCards = document.querySelectorAll('.giveaway-card')
raffleCards.forEach(raffleCard => {
    const bg = raffleCard.querySelector('.bg')
    const bgHover = raffleCard.querySelector('.bg-hover')


    const cssVarValue = getComputedStyle(bg).getPropertyValue('--bg')
    const trimmedValue = cssVarValue.trim()

    const cssVarValue2 = getComputedStyle(bgHover).getPropertyValue('--bg')
    const trimmedValue2 = cssVarValue2.trim()

    if (trimmedValue) {
        animateGradientAngleInfinitely(bg, trimmedValue)
    }
    if(trimmedValue2) {
        animateGradientAngleInfinitely(bgHover, trimmedValue2)
    }
})

giveawaysCards.forEach(raffleCard => {
    const bg = raffleCard.querySelector('.bg')
    const bgHover = raffleCard.querySelector('.bg-hover')


    const cssVarValue = getComputedStyle(bg).getPropertyValue('--bg')
    const trimmedValue = cssVarValue.trim()

    const cssVarValue2 = getComputedStyle(bgHover).getPropertyValue('--bg')
    const trimmedValue2 = cssVarValue2.trim()

    if (trimmedValue) {
        animateGradientAngleInfinitely(bg, trimmedValue)
    }
    if(trimmedValue2) {
        animateGradientAngleInfinitely(bgHover, trimmedValue2)
    }
})


// gt_b7 swiper
const gt_b7Swiper = new Swiper('.gt_b7__swiper', {
    speed: 800,
    pagination: {
        clickable: true,
        el: ".gt_b7__pagination",
    },
    loop: true,
    breakpoints: {
        320: {
            slidesPerView: 1,
        },
        590: {
            slidesPerView: 2,
            spaceBetween: 17,
        },
        900: {
            slidesPerView: 3,
            spaceBetween: 17,
        },
        1200: {
            slidesPerView: 4,
            spaceBetween: 17,
        },
    }
})

// gt_b7_winners swiper
const gt_b7_winners = new Swiper('.gt_b7_winners__swiper', {
    speed: 800,
    pagination: {
        clickable: true,
        el: ".gt_b7_winners__pagination",
    },
    loop: true,
    breakpoints: {
        320: {
            slidesPerView: 1,
        },
        590: {
            slidesPerView: 2,
            spaceBetween: 17,
        },
        900: {
            slidesPerView: 3,
            spaceBetween: 17,
        },
        1200: {
            slidesPerView: 4,
            spaceBetween: 17,
        },
    }
})

// video buttons
const videoBtns = document.querySelectorAll('.gt_b8__video-btn')
videoBtns.forEach(videoBtn => {
    videoBtn.addEventListener('click', (e) => {
        videoBtn.previousElementSibling.controls = true
        videoBtn.previousElementSibling.play()
        
        videoBtn.remove()
    })
})

const ranges = document.querySelectorAll(".range")

ranges.forEach(range => {
    const value = range.querySelector('.value')
    const slider = range.querySelector('input')
    if(range.closest('.goat-product')) {
    const entries = range.closest('.goat-product').querySelector('.goat-product__entries-quan')
    const ticks = range.querySelectorAll('.sliderticks span')

    const tempSliderValue = slider.value; 
    if(value.textContent.includes('year')) {
        value.textContent = tempSliderValue + ' year';
    } else {
        value.textContent = tempSliderValue + ' mo';
    }
    
    const progress = (tempSliderValue / slider.max) * 100;
    const initalValue = parseInt(entries.textContent) / tempSliderValue
   
    if(!value.textContent.includes('year')) {
        slider.style.background = `linear-gradient(to right, #753BFD ${progress}%, transparent ${progress}%)`;
    }

    slider.addEventListener("input", (event) => {
      let tempSliderValue = event.target.value
      if(tempSliderValue == 0) {
        tempSliderValue = 1
      }

      if(value.textContent.includes('year')) {
        value.textContent = tempSliderValue + ' year';
        } else {
            value.textContent = tempSliderValue + ' mo';
        }

        let progress = (tempSliderValue / slider.max) * 100

        if(value.textContent.includes('year')) {
            if(tempSliderValue - 1 == 0) {
                progress = 0
            }
            if(tempSliderValue - 1 == 1) {
                progress = 50
            }
            if(tempSliderValue - 1 == 2) {
                progress = 100
            }
        }
        
        entries.textContent = initalValue * tempSliderValue
        ticks.forEach((tick, i) => {
        if(i === tempSliderValue / slider.step) {
            tick.classList.add('active')
        } else {
            tick.classList.remove('active')
        }
      })
     
      slider.style.background = `linear-gradient(to right, #753BFD ${progress}%, transparent ${progress}%)`;
    })
}
})

// switchers
const switchers = document.querySelectorAll('.switcher')
switchers.forEach(switcher => {
    const input = switcher.querySelector('input')
    const monthly = document.querySelector('#' + switcher.dataset.monthly)
    const yearly = document.querySelector('#' + switcher.dataset.yearly)

    input.addEventListener('input', (e) => {
        if(input.checked) {
            monthly.style.display = 'none'
            yearly.style.display = 'grid'
        } else {
            monthly.style.display = 'grid'
            yearly.style.display = 'none'
        }
    })
})

const swapElements = (el1, el2) => {
    let parent1 = el1.parentNode;
    let next1 = el1.nextSibling === el2 ? el1 : el1.nextSibling;
    
    el2.replaceWith(el1);
    parent1.insertBefore(el2, next1);
}


// winners tabs
const winnersTabs = document.querySelectorAll('.choice__box button');
winnersTabs.forEach(winnersTab => {
    winnersTab.addEventListener('click', (e) => {
        e.preventDefault();
        winnersTabs.forEach(elem => {
            elem.classList.remove('active');
        });
        const container = document.querySelector('.winners__major.' + winnersTab.dataset.choice);

        // if(winnersTab.dataset.choice === 'major') {
        const prev =  document.querySelector('.winners__major.active')
        prev.classList.remove('active');
            container.classList.add('active');
            setTimeout(() => {
                swapElements(prev, container);
            }, 300);
        // } else {
        //     container.classList.add('active');
        //     document.querySelector('.winners__major.active').classList.remove('active');
        // }

       

        winnersTab.classList.add('active');

        const buttons =  document.querySelectorAll('.btn__item-major');
        buttons.forEach(btn => {
            btn.style.display = 'none'
        })
        document.querySelector('.btn__item-major[data-choice="' + winnersTab.dataset.choice + '"]').style.display = 'flex' 

        
    //     fetch(window.location.origin + '/wp-admin/admin-ajax.php?action=get_winners&paged=0&type=' + winnersTab.dataset.choice)
    //     .then(response => response.json())
    //     .then(data =>  {
    //         const loadMoreBtn = document.querySelector('.btn__item-major');
            
    //         if (data.data.html) {
    //             container.innerHTML = `
    //             <div class="loader"></div>
    //             ${data.data.html}
    //             `;
    //             document.querySelector('.winners__major.active').classList.remove('active');
    //             container.classList.add('active');

    //             if(data.data.isLastPage) {
    //                 loadMoreBtn.style.display = 'none'
    //             } else {
    //                 loadMoreBtn.style.display = 'flex'
    //             }
    //         }

    //         if (loadMoreBtn) {
    //             loadMoreBtn.dataset.paged = 1
    //             loadMoreBtn.dataset.choice = winnersTab.dataset.choice;
    //         }
    //     })
    })
})

// winners more
const winnersMoreBtns = document.querySelectorAll('.btn__item-major')
winnersMoreBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault()

        btn.dataset.paged = parseInt(btn.dataset.paged) + 1
        const container = document.querySelector('.winners__major.' + btn.dataset.choice)
        container.classList.add('loading')

        fetch(window.location.origin + '/wp-admin/admin-ajax.php?action=get_winners&paged=' + btn.dataset.paged + '&type=' + btn.dataset.choice)
        .then(response => response.json())
        .then(data =>  {
            container.classList.remove('loading')
            if(data.data.html) {
                container.innerHTML += data.data.html
            }
            
            if(data.data.isLastPage) {
                btn.style.display = 'none'
            }
        })
    })
})

//  gt_b11 swiper

const gt_b11Swiper = new Swiper('.swiper-block', {
  pagination: {
    el: '.featured-offers .swiper-pagination',
    clickable: true
  },
    slidesPerView: 4,
  
    autoplay: {
    delay: 5000,
    },

    breakpoints: {
        0: {
            slidesPerView: 2,
            spaceBetween: 0,
            slideToClickedSlide: true,
        },

        768: {
            slidesPerView: 4,
            spaceBetween: 0,
            slideToClickedSlide: true,
        }
    }
})

// Code For Feedback Reason Select into Modal
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('feedback-select');
    if (select) {
        select.addEventListener('change', function () {
            Array.from(this.options).forEach(option => {
                option.removeAttribute('selected');
                option.style.color = "";
            });

            const selectedOption = this.options[this.selectedIndex];
            selectedOption.setAttribute('selected', 'selected');
            selectedOption.style.color = "#DEFF31";

            if (this.value === "") {
                this.style.color = "#9C9C9C";
            } else {
                this.style.color = "#FFFFFF";
            }
        });

        if (select.value === "") {
            select.style.color = "#9C9C9C";
        } else {
            select.style.color = "#FFFFFF";
        }

        Array.from(select.options).forEach(option => {
            if (option.value === select.value) {
                option.setAttribute('selected', 'selected');
                option.style.color = "#DEFF31";
            } else {
                option.removeAttribute('selected');
                option.style.color = "";
            }
        });
    }
});

// Partners Discount
document.addEventListener('DOMContentLoaded', () => {
    const discountContainer = document.querySelector('.goat-partners-discount');
    
    if (!discountContainer) {
        return;
    }
    const couponItems = document.querySelectorAll('.coupon-code');
    const codeCopiedElement = document.querySelector('.code-copied');
    const codeCopiedSpan = codeCopiedElement.querySelector('span');
  
    couponItems.forEach(item => {
      const span = item.querySelector('span');
      const svg = item.querySelector('svg'); 
  
      if (svg && span) {
        svg.addEventListener('click', () => {
          const textToCopy = span.textContent.trim();
  
          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(textToCopy).then(() => {
              codeCopiedSpan.textContent = textToCopy;
              codeCopiedElement.classList.add('active');
  
              setTimeout(() => {
                codeCopiedElement.classList.remove('active');
              }, 3000);
            }).catch(err => {
              console.error('Ошибка копирования: ', err);
            });
          } else {
            const textarea = document.createElement('textarea');
            textarea.value = textToCopy;
            document.body.appendChild(textarea);
            textarea.select();
            try {
              document.execCommand('copy');
              codeCopiedSpan.textContent = textToCopy;
              codeCopiedElement.classList.add('active');
  
              setTimeout(() => {
                codeCopiedElement.classList.remove('active');
              }, 3000);
            } catch (err) {
              console.error('Ошибка копирования: ', err);
            }
            document.body.removeChild(textarea);
          }
        });
      }
    });
});

// Open Wrapper Box with Coupons For Account/Partners Discount

document.addEventListener('DOMContentLoaded', () => {
    const discountContainer = document.querySelector('.goat-partners-discount');
    if (!discountContainer) {
        return;
    }
    const items = document.querySelectorAll('.goat-partners-discount__item');
  
    items.forEach(item => {
      const wrapper = item.querySelector('.goat-partners-discount__item-wrapper');
      if (!wrapper) return; 
      const box = wrapper.querySelector('.goat-partners-discount__item-box');
      const closeButton = wrapper.querySelector('.goat-partners-discount__item-box-close'); 
  
      item.addEventListener('click', (event) => {
        if (wrapper) {
          wrapper.classList.add('active');
          event.stopPropagation();
        }
      });
  
      // Клик на wrapper - удаляем active
      wrapper.addEventListener('click', (event) => {
        console.log('Клик на wrapper:', event.target);
        if (!box.contains(event.target)) {
          wrapper.classList.remove('active');
          event.stopPropagation();
        }
      });
  

      if (closeButton) {
        closeButton.addEventListener('click', (event) => {
          wrapper.classList.remove('active'); 
          event.stopPropagation();
        });
      }
    });
  
    document.addEventListener('click', (event) => {
      const activeWrapper = document.querySelector('.goat-partners-discount__item-wrapper.active');
      if (activeWrapper) {
        const box = activeWrapper.querySelector('.goat-partners-discount__item-box');
        if (!box.contains(event.target)) {
          activeWrapper.classList.remove('active');
        }
      }
    });
  });

//Toggle for Giveaways page Tabs

  document.addEventListener("DOMContentLoaded", function () {
    const raffleContainer = document.querySelector('section.goat-raffles');
    if (!raffleContainer) {
        return;
    }
    const upcomingButton = document.querySelector(".goat-raffles__button.upcoming");
    const previousButton = document.querySelector(".goat-raffles__button.previous");
    const upcomingSection = document.querySelector("section.goat-raffles-upcoming");
    const previousSection = document.querySelector("section.goat-raffles-previous");

    function toggleActive(buttonToActivate, sectionToActivate, buttonToDeactivate, sectionToDeactivate) {
        buttonToActivate.classList.add("active");
        sectionToActivate.classList.add("active");

        buttonToDeactivate.classList.remove("active");
        sectionToDeactivate.classList.remove("active");
    }

    // Добавляем события на кнопки
    upcomingButton.addEventListener("click", function () {
        toggleActive(upcomingButton, upcomingSection, previousButton, previousSection);
    });

    previousButton.addEventListener("click", function () {
        toggleActive(previousButton, previousSection, upcomingButton, upcomingSection);
    });
});

//Toggle for Edit Account Tabs

document.addEventListener("DOMContentLoaded", function(){
    const profileContainer = document.querySelector('.goat-account-edit-profile');
    if (!profileContainer) {
        return;
    }
    const editButton = document.querySelector(".goat-account-edit-profile__button.edit");
    const passwordButton = document.querySelector(".goat-account-edit-profile__button.password");
    const editForm = document.querySelector("form.edit-account");
    const passwordForm = document.querySelector("form.change-password");

    function toggleActive(buttonToActivate, sectionToActivate, buttonToDeactivate, sectionToDeactivate) {
        buttonToActivate.classList.add("active");
        sectionToActivate.classList.add("active");

        buttonToDeactivate.classList.remove("active");
        sectionToDeactivate.classList.remove("active");
    }

    editButton.addEventListener("click", function() {
        toggleActive(editButton,editForm,passwordButton,passwordForm);
        let url = new URL(window.location.href);
        url.search = ""; // Removes everything after "?"
        window.history.pushState({}, "", url);
    });

    passwordButton.addEventListener("click", function() {
        toggleActive(passwordButton,passwordForm,editButton,editForm)
    });
    const params = new URLSearchParams(window.location.search);

    if (params.get("tab") === "change-password") {
        passwordButton.click()
    }
})

// Code For Select into Account/Edit Profile
document.addEventListener('DOMContentLoaded', function () {
    const profileContainer = document.querySelector('.goat-account-edit-profile');
    if (!profileContainer) {
        return;
    }
    const select = document.getElementById('account_state');
    if (select) {
        select.addEventListener('change', function () {
            Array.from(this.options).forEach(option => {
                option.removeAttribute('selected');
                option.style.color = "";
            });
    
            const selectedOption = this.options[this.selectedIndex];
            selectedOption.setAttribute('selected', 'selected');
            selectedOption.style.color = "#DEFF31";
    
            if (this.value === "") {
                this.style.color = "#9C9C9C";
                this.style.backgroundColor = "#454242"; 
            } else {
                this.style.color = "#FFFFFF";
                this.style.backgroundColor = "#1e1e1e";
            }
        });
    
        if (select.value === "") {
            select.style.color = "#9C9C9C";
            select.style.backgroundColor = "#454242"; 
        } else {
            select.style.color = "#FFFFFF";
            select.style.backgroundColor = "#1e1e1e"; 
        }
    
        Array.from(select.options).forEach(option => {
            if (option.value === select.value) {
                option.setAttribute('selected', 'selected');
                option.style.color = "#DEFF31";
            } else {
                option.removeAttribute('selected');
                option.style.color = "";
            }
        });
    }
});

// Change input type according to svg icon on Edit Account

document.addEventListener('DOMContentLoaded', () => {
    const profileContainer = document.querySelector('.goat-account-edit-profile');
    if (!profileContainer) {
        return;
    }
    document.querySelectorAll('form.change-password .woocommerce-form-row').forEach(row => {
        const input = row.querySelector('input[type="password"], input[type="text"]'); // Поле ввода
        const showPass = row.querySelector('.show-pass');
        const hidePass = row.querySelector('.hide-pass');

        if (input && showPass && hidePass) {
            hidePass.classList.add('active'); 
            showPass.classList.remove('active');
            input.type = 'password'; 

            // Скрыть пароль
            hidePass.addEventListener('click', () => {
                input.type = 'text'; 
                hidePass.classList.remove('active'); 
                showPass.classList.add('active'); 
            });

            showPass.addEventListener('click', () => {
                input.type = 'password'; 
                showPass.classList.remove('active'); 
                hidePass.classList.add('active'); 
            });
        }
    });
});

// Change input type according to svg icon in Login Modal

document.addEventListener('DOMContentLoaded', () => {
    const loginModal = document.querySelector('.goat-login-modal');
    if (!loginModal) {
        return;
    }
    document.querySelectorAll('form.woocommerce-form-login .woocommerce-form-row').forEach(row => {
        const input = row.querySelector('input[type="password"], input[type="text"]'); // Поле ввода
        const showPass = row.querySelector('.show-pass');
        const hidePass = row.querySelector('.hide-pass');

        if (input && showPass && hidePass) {
            hidePass.classList.add('active'); 
            showPass.classList.remove('active');
            input.type = 'password'; 

            // Скрыть пароль
            hidePass.addEventListener('click', () => {
                input.type = 'text'; 
                hidePass.classList.remove('active'); 
                showPass.classList.add('active'); 
            });

            showPass.addEventListener('click', () => {
                input.type = 'password'; 
                showPass.classList.remove('active'); 
                hidePass.classList.add('active'); 
            });
        }
    });
});

// Change input type according to svg icon in Reset Password Modal

document.addEventListener('DOMContentLoaded', () => {
    const loginModal = document.querySelector('.goat-login-modal');
    if (!loginModal) {
        return;
    }
    document.querySelectorAll('form.lost_reset_password .woocommerce-form-row').forEach(row => {
        const input = row.querySelector('input[type="password"], input[type="text"]'); // Поле ввода
        const showPass = row.querySelector('.show-pass');
        const hidePass = row.querySelector('.hide-pass');

        if (input && showPass && hidePass) {
            hidePass.classList.add('active'); 
            showPass.classList.remove('active');
            input.type = 'password'; 

            // Скрыть пароль
            hidePass.addEventListener('click', () => {
                input.type = 'text'; 
                hidePass.classList.remove('active'); 
                showPass.classList.add('active'); 
            });

            showPass.addEventListener('click', () => {
                input.type = 'password'; 
                showPass.classList.remove('active'); 
                hidePass.classList.add('active'); 
            });
        }
    });
});

// Validation for New Password and Confirm New Password

document.addEventListener('DOMContentLoaded', function () {
    const profileContainer = document.querySelector('.goat-account-edit-profile, body.woocommerce-lost-password');
    if (!profileContainer) {
        return;
    }
    
    const passwordField = document.querySelector('#password_1');
    const confirmPasswordField = document.querySelector('#password_2');

    let confirmFocused = false;

    const validatePasswords = () => {
        const passwordValue = passwordField.value.trim(); 
        const confirmPasswordValue = confirmPasswordField.value.trim();

        if (!confirmFocused || passwordValue === '') {
            confirmPasswordField.classList.remove('error', 'success');
            return;
        }

        if (passwordValue === confirmPasswordValue) {
            confirmPasswordField.classList.remove('error');
            confirmPasswordField.classList.add('success'); 
        } else {
            confirmPasswordField.classList.remove('success');
            confirmPasswordField.classList.add('error'); 
        }
    };

    confirmPasswordField.addEventListener('input', validatePasswords);
    passwordField.addEventListener('input', validatePasswords);
    confirmPasswordField.addEventListener('focus', () => {
        confirmFocused = true; 
        validatePasswords();
    });
});

if (document.querySelector('.goat-login-modal')) {
    document.querySelectorAll('.btn-login').forEach(function(button) {
        button.addEventListener('click', function() {
          const modal = document.querySelector('.goat-login-modal');
          if (modal) {
            modal.classList.add('active');
          }
        });
      });
  
    document.querySelectorAll('.goat-login-modal__main-close, .goat-login-modal__reset-close, .goat-login-modal__sent-close').forEach(function(closeButton) {
      closeButton.addEventListener('click', function() {
        const modal = closeButton.closest('.goat-login-modal');
        modal.classList.remove('active');
      });
    });
  
    document.querySelectorAll('.goat-login-modal').forEach(function(modal) {
      modal.addEventListener('click', function(event) {
        if (event.target === modal) {
          modal.classList.remove('active');
        }
      });
    });
  
    document.querySelectorAll('.goat-login-modal__main .lost_password button').forEach(function(button) {
      button.addEventListener('click', function(event) {
        event.preventDefault();
        const modal = button.closest('.goat-login-modal');
        modal.querySelector('.goat-login-modal__main').classList.remove('active');
        modal.querySelector('.goat-login-modal__reset').classList.add('active');
      });
    });
  
    document.querySelectorAll('.goat-login-modal__reset .remember-pass__login').forEach(function(button) {
      button.addEventListener('click', function(event) {
        event.preventDefault();
        const modal = button.closest('.goat-login-modal');
        modal.querySelector('.goat-login-modal__reset').classList.remove('active');
        modal.querySelector('.goat-login-modal__main').classList.add('active');
      });
    });
  }

// Single Product Page Hover On Icon 2

document.addEventListener("DOMContentLoaded", () => {
    const raffleSecSeeds = document.querySelectorAll(".raffle-sec__seed");

    raffleSecSeeds.forEach((raffleSecSeed) => {
        const icon2 = raffleSecSeed.querySelector(".icon-2");
        const hovered = raffleSecSeed.querySelector(".hovered");

        if (icon2 && hovered) {
            let timer;

            const addActiveClass = () => {
                hovered.classList.add("active");
                clearTimeout(timer);
            };

            const removeActiveClass = () => {
                timer = setTimeout(() => {
                    hovered.classList.remove("active");
                }, 500);
            };

            // События мыши
            icon2.addEventListener("mouseenter", addActiveClass);
            icon2.addEventListener("mouseleave", removeActiveClass);
            hovered.addEventListener("mouseenter", addActiveClass);
            hovered.addEventListener("mouseleave", removeActiveClass);

            // События для сенсорных экранов
            icon2.addEventListener("touchstart", addActiveClass);
            hovered.addEventListener("touchstart", addActiveClass);
            icon2.addEventListener("touchend", removeActiveClass);
            hovered.addEventListener("touchend", removeActiveClass);
        }
    });
});


document.addEventListener('DOMContentLoaded', () => {
    const entries = document.querySelector('.entries');
    if (!entries) return;
    const copyButtons = entries.querySelectorAll('.row__nonce-copy, .row__ceed-copy');
    const codeCopiedIndicator = entries.querySelector('.code-copied');

    copyButtons.forEach(button => {
        button.addEventListener('click', () => {
            const textToCopy = button.textContent.trim();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(textToCopy)
                    .then(() => showCopiedIndicator(codeCopiedIndicator))
                    .catch(err => console.error('Ошибка при копировании текста: ', err));
            } else {
                fallbackCopyTextToClipboard(textToCopy);
                showCopiedIndicator(codeCopiedIndicator);
            }
        });
    });
    function showCopiedIndicator(indicator) {
        if (!indicator) return;
        indicator.classList.add('active');
        setTimeout(() => {
            indicator.classList.remove('active');
        }, 2000);
    }
    function fallbackCopyTextToClipboard(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        document.body.appendChild(textarea);
        textarea.select();
        try {
            document.execCommand('copy');
        } catch (err) {
            console.error('Не удалось скопировать текст: ', err);
        }
        document.body.removeChild(textarea);
    }
});


// My Account Dashboard Popups
const dashboard = document.querySelector('.dashboard');
if (dashboard) {
    // Upload Avatar Popup
    const photoLink = dashboard.querySelector('.user__photo-link');
    const upload = dashboard.querySelector('.dashboard__upload');
    const closeBtn = dashboard.querySelector('.dashboard__upload-close');
    const cancelBtn = dashboard.querySelector('.dashboard__upload-btn-cancel');

    if (photoLink && upload) {
        photoLink.addEventListener('click', () => {
            upload.classList.add('active');
        });
    }

    if (closeBtn && cancelBtn && upload) {
        [closeBtn, cancelBtn].forEach(btn => {
            btn.addEventListener('click', () => {
                upload.classList.remove('active');
            });
        });
    }

    if (upload) {
        upload.addEventListener('click', (event) => {
            if (event.target === upload) {
                upload.classList.remove('active');
            }
        });
    }

    document.querySelectorAll('.dashboard__upload-btn-attach, .dashboard__upload-btn-change').forEach(button => {
        button.addEventListener('click', function () {
            const input = document.querySelector('.dashboard__upload-attach-input');
            if (input) {
                input.click();
            }
        });
    });

    // Preview Photo/Check Size/Drag and Drop/Toggle Classes for Buttons
    const label = document.getElementById('upload-label');
    const input = label.querySelector('.dashboard__upload-attach-input');
    const preview = label.querySelector('#preview-image');
    const attachBtn = document.querySelector('.dashboard__upload-btn-attach');
    const saveBtn = document.querySelector('.dashboard__upload-btn-save');
    const cancelButton = document.querySelector('.dashboard__upload-btn-cancel');
    const changeButton = document.querySelector('.dashboard__upload-btn-change');
    let isValid = false;

    function validateImage(file, callback) {
        const maxSizeMB = 5;
        const minWidth = 250;
        const minHeight = 250;
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    
        if (!allowedTypes.includes(file.type)) {
            alert('Invalid file type! Only images are allowed (JPEG, PNG, GIF).');
            isValid = false;
            return;
        }
    
        const fileExtension = file.name.split('.').pop().toLowerCase();
        if (!allowedExtensions.includes(fileExtension)) {
            alert('Invalid file extension! Only JPEG, PNG, and GIF are allowed.');
            isValid = false;
            return;
        }
    
        if (file.size > maxSizeMB * 1024 * 1024) {
            alert('File size exceeds 5 MB!');
            isValid = false;
            return;
        }
    
        const img = new Image();
        img.onload = function () {
            if (img.width < minWidth || img.height < minHeight) {
                alert('Image dimensions must be at least 250x250 pixels!');
                isValid = false;
                return;
            }
            isValid = true;
            callback(); 
        };
        img.onerror = function () {
            alert('Invalid image file!');
            isValid = false;
            return;
        };
        img.src = URL.createObjectURL(file);
    }

    function toggleButtons(imageUploaded) {
        if (imageUploaded) {
            attachBtn.classList.remove('active');
            cancelButton.classList.remove('active');
            saveBtn.classList.add('active');
            changeButton.classList.add('active');
        } else {
            attachBtn.classList.add('active');
            cancelButton.classList.add('active');
            saveBtn.classList.remove('active');
            changeButton.classList.remove('active');
        }
    }

    function previewImageUpload(event) { 
        const file = event.target.files ? event.target.files[0] : event.dataTransfer.files[0];
        if (file) {
            validateImage(file, () => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    label.classList.add('image-added');
                    toggleButtons(true); 
                };
                reader.readAsDataURL(file);
            });
        } else {
            preview.style.display = 'none';
            preview.src = '';
            label.classList.remove('image-added');
            toggleButtons(false);
        }
    }

    // Drag & Drop
    label.addEventListener('dragover', (e) => {
        e.preventDefault();
        label.classList.add('drag-over');
    });

    label.addEventListener('dragleave', () => {
        label.classList.remove('drag-over');
    });

    label.addEventListener('drop', (e) => {
        e.preventDefault();
        label.classList.remove('drag-over');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            input.files = files;
            previewImageUpload({ target: input });
        }
    });

    // Pick Avatar Popup
    const avatarLink = dashboard.querySelector('.user__avatar-link');
    const avatarInner = dashboard.querySelector('.user__pick-avatar-inner');
    if (avatarLink && avatarInner) {
        avatarLink.addEventListener('click', () => {
            avatarInner.classList.toggle('active');
        });
        document.addEventListener('click', (event) => {
            if (!avatarInner.contains(event.target) && event.target !== avatarLink) {
                avatarInner.classList.remove('active');
            }
        });
    }

    saveBtn.addEventListener('click', (e) => {
        e.preventDefault();
    
        if(!isValid) return

        document.querySelector('body').classList.add('goat-loading')
        const fileInput = document.querySelector('.dashboard__upload-attach-input')
        const file = fileInput.files[0]
        const formData = new FormData()
        formData.append('custom-avatar', file)
        formData.append('action', 'upload_custom_avatar')
    
        fetch(window.location.origin + '/wp-admin/admin-ajax.php', {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
        })
        .then((response) => response.json())
        .then((data) => {
            document.querySelector('body').classList.remove('goat-loading')
            if (data.success) {
                if(data.data.url) {
                    preview.style.display = 'none';
                    preview.src = '';
                    label.classList.remove('image-added');
                    toggleButtons(false);
                    upload.classList.remove('active');

                    document.querySelector('.user__pic img').removeAttribute('srcset')
                    document.querySelector('.user__pic img').src = window.location.origin + data.data.url
                }
            } else {
            }
        })
        .catch((error) => {
            document.querySelector('body').classList.remove('goat-loading')
            console.error('Error:', error)
        })
    })

    const radioBtns = document.querySelectorAll('[name="selected_avatar"]')
    radioBtns.forEach(radioBtn =>  {
        radioBtn.addEventListener('change', (e) => {
            document.querySelector('body').classList.add('goat-loading')
            const fileUrl = radioBtn.value.replace(window.location.origin, '/')
            if(radioBtn.checked) {
                const formData = new FormData()
                formData.append('avatar_url', fileUrl)
                formData.append('action', 'set_prebuilt_avatar')
            
                fetch(window.location.origin + '/wp-admin/admin-ajax.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                })
                .then((response) => response.json())
                .then((data) => {
                    document.querySelector('body').classList.remove('goat-loading')
                    if (data.success) {
                        if(data.data.url) {
                            document.querySelector('.user__pic img').removeAttribute('srcset')
                            document.querySelector('.user__pic img').src = window.location.origin + data.data.url
                        }
                    } else {
                    }
                })
                .catch((error) => {
                    document.querySelector('body').classList.remove('goat-loading')
                    console.error('Error:', error)
                })
            }
        })
    })
}
const menuItems = document.querySelectorAll('.header .container ul.menu li.menu-item');

// Show submenu on hover
menuItems.forEach(item => {

    item.addEventListener('mouseover', () => {
        // Hide all submenus
        menuItems.forEach(otherItem => {
            if (otherItem !== item) {

                const otherSubMenu = otherItem.querySelector('.sub-menu');
                if (otherSubMenu) {
                    otherItem.classList.remove('hover');
                    otherSubMenu.style.display = 'none';
                }
            }
        });

        const subMenu = item.querySelector('.sub-menu');
        // Show the hovered item's submenu
        if (subMenu) {
            item.classList.add('hover');
            subMenu.style.display = 'block';
        }
    });
});

// Hide submenu when clicking outside the menu
document.addEventListener('click', (event) => {
    if (!event.target.closest('.header ul.menu')) {
        menuItems.forEach(item => {
            const subMenu = item.querySelector('.sub-menu');
            if (subMenu) {
                item.classList.remove('hover');
                subMenu.style.display = 'none';
            }
        });
    }
});


