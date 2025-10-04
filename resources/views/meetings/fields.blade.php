<div class="form-group col-sm-6 login-group__sub-title">
    {!! Form::label('topic', __('মিটিং টাইটেল') . ':') !!}<span class="red">*</span>
    {!! Form::text('topic', isset($meeting) ? $meeting->topic : null, ['class' => 'form-control login-group__input', 'required', 'placeholder' => __('মিটিং টাইটেল')]) !!}
</div>

<div class="form-group col-sm-3 col-md-6 col-lg-6 col-xl-3 login-group__sub-title">
    {!! Form::label('start_time', __('মিটিং শুরু সময়') . ':') !!}<span class="red">*</span>
    {!! Form::text('start_time', isset($meeting) ? $meeting->start_time : null, ['class' => 'form-control start-time login-group__input', 'required', 'autocomplete' => 'off', 'placeholder' => __('মিটিং শুরু সময়')]) !!}
</div>

<div class="form-group col-sm-6 col-md-6 col-lg-6 col-xl-3">
    {!! Form::label('time_zone', __('মিটিং সময় অঞ্চল') . ':') !!}<span class="red">*</span>
    {!! Form::select('time_zone', $timeZones, isset($meetingTimeZone) ? $meetingTimeZone : null, ['class' => 'form-control time-zone', 'placeholder' => __('মিটিং সময় অঞ্চল নির্বাচন করুন'), 'required']) !!}
</div>

<div class="form-group col-sm-6 col-md-6 col-lg-6 col-xl-3 login-group__sub-title">
    {!! Form::label('duration', __('মিটিং সময়কাল') . ':') !!}<span class="red">*</span>
    {!! Form::text('duration', isset($meeting) ? $meeting->duration : null, ['class' => 'form-control login-group__input', 'required', 'onkeyup' => 'if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,"")', 'placeholder' => __('মিটিং সময়কাল')]) !!}
</div>

<div class="form-group col-sm-6 col-md-6 col-lg-6 col-xl-3 login-group__sub-title">
    {!! Form::label('members', __('মিটিং সদস্য তালিকা') . ':') !!}<span class="red">*</span>
    {!! Form::select('members[]', $users, isset($members) ? $members : null, ['class' => 'form-control members', 'multiple', 'required']) !!}
</div>

<div class="form-group col-sm-6 col-lg-6 col-xl-3">
    <label class="login-group__sub-title">{{ __('মিটিং হোস্ট ভিডিও') . ':' }}</label>
    <span class="red">*</span>
    <div class="d-flex login-group__input align-items-center">
        <div class="custom-control custom-radio mx-2">
            <input type="radio" id="host-enabled" class="custom-control-input" name="host_video" value="1" {{ isset($meeting) ? ($meeting->host_video == 1 ? 'checked' : '') : null }} required>
            <label class="custom-control-label" for="host-enabled"> {{ __('মিটিং হোস্ট ভিডিও সক্রিয়') }}&nbsp; </label>
        </div>
        <div class="custom-control custom-radio mx-2">
            <input type="radio" id="host-disabled" class="custom-control-input" name="host_video" {{ isset($meeting) ? ($meeting->host_video == 0 ? 'checked' : '') : null }} value="0" required {{ empty($meeting) ? 'checked' : '' }}>
            <label class="custom-control-label" for="host-disabled"> {{ __('মিটিং হোস্ট ভিডিও নিষ্ক্রিয়') }}&nbsp; </label>
        </div>
    </div>
</div>

<div class="form-group col-sm-6 col-lg-6 col-xl-3">
    <label class="login-group__sub-title">{{ __('মিটিং ক্লায়েন্ট ভিডিও') . ':' }}</label>
    <span class="red">*</span>
    <div class="d-flex login-group__input align-items-center">
        <div class="custom-control custom-radio mx-2">
            <input type="radio" id="enabled" class="custom-control-input" name="participant_video" {{ isset($meeting) ? ($meeting->participant_video == 1 ? 'checked' : '') : null }} value="1" required>
            <label class="custom-control-label" for="enabled"> {{ __('মিটিং ক্লায়েন্ট ভিডিও সক্রিয়') }}&nbsp; </label>
        </div>
        <div class="custom-control custom-radio mx-2">
            <input type="radio" id="disabled" class="custom-control-input" {{ isset($meeting) ? ($meeting->participant_video == 0 ? 'checked' : '') : null }} name="participant_video" value="0" required {{ empty($meeting) ? 'checked' : '' }}>
            <label class="custom-control-label" for="disabled"> {{ __('মিটিং ক্লায়েন্ট ভিডিও নিষ্ক্রিয়') }}&nbsp; </label>
        </div>
    </div>
</div>

<div class="form-group col-sm-12 login-group__sub-title">
    {!! Form::label('agenda', __('মিটিং বর্ণনা') . ':') !!}<span class="red">*</span>
    {{ Form::textarea('agenda', null, ['class' => 'form-control login-group__input', 'required', 'placeholder' => __('মিটিং বর্ণনা')]) }}
</div>

<div class="form-group col-sm-12 mb-0">
    {{ Form::button(__('সংরক্ষণ করুন'), ['type' => 'submit', 'class' => 'btn btn-primary me-1', 'id' => 'btnSave', 'data-loading-text' => "<span class='spinner-border spinner-border-sm'></span> " . __('প্রক্রিয়াকরণ')]) }}
    <a href="{{ route('meetings.index') }}" class="btn btn-secondary">{{ __('বাতিল করুন') }}</a>
</div>
