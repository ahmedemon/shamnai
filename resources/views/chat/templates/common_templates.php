<script id="tmplChatSendArea" type="text/x-jsrender">
    <div class="chat__area-text" style="padding: 0px !important;">
        <button class="chat__area-media-btn mx-2 btn"
                data-bs-target="#fileUpload"
                id="chat-media-paperclip"
                data-bs-toggle="modal">
            <i class="fa fa-paperclip" aria-hidden="true"></i>
        </button>

        <div class="w-100 flex-1 chat__area-form">
            <input type="text" id="textMessage" class="txtMessage" placeholder="<?php echo __('messages.placeholder.type_msg') ?>">
        </div>

        <audio id="audioPlayback" controls style="height: 40px; width: 200px;" class="d-none"></audio>
        <span id="timerBox"></span>

        <div class="flex-1 d-flex chat__area-btn-group">
            <button type="button" id="discardRecord" class="btn me-1 text-danger d-none">
                <i class="fa fa-ban" aria-hidden="true"></i>
            </button>
            <button type="button" id="recordBtn" class="btn btn-light chat__area-send-btn bg-light text-dark me-1">
                <i class="fa fa-microphone" aria-hidden="true"></i>
            </button>

            <button type="button" id="btnSend" class="btn chat__area-send-btn chat__area-send-btn--disable">
                <i class="fa fa-paper-plane-o" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <script>
        let mediaRecorder;
        let audioChunks = [];
        let timerInterval;
        let seconds = 0;
        let audioBlob = null;

        // Update timer
        function updateTimer() {
            $('#recordTimer').text(seconds + 's');
            seconds++;
        }

        // Start recording
        $('#recordBtn').on('click', async function () {
            $('#timerBox').after('<span id="recordTimer" class="ms-2 fw-bold text-info">0s</span> <img id="recordTimerImg" class="bg-white" src="/chat-icon/wave1.gif" alt="Recording..." style="border-radius: 50%;width: 150px;height:60px;position: absolute;right: 115px;vertical-align:middle;margin-left:5px;">');
            $(".emojionearea").addClass('d-none');
            $("#chat-media-paperclip").addClass('d-none');
            $(this).addClass('d-none');
            $('#discardRecord').removeClass('d-none');
            $('#btnSend').removeClass('chat__area-send-btn--disable');
            $('#audioPlayback').addClass('w-25').attr('src', '').addClass('d-none');
            $('#recordTimer').text('0s');

            seconds = 0;
            timerInterval = setInterval(updateTimer, 1000);

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                audioChunks = [];

                mediaRecorder.ondataavailable = function (e) {
                    if (e.data.size > 0) {
                        audioChunks.push(e.data);
                    }
                };

                mediaRecorder.onstop = function () {
                    clearInterval(timerInterval);

                    if (audioChunks.length === 0) return;

                    audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    const audioUrl = URL.createObjectURL(audioBlob);

                    // preview player
                    $('#audioPlayback').removeClass('d-none').attr('src', audioUrl);
                };

                // start with no timeslice (continuous recording)
                mediaRecorder.start(0);
            } catch (err) {
                alert("Microphone access denied or not supported.");
                resetRecorder();
            }
        });

        // Discard (just reset, no send)
        $('#discardRecord').on('click', function () {
            if (mediaRecorder && mediaRecorder.state === "recording") {
                mediaRecorder.stop();
                mediaRecorder.onstop = () => { resetRecorder(); };
            } else {
                resetRecorder();
            }
            $(".emojionearea").removeClass('d-none');
            $("#chat-media-paperclip").removeClass('d-none');
        });

        // Send button
        $('#btnSend').on('click', function () {
            if (!mediaRecorder && !audioBlob) {
                return;
            }

            if (mediaRecorder && mediaRecorder.state === "recording") {
                // wait until stop completes then send
                mediaRecorder.stop();
                mediaRecorder.onstop = function () {
                    audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    sendVoice(audioBlob);
                    resetRecorder();
                };
            } else if (audioBlob) {
                sendVoice(audioBlob);
                resetRecorder();
            }
        });

        // Reset recorder UI + state
        function resetRecorder() {
            $('#recordBtn').removeClass('d-none');
            $('#discardRecord').addClass('d-none');
            $('#audioPlayback').removeClass('w-25').attr('src', '').addClass('d-none');
            $('#recordTimer').text('0s');
            $('#btnSend').addClass('chat__area-send-btn--disable');

            clearInterval(timerInterval);
            seconds = 0;
            audioChunks = [];
            audioBlob = null;

            if (mediaRecorder) {
                if (mediaRecorder.state === 'recording') mediaRecorder.stop();
                mediaRecorder.stream.getTracks().forEach(track => track.stop());
            }
            mediaRecorder = null;
            $('#recordTimer').remove();
            $('#recordTimerImg').remove();
        }

        // Send via AJAX
        function sendVoice(blob) {
            $(".emojionearea").removeClass('d-none');
            $("#chat-media-paperclip").removeClass('d-none');
            var to_id = $(".chat__person-box--active").attr('data-id');
            const formData = new FormData();
            formData.append('audio', blob, 'voice.webm');
            formData.append('to_id', to_id);
            formData.append('from_id', <?php echo getLoggedInUserId(); ?>);
            formData.append('message', 'Voice message');
            formData.append('message_type', 4);
            formData.append('status', 1);
            formData.append('file_name', 'voice.webm');
            formData.append('to_type', $('#toType').val());
            formData.append('reply_to', $('#replyTo').val() || null);
            formData.append('url_details', null);

            $.ajax({
                url: '/send/voice/message',
                type: 'POST',
                data: formData,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                processData: false,
                beforeSend: function () {
                    $('#btnSend').html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);
                },
                success: function (data) {
                    displayToastr(Lang.get('messages.new_keys.success'), 'success', 'Voice Sent Successfully. Please wait...');
                    formData.reply_to = '';
                    if (data.success === true) {
                        fireAddNewContactIdEvent(formData.to_id)
                        let messageData = data.data.message;
                        let conversationMessages = [];
                        let randomMsgId = Math.floor(Math.random() * 6) + Date.now();
                        conversationMessages.push(data.data.message);
                        // notificationSound();
                        $('.msg-options').
                            find('[data-message-id=' + randomMsgId + ']').
                            attr('data-message-id', messageData.id);
                        $('.msg-options').
                            find('[data-message-type=' + randomMsgId + ']').
                            attr('data-message-type', messageData.message_type);

                        let msgSetInWindow = false;
                        let messageType = 4;
                        if (messageType != 0) {
                            msgSetInWindow = true;
                            setSentOrReceivedMessage(messageData);
                        } else {
                            if (messageData.message_type === 6) {
                                $('.chat-conversation').
                                    find('[data-message_id=' + randomMsgId + ']').
                                    remove();
                            }
                            if (!msgSetInWindow) {
                                setSentOrReceivedMessage(messageData);
                            }
                        }

                        setOpenMsgInfoEvent();
                    }
                    let unreadMessageCount = getSelectedUserUnreadMsgCount(
                        formData.to_id,
                    );
                    if (unreadMessageCount > 0) {
                        scrollToLastMessage();
                    }
                },
                error: function (xhr) {
                    console.error("Failed to send voice", xhr);
                },
                complete: function () {
                    $('#btnSend').html('<i class="fa fa-paper-plane-o"></i>').prop('disabled', false);
                    $('#btnSend').addClass('chat__area-send-btn--disable');
                }
            });
        }
    </script>
