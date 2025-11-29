@extends('admin.layouts.app')
@section('page_title', __('Vendor Verified'))
@section('css')
    <link rel="stylesheet" href="{{ asset('css/kyc_admin.css') }}">
@endsection
@section('content')
    <!-- Main content -->
    <div class="col-sm-12 list-container" id="faq-list-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5> Verified </h5>
                <div class="d-md-flex mt-2 mt-md-0 justify-content-end align-items-center">
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#batchDelete" class="btn btn-outline-primary mb-0 custom-btn-small d-none">
                        <span class="feather icon-trash-2 {{ languageDirection() == 'ltr' ? 'me-1' : 'ms-1' }}"></span>
                        {{ __('Batch Delete') }} (<span class="batch-delete-count">0</span>)
                    </a>
                </div>
            </div>
            <div class="card-body p-0 faq-list-processing-message" data-namespace="\App\Models\Plan" data-column="id">
                <div class="card-block pt-2 px-2">
                    <div class="card-block pt-2 px-2">
                        <div class="col-sm-12 form-tabs px-3">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th scope="col">{{ __('Images') }}</th>
                                    <th scope="col">{{ __('Vendor') }}</th>
                                    <th scope="col">{{ __('ID Verify') }}</th>
                                    <th scope="col">{{ __('Phone Verify') }}</th>
                                    <th scope="col">{{ __('Address Verify') }}</th>
                                    <th scope="col">{{ __('Certifikate Of') }}
                                        <br>
                                        {{ __('Dincorporation') }}
                                    </th>
                                    <th scope="col">{{ __('Tax Receipt') }}</th>
                                    <th scope="col">{{ __('IRS EIN') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($verifieds->groupBy('vendor_id') as $vendorId => $vendorRecords)
                                    @php
                                    $vendorVerified = $vendorRecords->first();
                                    $id_verified = $vendorVerified->vendor->id_verified;
                                    $phone_verified = $vendorVerified->vendor->phone_verified;
                                    $address_verified = $vendorVerified->vendor->address_verified;
                                    $certifikate_l = $vendorVerified->vendor->certifikate_l;
                                    $property_tax_receipt = $vendorVerified->vendor->property_tax_receipt;
                                    $irs_ein = $vendorVerified->vendor->irs_ein;
                                    if ($id_verified === 1)
                                        {$color = 'btn btn-sm btn-success';
                                        }
                                    else{
                                        $color = 'btn btn-sm btn-danger';
                                    }

                                    if ($phone_verified === 1)
                                        {$color_phone = 'btn btn-sm btn-success';
                                        }
                                    else{
                                        $color_phone = 'btn btn-sm btn-danger';
                                    }
                                    if ($address_verified ===1)
                                        {$color_address = 'btn btn-sm btn-success';
                                        }
                                    else{
                                        $color_address = 'btn btn-sm btn-danger';
                                    }
                                    if ($certifikate_l === 1)
                                        {$color_cert_l = 'btn btn-sm btn-success';
                                        }
                                    else{
                                        $color_cert_l = 'btn btn-sm btn-danger';
                                    }

                                    if ($property_tax_receipt === 1)
                                        {$color_tax_receipt = 'btn btn-sm btn-success';
                                        }
                                    else{
                                        $color_tax_receipt = 'btn btn-sm btn-danger';
                                    }
                                    if ($irs_ein ===1)
                                        {$color_ein = 'btn btn-sm btn-success';
                                        }
                                    else{
                                        $color_ein = 'btn btn-sm btn-danger';
                                    }
                                    @endphp
                                    <tr>
                                        <td class="image-td">
                                            @foreach($vendorRecords as $verified)
                                                <img class="w-full h-full object-cover clicka clickable-image"
                                                     src="{{ $verified->image }}" style="width: 70px; height: 40px; border-radius: 10px;">
                                            @endforeach
                                        </td>
                                        <td>
                                            {!! $vendorVerified->vendor->name !!}
                                        </td>
                                        <td>
                                            <form action="{{ route('update.vendor.id.verify', ['id' => $vendorVerified->vendor->id]) }}" method="POST">
                                                @csrf
                                                    <button type="submit" class="{{ $color}}">{{ __('Verify') }}</button>
                                            </form>
                                            <form action="{{ route('update.vendor.id.notverify', ['id' => $vendorVerified->vendor->id]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" >{{ __('Not') }}</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('update.vendor.phone.verify', ['id' => $vendorVerified->vendor->id]) }}" method="POST">
                                                @csrf
                                                    <button type="submit" class="{{ $color_phone}}" >{{ __('Verify') }}</button>

                                            </form>
                                            <form action="{{ route('update.vendor.phone.notverify', ['id' => $vendorVerified->vendor->id]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" >{{ __('Not') }}</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('update.vendor.address.verify', $vendorVerified->vendor->id) }}" method="POST">
                                                @csrf
                                                    <button type="submit" class="{{ $color_address}}" >{{ __('Verify') }}</button>
                                            </form>
                                            <form action="{{ route('update.vendor.address.notverify', ['id' => $vendorVerified->vendor->id]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" >{{ __('Not') }}</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('update.vendor.certifikate_l.verify', $vendorVerified->vendor->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="{{ $color_cert_l}}" >{{ __('Verify') }}</button>
                                            </form>
                                            <form action="{{ route('update.vendor.certifikate_l.notverify', ['id' => $vendorVerified->vendor->id]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" >{{ __('Not') }}</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('update.vendor.property_tax_receipt.verify', $vendorVerified->vendor->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="{{ $color_tax_receipt}}" >{{ __('Verify') }}</button>
                                            </form>
                                            <form action="{{ route('update.vendor.property_tax_receipt.notverify', ['id' => $vendorVerified->vendor->id]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" >{{ __('Not') }}</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('update.vendor.irs_ein.verify', $vendorVerified->vendor->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="{{ $color_ein}}" >{{ __('Verify') }}</button>
                                            </form>
                                            <form action="{{ route('update.vendor.irs_ein.notverify', ['id' => $vendorVerified->vendor->id]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" >{{ __('Not') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @include('admin.layouts.includes.delete-modal')
                </div>
            </div>
        </div>
    </div>
    <script>

    </script>
@endsection
@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const clickableImages = document.querySelectorAll('.clickable-image');
            const imageModal = document.createElement('div');
            imageModal.className = 'image-modal';
            document.body.appendChild(imageModal);

            clickableImages.forEach(image => {
                image.addEventListener('click', function() {
                    const modalImage = document.createElement('img');
                    modalImage.src = this.src;
                    modalImage.alt = 'Увеличенное изображение';
                    imageModal.innerHTML = '';
                    imageModal.appendChild(modalImage);
                    imageModal.style.display = 'block';
                });
            });

            imageModal.addEventListener('click', function() {
                this.style.display = 'none';
            });
        });
    </script>

    <script type="text/javascript">
        'use strict';
        var pdf = "{{ 0 ? '1' : '0' }}";
        var csv = "{{ 0 ? '1' : '0' }}";
    </script>
    <script src="{{ asset('dist/js/custom/permission.min.js') }}"></script>
@endsection
