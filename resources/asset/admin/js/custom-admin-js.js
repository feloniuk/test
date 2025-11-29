
// $(document).ready(function() {

    // $('#close_categories_btn').on('click', function (event) {
    //     event.preventDefault();
    //     $('.jstree-node').removeClass('jstree-open');
    //     $('.jstree-node').addClass('jstree-closed');
    // })

// });
// $(document).ready(function() {
    // $('.dismiss-modal-currency').on('click', function() {
    //     console.log('custom admin clicked!');
    // });
// });

// display total income to vendor-admin
$('#regular_price').on('change', function () {
    var regular_price = $(this).val();
    var category_id = $("#category_id").val();
    var url = SITE_URL + '/get-incoming-price';

    $.ajax({
        url: url,
        type: "GET",
        data: {category_id: category_id},
        dataType: 'json',
        success: function (response) {
            console.log('admin');
            var category_commission = response.category_commission/100;
            var sell_commission = response.sell_commission/100;
            var vendors_commission_from_category = regular_price * category_commission;
            var vendors_commission_from_plan = regular_price * sell_commission;
            var total_incoming_price_to_vendor = parseFloat(parseFloat(regular_price) + parseFloat(vendors_commission_from_category) + parseFloat(vendors_commission_from_plan) ).toFixed(2);
            $('.total-price').remove();
            $('#regular_price').before('<div class="total-price" style="background-color: #baecba; border-radius: 3%;"><span style="color: green; font-weight:600;">You will earn: <span id="total_price">' + total_incoming_price_to_vendor + '</span></span></div>');

            // $('#real_earn').val(total_incoming_price_to_vendor);
        }
    });
});

$('#sale_price').on('change', function () {
    var sale_price = $(this).val();
    var category_id = $("#category_id").val();
    var url = SITE_URL + '/get-incoming-price';
    $.ajax({
        url: url,
        type: "GET",
        data: {category_id: category_id},
        dataType: 'json',
        success: function (response) {
            var category_commission = response.category_commission/100;
            var sell_commission = response.sell_commission/100;
            var vendors_commission_from_category = sale_price * category_commission;
            var vendors_commission_from_plan = sale_price * sell_commission;
            var total_incoming_sale_price_to_vendor = parseFloat(parseFloat(sale_price) + parseFloat(vendors_commission_from_category) + parseFloat(vendors_commission_from_plan) ).toFixed(2);
            $('.total-sale-price').remove();
            $('#sale_price').before('<div class="total-sale-price" style="background-color: #baecba; border-radius: 3%;"><span style="color: green; font-weight:600;">You will earn: <span id="sale_price">' + total_incoming_sale_price_to_vendor + '</span></span></div>');
            // $('#real_sale_earn').val(total_incoming_sale_price_to_vendor);
        }
    });
});

// show or hide geolocation in menu
$(document).ready(function () {
    $('#show-location-menu').on('change', function () {
        var isChecked = $(this).is(':checked');
        var value = isChecked ? 1 : 0;

        $.ajax({
            type: 'GET',
            url: SITE_URL + '/toggle-show-menu-location',
            data: {
                optionName: 'show_location_menu',
                optionValue: value,
            },
            success: function (response) {
                console.log('Option updated successfully.');
            },
            error: function (xhr, status, error) {
                console.log('Error updating option.');
            }
        });
    });
});



