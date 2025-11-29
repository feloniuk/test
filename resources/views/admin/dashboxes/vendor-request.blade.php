<div class="card code-table">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>{{ __('Vendor Requests') }}</h5>
    </div>
    <div class="card-block">
        <div class="table-responsive">
            <table class="table table-hover" id="vendor-request">
                <thead class="bg-inherit" id="vendor_request_header">
                    <tr>
                        <th class="text-center text-secondary">{{ __('Image') }}</th>
                        <th class="text-center text-secondary">{{ __('Name') }}</th>
                        <th class="text-secondary text-center">{{ __('Date') }}</th>
                        <th class="text-secondary text-center">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="original-data original-data-req">
                @forelse($vendorReq as $vendor)
                    <tr class="unread">
                        <td>
                            <img class="rounded-circle w-30p" src="{{$vendor['file_url']}}">
                        </td>
                        <td><h6>{{$vendor['name']}}</h6></td>
                        <td><h6>{{$vendor['created_at']}}</h6></td>
                        <td>
                        <div class="d-flex">
                            <a href="{{$vendor['view']}}" class="label view-color-btn f-12 text-2c">View</a>
                            <a href="{{$vendor['reject']}}" class="label text-white reject-color-btn f-12 text-2c">Reject</a>
                            <a href="{{$vendor['accept']}}" class="label text-white  accept-color-btn f-12 text-2c">Accept</a>
                        </div>
                        </td>
                    </tr>
                @empty
                    <tr class="border-0">
                        <td colspan="2" class="border-0">{{ __('No data found.') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
