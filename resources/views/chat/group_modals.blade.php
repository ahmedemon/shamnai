<div id="createNewGroup" class="modal fade" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title group-modal-title">গ্রুপ তৈরি করুন</h4>
                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
            </div>
            {!! Form::open(['id'=>'createGroupForm']) !!}
            @csrf
            <div class="modal-body">
                <div class="form-group col-sm-12">
                    <div class="alert alert-danger" style="display: none" id="groupValidationErrorsBox"></div>
                </div>
                <input type="hidden" name="id" value="" id="groupId">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="login-group__sub-title">গ্রুপের নাম:</label><span class="red">*</span>
                        {!! Form::text('name', null, ['class' => 'form-control login-group__input', 'required', 'id' => 'groupName','placeholder'=>__('গ্রুপের নাম')]) !!}
                    </div>
                    <div class="col-12 d-flex edit-profile-image mb-3">
                        <div class="ps-0 edit-profile-btn">
                            <label class="login-group__sub-title">গ্রুপ আইকন:</label>
                            <label class="edit-profile__file-upload btn-primary mb-0"> ফাইল নির্বাচন করুন
                                {!! Form::file('photo',['id'=>'groupImage','class' => 'd-none', 'accept' => 'image/*']) !!}
                            </label>
                        </div>
                        <div class="mt-2 profile__inner mw-unset w-auto m-auto">
                            <div class=" preview-image-video-container text-center chat-profile__img-wrapper mt-0">
                                <img id='groupPhotoPreview' class=""
                                     src="{{asset('assets/images/group-img.png')}}"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 radio-group-section">
                        <div class="div-group-type d-flex ms-1">
                            <div class="me-3">
                                <label class="login-group__sub-title">গ্রুপের ধরন:</label>:
                                <span class="red">*</span>
                            </div>
                            <div class="d-flex justify-content-around radio-group-type">
                                <div class="me-3">
                                    {!! Form::radio('group_type', 1, true, ['class' => 'group-type', 'id' => 'groupTypeOpen']) !!} ওপেন
                                    <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer"
                                       data-bs-toggle="tooltip" data-bs-placement="top"
                                       title="সব সদস্য গ্রুপে বার্তা পাঠাতে পারবেন"></i>
                                </div>
                                <div>
                                    {!! Form::radio('group_type', 2, false, ['class' => 'group-type', 'id' => 'groupTypeClose']) !!} ক্লোজ
                                    <i class="fa fa-question-circle ms-2 question-type-close cursor-pointer"
                                       data-bs-toggle="tooltip" data-bs-placement="top"
                                       title="শুধুমাত্র অ্যাডমিন গ্রুপে বার্তা পাঠাতে পারবেন"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="div-group-privacy d-flex">
                            <div class="me-3">
                                <label class="login-group__sub-title">গ্রুপের গোপনীয়তা:</label>:
                                <span
                                        class="red">*</span>
                            </div>
                            <div class="d-flex justify-content-around radio-group-type">
                                <div class="me-3">
                                    {!! Form::radio('privacy', 1, true, ['class' => 'group-privacy', 'id' => 'groupPublic']) !!} পাবলিক
                                    <i class="fa fa-question-circle ms-2 question-type-public cursor-pointer"
                                       data-bs-toggle="tooltip" data-bs-placement="top"
                                       title="সব সদস্য সদস্য যোগ বা বাদ দিতে পারবেন"></i>
                                </div>
                                <div>
                                    {!! Form::radio('privacy', 2, false, ['class' => 'group-privacy', 'id' => 'groupPrivate']) !!} প্রাইভেট
                                    <i class="fa fa-question-circle ms-2  question-type-private cursor-pointer"
                                       data-bs-toggle="tooltip" data-bs-placement="top"
                                       title="শুধুমাত্র অ্যাডমিন সদস্য যোগ বা বাদ দিতে পারবেন"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row d-none" id="groupMembersList">
                    <div class="col-sm-12">
                        <label class="login-group__sub-title">সদস্য নির্বাচন করুন:</label>
                        <span class="red">*</span>
                        @livewire('search-group-members-for-create-group')
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-12 text-start">
                        <button type="submit" class="btn btn-primary" id="btnCreateGroup" data-loading-text="<span class='spinner-border spinner-border-sm'></span> প্রসেস হচ্ছে...">সংরক্ষণ করুন</button>
                        <button type="button" id="btnCancel" class="btn btn-secondary ms-1 " data-bs-dismiss="modal">বাতিল করুন </button>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