</script>



<script id="tmplUserNewStatus" type="text/x-jsrender">
    <i class="nav-icon user-status-icon" data-bs-toggle="tooltip" data-bs-placement="top" title="{{:status}}" data-original-title="{{:status}}">
    {{:emoji}}
</i>

</script>

<script id="tmplNewMsgIndicator" type="text/x-jsrender">
<div class="chat__msg-day-divider position-relative">
    <span class="chat__msg-day-new-msg position-absolute"><?php echo __('messages.new_keys.new_messages') ?></span>
</div>

</script>

<script id="tmplBlockMsgText" type="text/x-jsrender">
<div class="d-flex justify-content-center blocked-message-text">
    <span class="chat__msg-day-title"><?php echo __('messages.new_keys.you_have_blocked_this_user') ?></span>
</div>
</script>

<script id="tmplBlockByMsgText" type="text/x-jsrender">
<div class="d-flex justify-content-center blocked-message-text">
    <span class="chat__msg-day-title">You are blocked by this user.</span>
</div>
</script>

<script id="tmplHiddenTxtMsg" type="text/x-jsrender">
    <input type="hidden" id="textMessage" class="hdn-text-message d-none">
</script>

<script id="tmplCloseGroupIcon" type="text/x-jsrender">
    <i class="fa fa-lock closed-group-badge" data-bs-toggle="tooltip" data-bs-placement="top" title="The admin only can send messages into the group."></i>
