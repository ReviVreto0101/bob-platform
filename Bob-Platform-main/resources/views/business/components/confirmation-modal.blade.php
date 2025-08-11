<div id="confirmationModal" class="modal fade">

    <div class="modal-dialog modal-confirm">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="icon-box">
                    <i class="material-icons las la-trash"></i>
                </div>
                <h4 class="modal-title w-100">@lang("Are you sure?")</h4>
                <button type="button" class="close-button" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang("Do you really want to delete this record?")<br>@lang("This process cannot be undone.")</p>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang("Cancel")</button>
                    <button type="submit" class="btn btn-danger">@lang("Delete")</button>
                </div>
            </form>
        </div>
    </div>
</div>







<script>
    (function($) {
        "use strict";
        $(document).on('click', '.confirmationBtn', function() {

            console.log('test');
            var modal = $('#confirmationModal');
            let data = $(this).data();



            modal.find('form').attr('action', `${data.action}`);


            modal.find('form input[name="' + data.keyName + '"]').remove();
            modal.find('form input[name="' + data.valueName + '"]').remove();


            var hiddenInputKey = $('<input>').attr({
                type: 'hidden',
                name: data.keyName,
                value: data.keyInitial
            });

            var hiddenInputValue = $('<input>').attr({
                type: 'hidden',
                name: data.valueName,
                value: data.valueInitial
            });


            modal.find('form').append(hiddenInputKey);
            modal.find('form').append(hiddenInputValue);

            modal.modal('show');
        });
    })(jQuery);
</script>
