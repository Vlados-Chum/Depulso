
class ProductModalManager {
    constructor() {
        this.productBtns = document.querySelectorAll('.goat-product__select')
        this.init()
    }

    init() {
        this.addProductListeners()
        this.checkoutFormListeners()

        // const modal = document.querySelector('.goat-products-modal')
        // if (modal) {
        //     modal.addEventListener('click', (e) => {
        //         if (e.target === e.currentTarget) {
        //             modal.classList.remove('active')
        //         }
        //     })
        // }

	const bodyTemp = document.querySelector('body')

	if(goatInfo.sso_product && !bodyTemp.classList.contains('home')) {
	this.handleProductClick({preventDefault: () => {}}, {
dataset: {
id: goatInfo.sso_product,
sign: true,
sso: true,
}
}
)
}
    }

    addProductListeners() {
        this.productBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                if(btn.dataset.subscription) {
                    document.querySelector('body').insertAdjacentHTML('beforeend', `<div class="goat-password-modal goat-password-modal_upgr">
                    <div class="goat-password-modal__body">
                    <button class="goat-password-modal__close">
                <svg width="33" height="32" viewBox="0 0 33 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_1981_5994)">
                        <path d="M1.5 16C1.5 8.92893 1.5 5.3934 3.6967 3.1967C5.8934 1 9.42893 1 16.5 1C23.5711 1 27.1066 1 29.3033 3.1967C31.5 5.3934 31.5 8.92893 31.5 16C31.5 23.0711 31.5 26.6066 29.3033 28.8033C27.1066 31 23.5711 31 16.5 31C9.42893 31 5.8934 31 3.6967 28.8033C1.5 26.6066 1.5 23.0711 1.5 16Z" stroke="url(#paint0_linear_1981_5994)" stroke-width="1.2"></path>
                        <path d="M11.5 21L16.5 16L21.5 11M21.5 21L11.5 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </g>
                    <defs>
                        <linearGradient id="paint0_linear_1981_5994" x1="1.5" y1="1" x2="16.6617" y2="37.2126" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#3B393B"></stop>
                            <stop offset="1" stop-color="#3B393B" stop-opacity="0"></stop>
                        </linearGradient>
                        <clipPath id="clip0_1981_5994">
                            <rect width="32" height="32" fill="white" transform="translate(0.5)"></rect>
                        </clipPath>
                    </defs>
                </svg>
                </button>
                        <h3>Confirmation</h3>
                        <p>Are you sure you want to ` + btn.dataset.isuod + ` to ` + btn.dataset.name + `?<br />This will take effect on your next billing date.</p>
                        <button type="submit" class="btn-sign anim-btn" data-anim-size="163"><span class="text-span">Confirm</span></button>
                    </div>
                </div>`)

                document.querySelector('.goat-password-modal_upgr .goat-password-modal__close').addEventListener('click', (e) => {
                    e.preventDefault()

                    document.querySelector('.goat-password-modal_upgr').remove()
                })

                document.querySelector('.goat-password-modal_upgr .btn-sign').addEventListener('click', (event) => {
                    event.preventDefault()

                    // const data = { password: document.querySelector('.goat-password-modal_upgr input').value }
    
                    // const response = fetch(goatInfoMembership.ajax_url + '?action=membership_password', {
                    //     method: 'POST',
                    //     headers: {
                    //         'Content-Type': 'application/json',
                    //     },
                    //     body: JSON.stringify(data)
                    // }).then(response => response.json())
                    // .then(response => {
                    //     if (response.success) {
                            
                    //         document.querySelector('.goat-password-modal_upgr input').classList.remove('error-input')
                    //         document.querySelector('.goat-password-modal_upgr .error').style.display = 'none'
                    //             document.querySelector('.goat-password-modal_upgr').remove()
                            // this.changeStep({ preventDefault: () => {} }, 1)
                            this.handleProductClick(e, btn)
                    //     } else {
                    //         document.querySelector('.goat-password-modal_upgr .error').textContent = response.data.message
                    //         document.querySelector('.goat-password-modal_upgr .error').style.display = 'block'
                    //         document.querySelector('.goat-password-modal_upgr input').classList.add('error-input')
                    //     }
                    // })
                })    

                } else {
                    this.handleProductClick(e, btn)
                }
            })
        })
    }

    handleProductClick(e, btn) {
        e.preventDefault()

        document.querySelector('body').classList.add('goat-loading')
        document.querySelector('html').classList.add('goat-loading')

        const data = new FormData()
        data.append('product_id', btn.dataset.id)
        if(btn.dataset.subscription){
            data.append('is-upgrade', true)
        }

        const modals = document.querySelectorAll('.raffle-sec__modal')
        modals.forEach(modal => {
            modal.classList.remove('active')
        })
        if(document.querySelector('.raffle-sec__packages.active')) {
            document.querySelector('.raffle-sec__packages').classList.remove('active')
        }
        
        fetch(window.location.origin + '/wp-admin/admin-ajax.php?action=clear_add_checkout', {
            method: 'post',
            body: data
        })
            .then(response => response.json())
            .then(data => {
                document.querySelector('body').classList.remove('goat-loading')
                document.querySelector('html').classList.remove('goat-loading')
                this.handleResponse(data, btn.dataset.sale, btn)
            })
            .catch(error => console.error(error))


        this.btn = btn
    }

    handleResponse(data, isSale, btn) {
        // const existingModal = document.querySelector('.goat-products-modal')
        // if (existingModal) {
        //     existingModal.remove()
        // }

        if (data.data.checkout_html) {
            const modal = document.querySelector('.goat-products-modal')
            const modalInner = modal.querySelector('.goat-products-modal__inner')

            if(!isSale) {
                modal.classList.add('active')
            } else {
                modal.classList.remove('active')

                document.querySelector('body').classList.add('goat-loading')
                document.querySelector('html').classList.add('goat-loading')
            }
            modalInner.innerHTML = data.data.checkout_html
		window.customData = data.data.product_info
  		window.addCustomDataLayer({
                                event: 'Add to cart',
                                event_name: 'Add to cart',
                            })

            // this.addModalListeners()
            this.checkoutFormListeners(btn.dataset.once)
		if(btn.dataset.sso) {

document.querySelector('.checkout__order').style.display = 'none'
document.querySelector('.checkout__sign').style.display = 'flex'
}
            if(document.querySelector('.goat-products-modal form.checkout')) {
                this.handleStripe(isSale, btn)
    
                if (!isSale) { {
                    document.querySelector('form.woocommerce-checkout').addEventListener('submit', this.handleSubmit.bind(this));
                }
            }
        }
        }
    }

    // addModalListeners() {
    //     const modal = document.querySelector('.goat-products-modal')
    //     if (modal) {
    //         modal.addEventListener('click', (e) => {
    //             if (e.target === modal) {
    //                 modal.classList.remove('active')
    //             }
    //         })
    //     }
    // }

    // async handleStripe() {
    //     const data = {}
    //     data['raffle_id'] = goatInfo.raffle_id
          
    //     const response = await fetch(goatInfo.ajax_url + '?action=stripe_intent_create', {
    //         method: 'POST',
    //         headers: {
    //             'Content-Type': 'application/json',
    //         },
    //         body: JSON.stringify(data)
    //     }).then(function(response) {
    //         return response.json()
    //     })


    //     if(response.success) {
    //         const stripe = Stripe(goatInfo.public_key);
    //         this.clientSecret = response.data.clientSecret
    //         const options = {
    //             clientSecret: this.clientSecret,
    //             // appearance: {},
    //         };
    //         this.stripeElements = stripe.elements(options)
    //         const paymentElement = this.stripeElements.create('payment');
    //         paymentElement.mount('#stripe-card-element');
    //         this.stripe = stripe
    //     } else {
    //         console.log('Error!!!')
    //     }
    // }

    async handleStripe(isSale, btn) {
        this.initialBtn = btn

        const response = await fetch(`${goatInfo.ajax_url}?action=stripe_setup_intent`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
            },
            // body: JSON.stringify(data) 
        }).then(response => response.json());
    
        if (response.success) {
            const stripe = Stripe(goatInfo.public_key);
            if(!response.data.isSaved) {
                const elements = stripe.elements();
                const cardElement = elements.create('card', {
                    style: {
                      base: {
                        iconColor: '#9C9C9C',
                        color: '#fff',
                        fontWeight: '500',
                        fontFamily: 'Roboto, Open Sans, Segoe UI, sans-serif',
                        fontSize: '16px',
                        fontSmoothing: 'antialiased',
                        ':-webkit-autofill': {
                          color: '#9C9C9C',
                        },
                        '::placeholder': {
                          color: '#9C9C9C',
                        },
                      },
                      invalid: {
                        iconColor: '#f66',
                        color: '#f66',
                      },
                    },
                  });
                cardElement.mount('#stripe-card-element');
                
                this.cardElement = cardElement
                this.clientSecret = response.data.clientSecret;
            } else {
                document.querySelector('#stripe-card-element').innerHTML = '<p>Your payment will proceed with saved card.</p>'
            }

            this.isSaved = response.data.isSaved
            this.stripe = stripe;

            if(isSale) {
                this.handleSubmit({
                    preventDefault: () => {}, 
                    target: btn
                }, true)
            }
            // this.customerId = response.data.customerId
            
        } else {
            console.error('Error!!!');
            const stripeError = document.createElement('p')
            stripeError.className = 'goat-error'
            stripeError.innerHTML = 'Error setting an intent'
            document.querySelector('form.woocommerce-checkout').append(stripeError)
        }
    }

    async handleSubmit(e, isSale = false) {
        if(!isSale) {
            document.querySelector('body').classList.add('goat-loading')
            document.querySelector('html').classList.add('goat-loading')
        }

        e.preventDefault()

        if(!this.isSaved) {
            const result = await this.stripe.confirmCardSetup(this.clientSecret, {
                payment_method: {
                    card: this.cardElement,
                    billing_details: { name: 'Customer Name'},
                }
            })
    
            if (result.error) {
                console.error('Error:', result.error.message);
                const existingError = document.querySelector('.goat-error');
                if (existingError) {
                    existingError.remove();
                }
                const stripeError = document.createElement('p');
                stripeError.className = 'goat-error';
                stripeError.textContent = `Error: ${result.error.message}`;
                document.querySelector('form.woocommerce-checkout').append(stripeError);
                document.querySelector('body').classList.remove('goat-loading');
                document.querySelector('html').classList.remove('goat-loading');
            } else {
                // console.log('Card details saved:', result.setupIntent.payment_method)

                this.confirmPayment(result.setupIntent.payment_method, e.target)
            }
        } else {
            // console.log('Using saved card details')
            this.confirmPayment('', e.target)
        }
    }
    async confirmPayment(paymentMethod, btn) {
        const fields = {}
        document.querySelectorAll('form.woocommerce-checkout .checkout__fields .form-row input').forEach(input => {
            fields[input.name] = input.value
        })


        let data = {
            paymentMethod,
            cancel_subscription: btn.dataset.subscription,
            is_upgrade_or_downgrade: btn.dataset.isuod,
            // displayName: document.querySelector('[name="billing_first_name"]').value + ' ' + document.querySelector('[name="billing_first_name"]').value,
            // email: document.querySelector('[name="billing_email"]').value,
            fields
        }

if(fields.billing_phone) {

        if(goatInfo.raffle_id) {
            data.raffle_id = goatInfo.raffle_id
        }

        if( this.initialBtn.dataset.sale === 'half') {
            data.half_sale = true
        }

        if(this.initialBtn.dataset.yearly) {
            data.yearly = true
        }

        if(this.initialBtn.dataset.sign) {
            data.sign = true
        }

        if(this.initialBtn.dataset.free) {
            data.free = true
        }


        const response = await fetch(`${goatInfo.ajax_url}?action=stripe_attach_method`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data) 
        }).then(response => response.json())
        .then(response =>  {
            if(!this.initialBtn.dataset.free) {
            if(response.success) {
 		if(response.data.registered) {
			window.userInfo = response.data.user_info
                    window.addCustomDataLayer({
                        event: 'Complete Registration',
                        event_name: 'Complete Registration',
                    })
		
                }
                if(response.data.clientSecret) {
                    this.stripe.confirmCardPayment(response.data.clientSecret).then(function(result) {
                        if (result.error) {
                          // Show error to your customer (e.g., insufficient funds)
                          console.log(result.error.message);
                          const stripeError = document.createElement('p')
                          stripeError.className = 'goat-error'
                        //   stripeError.innerHTML = result.error.message
                          stripeError.textContent = `Error: ${result.error.message}`;
                          document.querySelector('form.woocommerce-checkout').append(stripeError)
                          
                          document.querySelector('body').classList.remove('goat-loading')
                          document.querySelector('html').classList.remove('goat-loading')
                        } else {
                          // The payment has been processed!
                          if (result.paymentIntent.status === 'succeeded') {
                            console.log('Payment succeeded');
    			const product_info = response.data.product_info
			window.customData = product_info
                            window.addCustomDataLayer({
                                event: 'Purchase',
                                event_name: 'Purchase',
                            })

  if(btn.dataset.isuod == 'upgrade') {
				window.customData = {
                                    ...product_info,
                                    previous_member_tier: response.data.current_tier
                                }
                                window.addCustomDataLayer({
                                    event: 'Member Upgrade',
                                    event_name: 'Member Upgrade',
                                })
                            }
                            if(btn.dataset.isuod == 'downgrade') {
				window.customData = {
                                    ...product_info,
                                    previous_member_tier: response.data.current_tier
                                }
                                window.addCustomDataLayer({
                                    event: 'Member Downgrade',
                                    event_name: 'Member Downgrade',
                                })
                            }
        
                            // window.location.href = goatInfo.redirect_url
                                    // Gather form data
                                    const checkoutForm = document.querySelector('.woocommerce-checkout')
     const formData = new FormData(checkoutForm);

// Convert FormData to an array of objects (similar to serializeArray)
const fields = [];
formData.forEach((value, key) => {
    fields.push({ name: key, value: value });
});

// Prepare data object
const data = {
    action: 'ajax_order',
    fields: fields,
    user_id:  goatInfo.user_id
};

        // Send data via AJAX
         fetch(`${goatInfo.ajax_url}?action=ajax_order`, {
             method: 'POST',
             headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify(data)
         })
             .then(response => response.json())
             .then(data => {
                if (data.success) {
                     // Redirect or show success message
                     window.location.href = data.data.redirect
                 } else {
                     // Handle error
                    console.error(data.data.message);
                 }
             })
             .catch(error => {
                 console.error('Error:', error);
             })

                     
        
                            // Show a success message to your customer
                          } else {
                            
                          }
                        }
                      })
                } else {
                    console.log('Payment with no intent')
                    window.location.href = goatInfo.redirect_url
                }
            } else {
                document.querySelector('body').classList.remove('goat-loading')
                document.querySelector('html').classList.remove('goat-loading')

                if(document.querySelector('form.woocommerce-checkout p.goat-error')) {
                    document.querySelector('form.woocommerce-checkout p.goat-error').remove()
                }
                
                if(response.data.message === 'Email already in use' || response.data.message === 'Sorry, that username already exists!') {
                    const error = document.createElement('p')
                    error.className = 'goat-error'
                    error.innerHTML = 'This email is already in use, <a href=' + goatInfo.login_url + '>login here</a> to proceed your order'
                    document.querySelector('form.woocommerce-checkout').append(error)
                } else if(response.data.message === 'No renewals') {
                    if(document.querySelector('.goat-renewals-modal')) {
                        document.querySelector('.goat-renewals-modal').classList.add('active')
                    }
                }else {
                    const error = document.createElement('p')
                    error.className = 'goat-error'
                    // error.innerHTML = response.data.message
                    error.textContent = `Error: ${response.data.message}`;
                    document.querySelector('form.woocommerce-checkout').append(error)
                }
            }
            } else {
                if(response.success) {
                    // console.log('Payment with trial has succeded')
                    window.location.href = goatInfo.redirect_url
                }
            }
        })
}
    }

    checkoutFormListeners (isOnce) {
        const form = document.querySelector('form.woocommerce-checkout')
        const closeBtn = document.querySelector('.goat-products-modal__close')

	if(closeBtn) {
        closeBtn.addEventListener('click', (e) => {
            e.preventDefault()

            document.querySelector('.goat-products-modal').classList.remove('active')
        })
}

        if(form){
            const submitBtn = form.querySelector('.checkout__btn')
            const inputs = form.querySelectorAll('input:not([type="hidden"])')

            if(isOnce) {
                document.querySelector('.checkout__order').style.display = 'block'
                document.querySelector('.checkout__sign').style.display = 'block'
            }
    
            // Function to create and insert error message span
            function createErrorMessage(input) {
                const label = form.querySelector(`label[for="${input.id}"]`)
    
                if(label) {
                    const errorMessage = document.createElement('span')
                    errorMessage.classList.add('error-message')
                    errorMessage.style.display = 'none'
                    errorMessage.style.color = 'red'
                    errorMessage.style.fontSize = '12px'
                    errorMessage.textContent = `${label.textContent.replace('*', '')} is empty or invalid.`
                    input.parentElement.appendChild(errorMessage)
                }
            }
    
            // Create error messages for each input
            inputs.forEach(input => {
                createErrorMessage(input)
            })
    
            const errorMessages = form.querySelectorAll('.error-message')
    
            function validateInputs(input) {
                let allValid = true
            
                const validatePhone = (phoneInput) => {
                    const value = phoneInput.value
                    // const isValid = value.startsWith('+61') && value.length === 12
                     const isValid = value.length >= 10 && value.length <= 12
                    const errorMessage = phoneInput.closest('.woocommerce-input-wrapper')?.querySelector('.error-message')
            
                    if (errorMessage) {
                        if (isValid) {
                            errorMessage.style.display = 'none';
                            phoneInput.closest('.form-row').classList.remove('form-row-error')
                        } else {
                            errorMessage.style.display = 'inline';
                            phoneInput.closest('.form-row').classList.add('form-row-error')
                            allValid = false;
                        }
                    }
                };
            
                if (!input) {
                    inputs.forEach((input, index) => {
                        if (errorMessages[index]) {
                            if (!input.checkValidity() || !input.value) {
                                allValid = false;
                                errorMessages[index].style.display = 'inline';
                                errorMessages[index].closest('.form-row').classList.add('form-row-error')
                            } else {
                                errorMessages[index].style.display = 'none';
                                errorMessages[index].closest('.form-row').classList.remove('form-row-error')
                            }
                        }
            
                        // Additional phone validation
                        if (input.type === 'tel') {
                            validatePhone(input)
                        }
                    });
            
                    submitBtn.disabled = !allValid
                    return allValid;
                } else {
                    const errorMessage = input.closest('.woocommerce-input-wrapper')?.querySelector('.error-message')
                    if (errorMessage) {
                        if (!input.checkValidity() || !input.value) {
                            allValid = false;
                            errorMessage.style.display = 'inline';
                            input.closest('.form-row').classList.add('form-row-error')
                        } else {
                            errorMessage.style.display = 'none';
                            input.closest('.form-row').classList.remove('form-row-error')
                        }
                    }
            
                    // Additional phone validation
                    if (input.type === 'tel') {
                        validatePhone(input)
                    }
            
                    inputs.forEach((input, index) => {
                        if (errorMessages[index]) {
                            if (!input.checkValidity() || !input.value) {
                                allValid = false
                            }
                        }
                    })
            
                    submitBtn.disabled = !allValid
                    return allValid
                }
            }
            
            const phoneInput = form.querySelector('input[type="tel"]')
            // // Ensure phone input is formatted correctly
            // if(!phoneInput.value) {
            //     phoneInput.value = '+61'
            // }
            phoneInput.addEventListener('input', function () {
                let value = phoneInput.value;
                // if (!value.startsWith('+61')) {
                //     value = '+61' + value.replace(/^0*/, '').replace(/[^0-9]/g, '')
                // }
                if (value.length > 12) {
                    value = value.substring(0, 12)
                }
                phoneInput.value = value
                validateInputs(phoneInput)
            })
            
            // Prevent removal of '+61' prefix
            // phoneInput.addEventListener('keydown', function (event) {
            //     const cursorPosition = phoneInput.selectionStart;
            //     if (cursorPosition <= 3 && (event.key === 'Backspace' || event.key === 'Delete')) {
            //         event.preventDefault()
            //     }
            // })
    
            // Validate on input change
            inputs.forEach((input) => {
                input.addEventListener('input', (e) => {validateInputs(input)})
            })
    
            if(document.querySelector('.checkout__btn')) {
                document.querySelector('.checkout__btn').addEventListener('click', (e) => {
window.addCustomDataLayer({ event: 'Initiate Checkout', event_name: 'Initiate Checkout', })
                    document.querySelector('.checkout__order').style.display = 'block'
                    document.querySelector('.checkout__sign').style.display = 'none'
                    
                    document.querySelector('.fn').textContent = form.querySelector('#billing_first_name').value !== '' ? form.querySelector('#billing_first_name').value : form.querySelector('.checkout__order-name .fn').textContent
                    document.querySelector('.ln').textContent = form.querySelector('#billing_last_name').value !== '' ? form.querySelector('#billing_last_name').value : form.querySelector('.checkout__order-name .ln').textContent
                })
            }

            // Prevent form submission if invalid
            form.addEventListener('submit', function (event) {
                if(!validateInputs()) {
                    event.preventDefault()
                }
            })
        }
    }
    

    // async handleSubmit(e) {
    //     e.preventDefault()

    //     console.log(this.btn.dataset)
    //     if(this.btn.dataset.orderId && this.btn.dataset.subscription) {
    //         console.log('upgrading subscription request')
            
    //         const data = {}
    //         data['order_id'] = this.btn.dataset.orderId
    //         data['subscription_id'] = this.btn.dataset.subscription

    //         const response = await fetch(goatInfo.ajax_url + '?action=upgrade_downgrade_subscription', {
    //             method: 'POST',
    //             headers: {
    //                 'Content-Type': 'application/json',
    //             },
    //             body: JSON.stringify(data)
    //         }).then(function(response) {
    //             return response.json()
    //         })
    //     }
       
    //     this.stripeElements.submit()
    //     const {error} = await this.stripe.confirmPayment({
    //         elements: this.stripeElements,
    //         clientSecret: this.clientSecret,
    //         confirmParams: {
    //           return_url: window.location.origin + '/checkout/?auto-submit=true',
    //         }
    //       });

    //       if (error) {
    //         // This point will only be reached if there is an immediate error when
    //         // confirming the payment. Show error to your customer (for example, payment
    //         // details incomplete)
    //         // const messageContainer = document.querySelector('#error-message');
    //         // messageContainer.textContent = error.message;
    //         console.log(error.message)
    //       }
    // }
}

// Instantiate the ProductModalManager class when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', () => {
    new ProductModalManager()
})