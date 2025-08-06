<div class="limit-popup-div">
    <div class="modal fade contact_view_notification_modal limit-popup" id="modal-basic">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">Daily Contact View Limit Reached</h5>
                    {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">X</button> --}}
                </div>

                <div class="modal-body text-center">
                    You’ve reached your daily contact view limit. More contact details will be available tomorrow
                    <br>View more contact details upgrade your plan<br>
                    <div class="flex justify-center mt-6">
                        <a class="view-contact-btn" href="{{ route('packages') }}">Upgrade</a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" onclick="close_nav()"
                        data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function close_nav() {
        const popup = document.querySelector('.limit-popup');
        if (popup) {
            popup.style.display = 'none'; // Hides the popup
        }
        const popup1 = document.querySelector('.modal-backdrop');
        if (popup1) {
            popup1.style.position = 'unset'; // Hides the popup
        }
    }
</script>
