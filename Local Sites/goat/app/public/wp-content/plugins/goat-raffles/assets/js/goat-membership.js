class MembershipHandler {
    constructor() {
        this.membershipButton = document.querySelector('#goat-membership-unsubscribe')
        this.membershipCardDetailsBtn = document.querySelector('#goat-membership-card-details')
        this.membershipModal = document.querySelector('.goat-membership-modal')
        this.membershipSteps = document.querySelectorAll('.goat-membership-modal__step')
        this.membershipPasswordBtn = document.querySelector('.goat-membership-modal__password button')
        this.membershipPasswordInput = document.querySelector('.goat-membership-modal__password input')
        this.membershipError = document.querySelector('.goat-membership-modal__password .error')
        this.membershipStayBtn = document.querySelector('#goat-membership-stay')
        this.membershipForfeitBtn = document.querySelector('#goat-membership-forfeit')
        this.membershipSaleBtn = document.querySelector('#goat-membership-sale')
        this.membershipPostpurchaseCancel = document.querySelector('#goat-membership-postpurchase-cancel')
        // this.membershipSaleStatus = document.querySelector('#goat-membership-sale-status')
        // this.membershipSaleHome = document.querySelector('#goat-membership-sale-home')
        this.membershipCancelBtn = document.querySelector('#goat-membership-cancel')
        this.membershipTerminateBtn = document.querySelector('#goat-membership-terminate')
        this.membershipDowngradeNo = document.querySelector('#goat-downgrade-no')
        this.cancelError = document.querySelector('.goat-membership-modal__cancel .error')
        this.membershipFeedbackBtn = document.querySelector('#goat-membership-feedback')
        this.membershipVIPCancelBtn = document.querySelector('#goat-membership-vip-cancel')
        this.closeBtn = document.querySelector('.goat-membership-modal__close')
        this.init()
    }

    init() {
        if(this.membershipButton) {
            this.membershipButton.addEventListener('click', (e) => {this.showModal(e); this.changeStep({ preventDefault: () => {} }, 0)})
        }
        
		if(this.membershipPasswordBtn) {
        this.membershipPasswordBtn.addEventListener('click', () => this.handlePassword())
		}
		if(this.membershipStayBtn) {
        this.membershipStayBtn.addEventListener('click', (e) => this.stayMembership(e))
		}
        
        if(document.querySelector('.goat-membership-modal__downgrade')) {
            this.membershipDowngradeNo.addEventListener('click', (e) => this.changeStep(e, 2))
        }

		if(this.membershipForfeitBtn) {
        this.membershipForfeitBtn.addEventListener('click', (e) => {
            if(document.querySelector('.goat-membership-modal__downgrade')) {
                this.changeStep(e, 6)
            } else {
                this.changeStep(e, 2)
            }
        })
		}
		
		if(this.membershipCancelBtn) {
        	this.membershipCancelBtn.addEventListener('click', (e) => this.changeStep(e, 7))
		}
		
			
		if(this.membershipFeedbackBtn) {
        	this.membershipFeedbackBtn.addEventListener('click', (e) => this.handleFeedback(e))
		}

		if(this.membershipSaleBtn) {
        	this.membershipSaleBtn.addEventListener('click', (e) => this.handleSale(e))
		}
		
		if(this.membershipTerminateBtn) {
        	this.membershipTerminateBtn.addEventListener('click', (e) => this.handleCancel(e))
		}
		
		if(this.membershipCardDetailsBtn) {
		 this.membershipCardDetailsBtn.addEventListener('click', (e) => {this.showModal(e); this.changeStep(e, 4); this.updateCardDetails()})
		}
		
		if(this.membershipPostpurchaseCancel) {
        this.membershipPostpurchaseCancel.addEventListener('click', (e) => {
            if(document.querySelector('.goat-membership-modal__vip-offer')) {
                this.changeStep(e, 9)
            } else {
                window.location.href = window.location.origin
            }
        })
		}
		if(this.membershipVIPCancelBtn) {
        	this.membershipVIPCancelBtn.addEventListener('click', (e) =>  window.location.href = window.location.origin)
		}

        if(this.closeBtn) {
            this.closeBtn.addEventListener('click', (e) => {
                e.preventDefault()

                this.membershipModal.classList.remove('active')
            })

            this.membershipModal.addEventListener('click', (e) => {
                if(e.target === e.currentTarget) {
                    this.membershipModal.classList.remove('active')
                }
            })
        }
    }

    // async handleTrial(e) {
    //     e.preventDefault()

        // const response = await fetch(goatInfoMembership.ajax_url + '?action=trial_subscription', {
        //     method: 'GET',
        //     headers: {
        //         'Content-Type': 'application/json',
        //     },
        // }).then(response => response.json())
   
        // if (response.success) {
        //     this.membershipSaleStatus.textContent = response.data.message
        //     this.membershipSaleHome.style.display = 'block'
        //     document.querySelector('.goat-membership-modal__offer-btns').style.display = 'none'
        // }
    // }

    async handleSale(e) {
        e.preventDefault()

        document.querySelector('body').classList.add('goat-loading')
        document.querySelector('html').classList.add('goat-loading')

        const response = await fetch(goatInfoMembership.ajax_url + '?action=sale_subscription', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
            },
        }).then(response => response.json())
   

        if (response.success) {
            window.location.href = window.location.origin
        } else {
            document.querySelector('body').classList.remove('goat-loading')
            document.querySelector('html').classList.remove('goat-loading')
            
            console.error(response.data.message)
        }
    }

    showModal(e) {
        e.preventDefault()
        this.membershipModal.classList.add('active')
    }

    async handleFeedback(e) {
        {
            const data = { 
                reason: document.querySelector('#feedback-select').value,
                message: document.querySelector('#feedback-field').value
            }

            const response = await fetch(goatInfoMembership.ajax_url + '?action=give_feedback', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            }).then(response => response.json())
    
            if (response.success) {
                this.changeStep(e, 3)
            }
        }
    }

    updateCardDetails() {
        const stripe = Stripe(goatInfo.public_key);
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#stripe-card-update-element');
    }

    changeStep(e, step) {
        e.preventDefault()
        this.membershipSteps.forEach((membershipStep, i) => {
            if (i === step) {
                membershipStep.classList.add('active')
                setTimeout(() => {
                    membershipStep.classList.add('animated')
                }, 300);
            } else {
                membershipStep.classList.remove('active')
            }
        })
    }

    async handlePassword() {
        const data = { password: this.membershipPasswordInput.value }

        const response = await fetch(goatInfoMembership.ajax_url + '?action=membership_password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        }).then(response => response.json())

        if (response.success) {
            this.membershipPasswordInput.classList.remove('error-input')
            this.membershipError.style.display = 'none'
            this.changeStep({ preventDefault: () => {} }, 1)
        } else {
            this.membershipError.textContent = response.data.message
            this.membershipError.style.display = 'block'
            this.membershipPasswordInput.classList.add('error-input')
        }
    }

    async handleCancel(e) {
        e.preventDefault()

        const data = { order_id:  this.membershipTerminateBtn.dataset.orderId}

        const response = await fetch(goatInfoMembership.ajax_url + '?action=cancel_subscription', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        }).then(response => response.json())

        if (response.success) {
		window.customData.total_value = response.data.total_value

  		window.addCustomDataLayer({
                 	event: 'Member Cancel',
                 	event_name: 'Member Cancel',
             	})

            this.cancelError.style.display = 'none'
            window.location.href = window.location.origin
        } else {
            this.cancelError.textContent = response.data.message
            this.cancelError.style.display = 'block'
        }
    }

    stayMembership(e) {
        e.preventDefault()
        window.location.href = window.location.origin
    }
}

