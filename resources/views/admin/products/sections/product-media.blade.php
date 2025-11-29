<div class="mini-form-holder card-border mt-2 card transition-none option-value-rowid ui-sortable-handle common_c">
    <div class="card-header cursor-pointer d-flex justify-content-between align-items-center head-click"
        data-bs-toggle="collapse" href="#Item_Photos">
        <h6 class="mb-0 add-title">{{ __('Product Photos & Videos') }}</h6>
        <div class="d-flex justify-content-end align-items-center">
            <span class="cursor-move mt-0">
                <svg width="16" height="11" viewBox="0 0 16 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="16" height="1" fill="#006EFD"></rect>
                    <rect y="5" width="16" height="1" fill="#006EFD"></rect>
                    <rect y="10" width="16" height="1" fill="#006EFD"></rect>
                </svg>
            </span>
            <span class="toggle-btn mt-0 arrow-circle-icon icon-up_circle_icon {{ languageDirection() == 'ltr' ? 'ms-3' : 'me-3' }}">
            </span>
        </div>
    </div>
    <div id="Item_Photos" class="collapse show txt-enable blockable">
        <div class="card-body mt-24p px-32p px-3-res pb-20-res pb-20p">
            <div class="row">
                <div class="col items-end">
                    <ul class="info__list text-black font-bold">
                        <li class="info__item">
                            Use natural light and no flash.
                        </li>
                        <li class="info__item">
                            Include a common object for scale.

                        </li>
                        <li class="info__item">
                            Show the item being held, worn, or used.

                        </li>
                        <li class="info__item">
                            Shoot against a clean, simple background.  <a href="javascript::0" class="info__link text-primary text-decoration-underline" data-bs-toggle="modal" data-bs-target="#photo-info"> here </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="form-group row">
                <input type="hidden" name="saving-product-media" value="1">
                    <label class="col-md-2 col-form-label px-2 label-title">{{ __('Image') }}
                        <span class="red-star js-event-star" data-star-item="image">*</span>
                        <div class="tooltips {{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} mt-px cursor-pointer">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M12 6C12 9.31371 9.31371 12 6 12C2.68629 12 0 9.31371 0 6C0 2.68629 2.68629 0 6 0C9.31371 0 12 2.68629 12 6ZM6.66667 10C6.66667 10.3682 6.36819 10.6667 6 10.6667C5.63181 10.6667 5.33333 10.3682 5.33333 10C5.33333 9.63181 5.63181 9.33333 6 9.33333C6.36819 9.33333 6.66667 9.63181 6.66667 10ZM6 1.33333C4.52724 1.33333 3.33333 2.52724 3.33333 4H4.66667C4.66667 3.26362 5.26362 2.66667 6 2.66667H6.06287C6.76453 2.66667 7.33333 3.23547 7.33333 3.93713V4.27924C7.33333 4.62178 7.11414 4.92589 6.78918 5.03421C5.91976 5.32402 5.33333 6.13765 5.33333 7.05409V8.66667H6.66667V7.05409C6.66667 6.71155 6.88586 6.40744 7.21082 6.29912C8.08024 6.00932 8.66667 5.19569 8.66667 4.27924V3.93713C8.66667 2.49909 7.50091 1.33333 6.06287 1.33333H6Z"
                                      fill="var(--bs-red)" />
                            </svg>
                            <span
                                class="tooltiptexts">{{ __('Requirement - add 5 to 12 images.') }}</span>
                        </div>
                    </label>
                <div class="col-md-10 preview-parent">
                    <div class="input-group h-40 justify-content-start align-items-center custom-file-group">
                        <div class="custom-file has-media-manager product-image custom-item" data-val="multiple"
                            data-name="meta_image[]">
                            <input class="custom-file-input" id="inputGroupFile02">
                            <label class="custom-file-label label-files"
                                for="inputGroupFile02">{{ __('Upload Images') }}</label>
                        </div>
                    </div>
                    <div class="d-flx flex-wrap preview-image" id="product-media__img-container">
                        @if (isset($product))
                            @php
                                $images = $product->getImagesWithoutDefault() ?? [];
                            @endphp
                            @foreach ($images as $img)
                                <div class="img-box-two mt-4">
                                    <img class="fit-boxed neg-transition-scale" src="{{ $img['url'] }}" alt="{{ $img['name'] }}">
                                    <input type="hidden" name="meta_image[]" value="{{ $img['id'] }}">
                                    <svg class="svg-postion cursor-pointer remove-product-image" width="14"
                                        height="14" viewBox="0 0 14 14" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="7" cy="7" r="7" fill="#F37012" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M4.21967 4.21967C4.51256 3.92678 4.98744 3.92678 5.28033 4.21967L9.78033 8.71967C10.0732 9.01256 10.0732 9.48744 9.78033 9.78033C9.48744 10.0732 9.01256 10.0732 8.71967 9.78033L4.21967 5.28033C3.92678 4.98744 3.92678 4.51256 4.21967 4.21967Z"
                                            fill="#2C2C2C" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M9.78033 4.21967C9.48744 3.92678 9.01256 3.92678 8.71967 4.21967L4.21967 8.71967C3.92678 9.01256 3.92678 9.48744 4.21967 9.78033C4.51256 10.0732 4.98744 10.0732 5.28033 9.78033L9.78033 5.28033C10.0732 4.98744 10.0732 4.51256 9.78033 4.21967Z"
                                            fill="#2C2C2C" />
                                    </svg>
                                </div>
                            @endforeach
                        @endif
                    </div>

                </div>
                </div>
            <div class="form-group row mt-20p">
                    <label class="col-md-2 px-2 col-form-label label-title">{{ __('Video') }}</label>

                    <div class="col-md-10 preview-parent">
                        <div class="d-flx gap-10px">
                            <div class="radio radio-warning d-flx align-items-center">
                                <input class="cursor-pointer" type="radio" name="video_input" value="file"
                                       id="radio-21" checked="">
                                <label for="radio-21" class="crq d-flx align-items-center cursor-pointer"> <span
                                        class="f-13 color-2c">{{ __('File Upload') }}</span> </label>
                            </div>
                            <div class="radio radio-warning d-flx align-items-center ml-30p">
                                <input class="cursor-pointer" type="radio" name="video_input" value="link"
                                       id="radio-23">
                                <label for="radio-23" class="crq d-flx align-items-center cursor-pointer"> <span
                                        class="f-13 color-2c">{{ __('Link') }}</span> </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="file" class="sr-only">{{ __('File') }}</label>
                            <div class="input-group video-uploader has-media-manager" data-val="multiple"
                                 data-name="mmm___" id="preview-video">
                                <input type="text" name="filename" disabled="disabled"
                                       class="form-control video-link-upload cursor-pointer" placeholder="{{ __('Enter your video url') }}">
                                <span class="input-group-btn">
                                <div class="browse-btn custom-file-uploader video-file-upload px-3">
                                    <input type="hidden" class="custom-file-input" name="file" />
                                    <span class="video-label">{{ __('Browse') }}</span>
                                </div>
                            </span>
                            </div>
                        </div>

                        <div class="d-flx flex-wrap preview-video">
                            @if (isset($product))
                                @php
                                    $videosDescription = $product->getVideoPreviewFiles();
                                @endphp
                                @foreach ($videosDescription as $video)
                                    <div class="img-box-two video-prev mt-20p">
                                        <video controls src="{{ $video['url'] }}">
                                            {{ __("Sorry, your browser doesn't support embedded videos.") }}
                                        </video>
                                        <input type="hidden" name="meta_video_preview_files[]" value="{{ $video['id'] }}">
                                        <svg class="svg-postion cursor-pointer remove-product-image" width="14"
                                             height="14" viewBox="0 0 14 14" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="7" cy="7" r="7" fill="#F37012" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M4.21967 4.21967C4.51256 3.92678 4.98744 3.92678 5.28033 4.21967L9.78033 8.71967C10.0732 9.01256 10.0732 9.48744 9.78033 9.78033C9.48744 10.0732 9.01256 10.0732 8.71967 9.78033L4.21967 5.28033C3.92678 4.98744 3.92678 4.51256 4.21967 4.21967Z"
                                                  fill="#2C2C2C" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M9.78033 4.21967C9.48744 3.92678 9.01256 3.92678 8.71967 4.21967L4.21967 8.71967C3.92678 9.01256 3.92678 9.48744 4.21967 9.78033C4.51256 10.0732 4.98744 10.0732 5.28033 9.78033L9.78033 5.28033C10.0732 4.98744 10.0732 4.51256 9.78033 4.21967Z"
                                                  fill="#2C2C2C" />
                                        </svg>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <div class="d-flx mt-20p">
                            <a href="javascript:void(0);" class="btn-confirms media-store rounded-3" id="btnSubmit">
                                {{ __('Save') }}
                            </a>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="photo-info" tabindex="-1" aria-labelledby="The rules of download images" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="width: 800px;">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">The rules of download images</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>
                Every detail page in the {{config('coolorca.brand')}} store requires at least one product image, and we recommend you provide ten images and one video. Good images make it easy for customers to evaluate the product. Images should be clear, informative, and attractive. </p>
                <p>The first image on the product detail page is the "MAIN" image and is shown to customers in search. The MAIN image must show only the product for sale on a white background, and the product should fill the image frame. Additional images should show the product in use or in an environment, different angles, and different features. Image Issues</p>
                <p>
                When you upload your image files, they are checked to confirm that they meet technical file requirements. Files failing to meet these requirements will not be uploaded to your listings.
                </p>
                <p>
                    Additionally, if the images on your {{config('coolorca.brand')}} product listings are found to be non-compliant with {{config('coolorca.brand')}} image content requirements, the product listings will be removed from search until a compliant image is provided. Are you having problems uploading images?
                </p>
                <div class="row">
                    <div class="col-md-12 row ml-0 pl-0 mr-0 ml-0">
                        <img class="w-100" src="https://www.spyorca.com/images/page/bad-good-five.png">
                    </div>
                    <div class="col-md-12 row ml-0 pl-0 mr-0 ml-0">
                        <img class="w-100" src="https://www.spyorca.com/images/page/bad-good-three.png">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
