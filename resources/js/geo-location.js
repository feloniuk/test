$(function () {
    $.ajax({
        url: SITE_URL + '/get-location',
        type: 'POST',
        data: {
            option: 'get_api_location',
        },
        async: true,
        headers: {
            'X-CSRF-TOKEN': token
        },
        success: function (response) {
            if (response.country) {
                // $('#address-view').text(response.country + ', ' + response.region_name + ', ' + response.city);
                $('.show-address').text(response.country + ', ' + response.region_name + ', ' + response.city);
            } else {
                // $('#address-view').text('Choose Your Shipping');
                $('.show-address').text('Choose Your Shipping');
            }
        },
        error: function (xhr, status, error) {
            console.log('Request failed');
            console.error(error);
        }
    });
});