class PasswordHandler{
    constructor() {
        this.modal = document.querySelector('.goat-password-modal')
        this.button = document.querySelector('.goat-password-modal button')
        this.input = document.querySelector('.goat-password-modal input[name="password"]')
        this.confirmInput = document.querySelector('.goat-password-modal input[name="confirm-password"]')
        this.error = document.querySelector('.goat-password-modal .error')
        this.formRows = document.querySelectorAll('.goat-password-modal .form-row')

        if(this.button) {
            this.button.addEventListener('click', (e) => {this.handlePassword(e)})

            this.formRows.forEach(formRow => {
                const input = formRow.querySelector('input')
                const show = formRow.querySelector('.show-pass')
                const hide = formRow.querySelector('.hide-pass')

                show.addEventListener('click', (e) => {
                    e.preventDefault()

                    show.classList.remove('active') 
                    hide.classList.add('active')            
                    input.type = 'text'       
                })

                hide.addEventListener('click', (e) => {
                    e.preventDefault()

                    show.classList.add('active') 
                    hide.classList.remove('active')            
                    input.type = 'password'       
                })
            })
        }
    }

    async handlePassword(e) {
        e.preventDefault()

        if(this.input.value === this.confirmInput.value) {
            const data = { password: this.input.value }
    
            const response = await fetch(goatInfoMembership.ajax_url + '?action=setup_password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            }).then(response => response.json())
    
            if (response.success) {
                this.error.style.display = 'none'
                this.modal.remove()
            } else {
                this.error.textContent = response.data.message
                this.error.style.display = 'block'
            }
        } else {
            this.error.textContent = "Passwords should be the same"
            this.error.style.display = 'block'
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new MembershipHandler()
    new PasswordHandler()
})

if (document.querySelector('.goat-billing-history')) {
    document.querySelector('.goat-manage-membership__btn_1').addEventListener('click', (e) => {
        e.preventDefault();
        
        document.querySelector('.goat-billing-history').style.display = 'block';
        document.querySelector('.billing-history-overlay').classList.add('active');
        document.querySelector('.goat-billing-history').classList.add('active');
    });

    document.querySelector('.goat-billing-history').addEventListener('click', (e) => {
        if (e.target === e.currentTarget) {
            document.querySelector('.goat-billing-history').style.display = 'none';
            document.querySelector('.billing-history-overlay').classList.remove('active');
            document.querySelector('.goat-billing-history').classList.remove('active');
        }
    });

    document.querySelector('.goat-billing-history__close').addEventListener('click', (e) => {
        e.preventDefault();
        
        document.querySelector('.goat-billing-history').style.display = 'none';
        document.querySelector('.billing-history-overlay').classList.remove('active');
        document.querySelector('.goat-billing-history').classList.remove('active');
    });
}

const renewalsModal = document.querySelector('.goat-renewals-modal')
if(renewalsModal) {
    const renewalsClose = document.querySelector('.goat-renewals-modal__close')

    renewalsClose.addEventListener('click', (e) => {
        e.preventDefault()

        renewalsModal.classList.remove('active')
    })

    renewalsModal.addEventListener('click', (e) => {
        if(e.target === e.currentTarget) {
            renewalsModal.classList.remove('active')
        }
    })
}