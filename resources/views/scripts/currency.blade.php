<script async>
    $(document).ready(function() {
        'use strict';

        const currencyItems = $('.currency-item');
        const currencySymbol = $('.currency__symbol');
        const currencyLabel = $('.currency__label');
        const currencyButton = $('#currency__button');
        const currencyInput = $('input[name="currency"]');

        if (currencyItems.length > 0) {
            currencyItems.on('click', choiceCurrencyItem);
        }

        function choiceCurrencyItem() {
            currencyInput.val(this.id);
            changeCurrency();
            resetAllCurrencies();
        }

        function changeCurrency() {
            $.ajax({
                url: '{{ route("site.currency.info") }}',
                method: 'GET',
                data: {
                    name: currencyInput.val()
                },
                success: changeCurrencySuccess
            });
        }

        function changeCurrencySuccess(data, status) {
            currencySymbol.text(data.symbol);
            currencyLabel.text(data.name);
            $('#subMenu3Dropdown').removeClass('show');
        }

        function resetAllCurrencies() {
            if (currencyItems.length > 0) {
                currencyItems.each(function() {

                });
            }
        }
    });

</script>