</script>

<script id="tmplPrivateGroupIcon" type="text/x-jsrender">
    <i class="fa fa-shield private-group-badge" data-bs-toggle="tooltip" data-bs-placement="top" title="The admin only can add or remove members from the group."> </i>

</script>

<script id="tmplReplayBox" type="text/x-jsrender">
    <div class="chat__text-preview" data-message-id="{{:id}}" data-message-type="{{:messageType}}">
    <div class="row d-flex justify-content-md-center">
        <div class="flex-1 chat__reply-text ms-4">
            <h5 class="fw-bolder reply-to-user mb-1">{{:receiver}}</h5>
            {{if messageType !== 0}}
            <div class="replay-div mb-1">
                 {{if messageType == 1 }}
                    <img src="{{:message}}">
                {{/if}}
                {{if messageType == 2 ||  messageType == 3 || messageType == 7 || messageType == 8 || messageType == 4 || messageType == 5 || messageType == 6 }}
                    <img src="{{:~getURLFromMessageType(messageType)}}">
                    <span></span>
                {{/if}}
            </div>
            {{else}}
                <h6 class="replay-message">{{:message}}</h6>
            {{/if}}
        </div>
        <div class="ps-0 mx-3 chat__reply-close cursor-pointer"><i class="fa fa-close text-dark replay-close-btn"></i></div>
    </div>
</div>



</script>

<script id="tmplToday" type="text/x-jsrender">
    <div class="chat__msg-day-divider d-flex justify-content-center">
    <span class="chat__msg-day-title">Today</span>
</div>




</script>

<script id="tmplLinkPreview" type="text/x-jsrender">
<div class="">
    {{if message.length}}
        <p class="mb-1 preview-message pb-1">{{:message}}</p>
    {{/if}}
    {{if urlDetails.image!='' &&  urlDetails.image !=null}}
        <figure class="figure-img">
        <a href="{{:urlDetails.image}}" data-ybox-group="group2" class="yBox"> <img src="{{:urlDetails.image}}"></a>
<!--            <a href="{{:urlDetails.image}}" data-fancybox="gallery" data-toggle="lightbox" data-gallery="example-gallery" data-src="{{:urlDetails.image}}">-->
<!--                <img src="{{:urlDetails.image}}" class="link-preview-image">-->
<!--            </a>-->
        </figure>
    {{/if}}
    <h4>{{:urlDetails.title}}</h4>
    {{if urlDetails.description}}
        <p>{{:urlDetails.description}}</p>
    {{/if}}
    <p class="mb-0"><a href="{{:urlDetails.url}}" target="_blank">{{:urlDetails.url}}</a></p>
</div>




</script>

<script id="copyPastImgTmplt" type="text/x-jsrender">
    <div class="m-2 copy-img-ele">
        <img src="{{:url}}" class="img-thumbnail">
        <a class="remove-img copy-img-ele__remove-icon">&times;</a>
    </div>


</script>
