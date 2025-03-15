

// let form = document.getElementById('payment-form');
// form.addEventListener('submit', async function(event) {
//     event.preventDefault();
//     const {clientSecret} = await fetch(goatInfo.ajax_url, {
//         method: 'POST',
//         headers: {
//             'Content-Type': 'application/json',
//         },
//     }).then(function(response) {
//         return response.json();
//     });

//     const {error, paymentIntent} = await stripe.confirmCardPayment(clientSecret, {
//         payment_method: {
//             card: cardElement,
//         },
//     });

//     // if (error) {
//     //     document.getElementById('error-message').textContent = error.message;
//     // } else {
//     //     document.getElementById('error-message').textContent = 'Payment successful!';
//     // }
// })