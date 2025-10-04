<div id="editOldGroup" class="modal fade" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title group-modal-title">গ্রুপ সম্পাদনা করুন</h4>
                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
            </div>
            {!! Form::open(['id'=>'editGroupForm']) !!}
            @csrf
            <div class="modal-body">
                <div class="form-group col-sm-12">
                    <div class="alert alert-danger" style="display: none" id="editGroupValidationErrorsBox"></div>
                </div>
                <input type="hidden" name="id" value="" id="editGroupId">
                <div class="row">
                    <div class="col-12 mb-3">
                        {!! Form::label('name', 'গ্রুপের নাম') !!}<span class="red">*</span>
                        {!! Form::text('name', null, ['class' => 'form-control login-group__input', 'required', 'id' => 'editGroupName','placeholder'=> 'গ্রুপের নাম']) !!}
                    </div>
                    <div class="col-12 d-flex edit-profile-image mb-3">
                        <div class="ps-0 edit-profile-btn">
                            {!! Form::label('photo', 'গ্রুপ আইকন:') !!}
                            <label class="edit-profile__file-upload btn-primary"> ফাইল নির্বাচন করুন
                                {!! Form::file('photo',['id'=>'editGroupImage','class' => 'd-none','accept' => 'image/*']) !!}
                            </label>
                        </div>
                        <div class="mt-2 profile__inner mw-unset m-auto w-auto">
                            <div class=" preview-image-video-container text-center chat-profile__img-wrapper mt-0">
                                <img id='editGroupPhotoPreview' class=""
                                     src="{{asset('assets/images/group-img.png')}}"/>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="col-12 div-group-type d-flex ps-0 mb-3">
                            <div class="pe-3">
                                {!! Form::label('type', 'গ্রুপের ধরন:') !!}<span class="red">*</span>
                            </div>
                            <div class="d-flex justify-content-around radio-group-type">
                                <div class="me-3">
                                    {!! Form::radio('group_type', 1, true, ['class' => 'group-type', 'id' => 'editGroupTypeOpen']) !!} ওপেন
                                    <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer"
                                       data-bs-toggle="tooltip" data-bs-placement="top"
                                       title="সব সদস্য গ্রুপে বার্তা পাঠাতে পারবে"></i>
                                </div>
                                <div>
                                    {!! Form::radio('group_type', 2, false, ['class' => 'group-type', 'id' => 'editGroupTypeClose']) !!} ক্লোজ
                                    <i class="fa fa-question-circle ms-2 question-type-close cursor-pointer"
                                       data-bs-toggle="tooltip" data-bs-placement="top"
                                       title="শুধুমাত্র অ্যাডমিন গ্রুপে বার্তা পাঠাতে পারবে"></i></div>
                            </div>
                        </div>
                        <div class="col-12 div-group-privacy mt-4 d-flex ps-0 mb-3">
                            <div class="pe-3">
                                {!! Form::label('privacy', 'গ্রুপের গোপনীয়তা:') !!}<span
                                    class="red">*</span>
                            </div>
                            <div class="d-flex justify-content-around ms-1 radio-group-type">
                                <div class="me-3">
                                    {!! Form::radio('privacy', 1, true, ['class' => 'group-privacy', 'id' => 'editGroupPublic']) !!} পাবলিক
                                    <i class="fa fa-question-circle ms-2 question-type-public cursor-pointer"
                                       data-bs-toggle="tooltip" data-bs-placement="top"
                                       title="সব সদস্য সদস্য যোগ/অপসারণ করতে পারবে"></i>
                                </div>
                                <div>
                                    {!! Form::radio('privacy', 2, false, ['class' => 'group-privacy', 'id' => 'editGroupPrivate']) !!} প্রাইভেট
                                    <i class="fa fa-question-circle ms-2  question-type-private cursor-pointer"
                                       data-bs-toggle="tooltip" data-bs-placement="top"
                                       title="শুধুমাত্র অ্যাডমিন সদস্য যোগ/অপসারণ করতে পারবে"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        {!! Form::label('description', 'বর্ণনা') !!}
                        {!! Form::textarea('description', null,['class' => 'form-control login-group__input', 'rows' => 5, 'id' => 'editGroupDesc','placeholder'=>'বর্ণনা']) !!}
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-sm-12 text-start">
                        {!! Form::button('সংরক্ষণ করুন', ['type'=>'submit','class' => 'btn btn-primary','id'=>'btnEditGroup','data-loading-text' => "<span class='spinner-border spinner-border-sm'></span> প্রসেস হচ্ছে..."]) !!}
                        <button type="button" class="btn btn-secondary ms-1"
                                data-bs-dismiss="modal">বাতিল করুন
                        </button>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
