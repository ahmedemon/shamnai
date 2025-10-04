<div id="modalAddGroupMembers" class="modal fade" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <!-- মডাল কনটেন্ট-->
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i class="ti-user"></i>গ্রুপে সদস্য যোগ করুন
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    &times;
                </button>
            </div>
            <div class="modal-body">
                @livewire('search-group-members-for-edit-group')
                <button class="btn btn-primary mt-1 btn-add-members-to-group mt-3" data-group-id=""
                        data-loading-text="<span class='spinner-border spinner-border-sm'></span> প্রসেস হচ্ছে...">
                    গ্রুপে যোগ করুন
                </button>
            </div>
        </div>
    </div>
</div>
