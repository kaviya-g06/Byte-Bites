document.addEventListener('DOMContentLoaded', function () {
    var paymentForm = document.getElementById('payment-form');
    var demoOptions = document.getElementById('demo-result');

    if (paymentForm && demoOptions) {
        var methodInputs = paymentForm.querySelectorAll('input[name="payment_method"]');
        var updateDemoOptions = function () {
            var selected = paymentForm.querySelector('input[name="payment_method"]:checked');
            var isDemo = selected && selected.value !== 'Cash on Delivery';
            demoOptions.hidden = !isDemo;
            demoOptions.querySelectorAll('input').forEach(function (input) {
                input.disabled = !isDemo;
            });
        };
        methodInputs.forEach(function (input) {
            input.addEventListener('change', updateDemoOptions);
        });
        updateDemoOptions();
    }

    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    });
});
