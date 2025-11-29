<div class="w-100 h-100 d-none" id="error-list" style="position: fixed; z-index: 2;">
    <div class="row flex-column mb-3 d-none border-bottom p-3 bg-dark text-white rounded mx-auto" id="draft-error-list" style="max-width: 500px; box-shadow: #0b0a0a">
        <div class="col mini-label d-none update-error mt-2" id="price-label-error"><span class="me-2">*</span> You must fill in "regular price" field. Else product will be moved to Draft. </div>
        <div class="col mini-label d-none update-error mt-2" id="image-label-error"><span class="me-2">*</span> If there are fewer than 5 or more than 10 images, product will be moved to Draft.</div>
        <div class="col mini-label d-none update-error mt-2" id="description-label-error"><span class="me-2">*</span> You must fill in "Description" field. Else product will be moved to Draft. </div>
        <div class="col mini-label d-none update-error mt-2" id="delivery-label-error"><span class="me-2">*</span> You must fill in "Estimated Delivery" field. Else product will be moved to Draft. </div>
        <div class="col mini-label d-none update-error mt-2" id="total-stocks-label-error"><span class="me-2">*</span> You must fill in Shipping method & Est. Delivery (days) field. Else product will be moved to Draft. </div>

    </div>
    <div class="row flex-column mb-3 d-none border-bottom p-3 f-16 bg-dark text-white mx-auto rounded" id="product-info" style="max-width: 500px">
        <div class="position-relative text-right">
            <svg xmlns="http://www.w3.org/2000/svg" fill="#fff" width="25px" height="25px" viewBox="0 0 32 32" version="1.1">
                <path d="M19.587 16.001l6.096 6.096c0.396 0.396 0.396 1.039 0 1.435l-2.151 2.151c-0.396 0.396-1.038 0.396-1.435 0l-6.097-6.096-6.097 6.096c-0.396 0.396-1.038 0.396-1.434 0l-2.152-2.151c-0.396-0.396-0.396-1.038 0-1.435l6.097-6.096-6.097-6.097c-0.396-0.396-0.396-1.039 0-1.435l2.153-2.151c0.396-0.396 1.038-0.396 1.434 0l6.096 6.097 6.097-6.097c0.396-0.396 1.038-0.396 1.435 0l2.151 2.152c0.396 0.396 0.396 1.038 0 1.435l-6.096 6.096z"/>
            </svg>
        </div>
        <span>
        In this example, when creating a product card, specific essential fields are marked with an asterisk, indicating they are mandatory. If any of these mandatory fields are left blank, the product entry will be automatically placed in a draft status and will not be visible to customers. This ensures that all crucial product information is provided before it can be displayed to potential buyers.
    </span>
    </div>
</div>
