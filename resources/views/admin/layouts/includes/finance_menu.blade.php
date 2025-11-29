
<!-- Profile Image -->
<div class="card card-info display_block" id="nav">
    <div class="card-header p-t-20">
        <h5><a href="{{ route('currency.index') }}" id="general-settings">{{ __('Manage Finances') }}</a></h5>
    </div>
    <ul class="nav nav-pills nav-stacked" id="mcap-tab" role="tablist">
            <li class="nav-item">
                <a class="nav-link h-lightblue text-left {{request()->route()->getName() == 'currency.index' ? 'active' : ''}}" href="{{ route('currency.index') }}" id="s" role="tab" aria-controls="mcap-default" aria-selected="true">{{ __('Currencies') }}</a>
            </li>
            <li class="nav-item">
                <a class="nav-link h-lightblue text-left {{request()->route()->getName() == 'currency.courses' ? 'active' : ''}}" href="{{ route('currency.courses') }}" id="s" role="tab" aria-controls="mcap-default" aria-selected="true">{{ __('Courses') }}</a>
            </li>
    </ul>
</div>
<!-- /.box-body -->
