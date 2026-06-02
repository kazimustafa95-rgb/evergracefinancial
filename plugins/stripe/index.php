<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stripe Donation</title>
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
    <h2>Donate to Our Cause</h2>
    <form id="donation-form">
        <label for="amount">Donation Amount: $</label>
        <input type="number" id="amount" name="amount" required>
        
        <div id="card-element">
            <!-- A Stripe Element will be inserted here. -->
        </div>
        
        <button id="submit">Donate</button>
    </form>

    <script>
        // Set your Stripe public key here
        var stripe = Stripe('pk_test_51QuoeyPCaitW6OTBqJAJK3ji4N8VMbuYM3hRF1pvtSAetPRICl7bA78yhZmymkFGHO2IDspXs8NolccqEkitqSMe00yT8adyns');
        var elements = stripe.elements();
        
        // Create an instance of the card Element
        var card = elements.create('card');
        
        // Add an instance of the card Element into the #card-element div
        card.mount('#card-element');
        
        // Handle form submission
        var form = document.getElementById('donation-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            var amount = document.getElementById('amount').value;
            
            stripe.createPaymentMethod('card', card).then(function(result) {
                if (result.error) {
                    // Handle error here
                    console.error(result.error.message);
                } else {
                    // Send the payment method ID and donation amount to your backend
                    var paymentMethodId = result.paymentMethod.id;
                    
                    fetch('donate.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            amount: amount,
                            payment_method: paymentMethodId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log(data);
                        if (data.success) {
                            alert('Donation successful!');
                        } else {
                            alert('Donation failed.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                    });
                }
            });
        });
    </script>
</body>
</html>
