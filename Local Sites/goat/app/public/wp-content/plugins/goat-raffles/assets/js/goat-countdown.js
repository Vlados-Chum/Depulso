class RealTimeTimer {
    constructor(selector, startDate, endDate, raffleId, nonce, isSingle) {
        this.elements = document.querySelectorAll(selector)
        this.timers = []
        this.startDate = startDate
        this.endDate = endDate
        this.isSingle = isSingle
        this.raffleId = raffleId
        this.nonce = nonce
        this.init()
    }

    init() {
        this.elements.forEach(element => {
            const startDateAttr = new Date(this.startDate);
            const endDateAttr = new Date(this.endDate)
            if (startDateAttr && endDateAttr) {
                const startDate = new Date(startDateAttr)
                const endDate = new Date(endDateAttr)

                this.timers.push({
                    element,
                    startDate,
                    endDate,
                    interval: null
                })

                this.startTimer(this.timers.length - 1)
            }
        })
    }

    startTimer(index) {
        const timer = this.timers[index]
        const { element, startDate, endDate } = timer

        timer.interval = setInterval(() => {
            let date = new Date();
            let timezoneOffset = date.getTimezoneOffset();
            let pstOffset = 660; // this is the offset for the Pacific Standard Time timezone
            const now = new Date(date.getTime() + (pstOffset + timezoneOffset) * 60 * 1000);
            


            if (now < startDate) {
                // Timer hasn't started yet
                const timeUntilStart = this.getTimeDifference(now, startDate)
                element.innerHTML = `${this.formatTime(timeUntilStart)}`;
                if(countdown_info.status_selector) {
                    element.closest(countdown_info.item_selector).querySelector(countdown_info.status_selector).textContent = countdown_info.not_started_status
                }
                
                if(countdown_info.deny_accessing_button && countdown_info.button_selector) {
                    // element.closest(countdown_info.item_selector).querySelector(countdown_info.button_selector).classList.add('disabled')
                }
            } else if (now >= startDate && now < endDate) {
                // Timer is running
                const timeLeft = this.getTimeDifference(now, endDate)
                // console.log(timeLeft)
                // if(timeLeft.days < 0 || timeLeft.hours < 0 || timeLeft.minutes < 0 || timeLeft.seconds < 0) {
                //      element.innerHTML = `${this.formatTime({days:0, hours:0, minutes: 0, seconds: 0})}`
                // } else {
                //   element.innerHTML = `${this.formatTime(timeLeft)}`
                // }
                    
                element.innerHTML = `${this.formatTime(timeLeft)}`
                if(!document.querySelector('.raffle-winner .raffle-winner__content')) {
                    if(parseInt(timeLeft.seconds) == 1 && timeLeft.minutes == 0 && timeLeft.hours == 0 && timeLeft.days == 0 && this.isSingle) {
                        // document.querySelector('.raffle-winner video').style.display = 'block'
                        // document.querySelector('.raffle-winner video').play()
                        // document.querySelector('.raffle-winner video').setAttribute('playsinline', true)
                        // document.querySelector('.raffle-winner video').setAttribute('autoplay', true)
                      
                        document.querySelector('.raffle-winner').classList.add('active')
                        if(document.querySelector('.raffle-sec__packages')) {
                            document.querySelector('.raffle-sec__packages').remove()
                        }

                        const loader = document.querySelector('.raffle-winner .loader')
                            loader.style.display = 'block'
                            // Perform AJAX request to save the claimed prize
                            fetch(window.location.origin + '/wp-admin/admin-ajax.php', {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/x-www-form-urlencoded"
                                },
                                body: new URLSearchParams({
                                    action: "get_winner_html", // WordPress action hook
                                    id: this.raffleId,
                                    nonce: this.nonce
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    document.querySelector('.raffle-winner-content-loading').remove()
                                    document.querySelector('.raffle-winner__body').innerHTML += data.data.html
    
                                    const winnerClose = document.querySelector('.raffle-winner__close')
                                    winnerClose.addEventListener('click', (e) => {
                                        e.preventDefault()
    
                                        document.querySelector('.raffle-winner').classList.remove('active')
                                    })
                                } else {
                                    console.error("Error getting winner");
                                }
                            })
                            .catch(error => {
                                console.error("Error getting winner:", error);
                            })
                        // document.querySelector('.raffle-winner video').play()
                    }

                    // if(parseInt(timeLeft.seconds) > 0 && parseInt(timeLeft.seconds) < 2 && timeLeft.minutes == 0 && timeLeft.hours == 0 && timeLeft.days == 0) {
                    //     // document.querySelector('.raffle-anim').classList.remove('active')
                    //     window.location.reload()
                    // }
                }
                if(countdown_info.status_selector) {
                    element.closest(countdown_info.item_selector).querySelector(countdown_info.status_selector).textContent = countdown_info.open_status
                }

                if(countdown_info.deny_accessing_button && countdown_info.button_selector) {
                    // element.closest(countdown_info.item_selector).querySelector(countdown_info.button_selector).classList.remove('disabled')
                }
            } else {
                // Timer has ended
                element.classList.add('disabled')
                if(document.querySelector('.raffle-sec__valued')) {
                    document.querySelector('.raffle-sec__valued').classList.add('disabled')
                }
                if(document.querySelector('.raffle-sec__closed')) {
                    document.querySelector('.raffle-sec__closed').classList.remove('hidden')
                }

                element.innerHTML = `${this.formatTime({days:0, hours:0, minutes: 0, seconds: 0})}`


                if(countdown_info.card_statuses) {
                    element.closest(countdown_info.item_selector).classList.add('over')
                }
                if(countdown_info.status_selector) {
                    element.closest(countdown_info.item_selector).querySelector(countdown_info.status_selector).textContent = countdown_info.closed_status
                }

                if(countdown_info.deny_accessing_button && countdown_info.button_selector) {
                    // element.closest(countdown_info.item_selector).querySelector(countdown_info.button_selector).classList.add('disabled')
                }
                
                clearInterval(timer.interval)
            }
        }, 1000)
    }

    getTimeDifference(start, end) {
        const totalSeconds = Math.floor((end - start) / 1000)
        const days = Math.floor(totalSeconds / 86400)
        const hours = Math.floor((totalSeconds % 86400) / 3600)
        const minutes = Math.floor((totalSeconds % 3600) / 60)
        const seconds = totalSeconds % 60
        return { days, hours, minutes, seconds }
    }

    formatTime({ days, hours, minutes, seconds }) {
        if(this.isSingle) {
            return `<div><div class="num"><span>${days}</span></div> Days</div> <div><div class="num"><span>${hours}</span></div> Hours</div> <div><div class="num"><span>${minutes}</span></div> Mins</div> <div><div class="num"><span>${seconds}</span></div> Sec</div>`
        } else {
            return `${days}d : ${hours}h : ${minutes}m : ${seconds}s`
        }
    }
}