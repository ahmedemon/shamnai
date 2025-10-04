<div id="setCustomStatusModal" class="modal fade" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ti-user"></i>একটি স্ট্যাটাস সেট করুন
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    &times;
                </button>
            </div>
            <div class="modal-body mt-2">
                <div class="mb-2 col-sm-12">
                    <div class="input-group mb-4">
                        <div class="input-group-prepend user-status-emoji profile-emoji">
                            <input type="text" class="form-control" id="userStatusEmoji">
                        </div>
                        <input type="text" class="form-control login-group__input" id="userStatus"
                               placeholder="আপনার স্ট্যাটাস কী?...">
                    </div>
                    <div class="col-sm-12 my-2 p-0 text-start">
                        {{ Form::button(__('সেভ') , ['type'=>'button','class' => 'btn btn-primary','id'=>'setUserStatus', 'data-loading-text'=>"<span class='spinner-border spinner-border-sm'></span> " .__('প্রসেসিং')]) }}
                        {{ Form::button(__('অবস্থা মুছুন') , ['type'=>'button','class' => 'btn btn-secondary','id'=>'clearUserStatus', 'data-loading-text'=>"<span class='spinner-border spinner-border-sm'></span> " .__('প্রসেসিং')]) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
