{{--<a href="{{ route('emails.template') }}" data-link="{{ route('emails.template') }}" class="ajax-modal-btn btn btn-info btn-lg btn-block margin-bottom">{{ trans('theme.message.send_template') }}</a>--}}
<a href="{{ route('emails.vendor') }}" data-link="{{ route('emails.vendor') }}" class="ajax-modal-btn btn btn-success btn-lg btn-block margin-bottom"
   style="max-width: 200px">
    {{ trans('theme.message.send_vendors') }}
</a>
<div class="box box-solid">
  <div class="box-body no-padding">
    <ul class="nav nav-pills nav-stacked">
      <li class="list-group-item">
        <a href="{{ route('emails.index') }}"><i class="fa fa-inbox"></i> {{ trans('theme.message.inbox') }}
            @php
            $count_new = \App\Models\Email::countNew();
            @endphp
            <span class="label label-primary pull-right">{{$count_new}}</span>
        </a>
      </li>

      <li class="list-group-item">
        <a href="{{ route('emails.sent') }}"><i class="far fa-envelope"></i> {{ trans('theme.message.sent') }}</a>
      </li>
    </ul>
  </div>
</div>
