<div id="reportUserModal" class="modal fade" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <!-- মডাল কনটেন্ট-->
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">ব্যবহারকারী রিপোর্ট করুন</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    &times;
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group col-sm-12">
                    <div class="alert alert-danger" style="display: none" id="reportUserValidationErrorsBox"></div>
                </div>
                <input type="hidden" name="user_id" value="" id="reportUserId">
                <div class="col-sm-12">
                    <label for="reportUserNote">নোট</label><span class="red">*</span>
                    <textarea name="note" class="form-control" rows="5" id="reportUserNote" required></textarea>
                </div>
                <div class="col-sm-12 pull-right mt-3">
                    <button type="button" class="btn btn-secondary pull-right" data-bs-dismiss="modal" aria-label="Close">
                        বাতিল
                    </button>
                    <button class="btn btn-primary me-1 pull-right" data-group-id="" id="reportUser"
                            data-loading-text="<span class='spinner-border spinner-border-sm'></span> প্রসেস হচ্ছে...">
                        রিপোর্ট করুন
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
