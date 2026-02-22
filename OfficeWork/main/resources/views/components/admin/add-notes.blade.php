<div class="d-flex justify-content-between">
    <label class="col-form-label-sm">Notes</label>
</div>
<textarea class="w-100 text-sm" id="notes-input" name="internal_note" style="height: 75px">{{ $note }}</textarea>
<div class="d-flex justify-content-between inline-flex">
    <div class="form-check ms-2" style="width: fit-content">
        <input class="form-check-input rounded-0" type="checkbox" id="note_type">
        <label class="col-form-label-sm"> Show on Receipt</label>
    </div>
</div>

<script type="text/javascript">
    function showNotesSection(){
        $('#notes-attachment-label').addClass('d-none');
        $('#notes-attachment-input-section').before(`<br>`).removeClass('d-none');
    }

    function hideNotesSection(){
        $('#notes-attachment-label').removeClass('d-none');
        $('#notes-attachment-input-section').prev('br').remove();
        $('#notes-attachment-input-section').addClass('d-none');
    }
    function addNote(type){
        if($('#notes-input').val() != ""){
            if($('#notes-section').hasClass('d-none')){
                $('#notes-section').removeClass('d-none').append(`
                    <div class="timeline-block text-center mb-2">
                        <span class="font-weight-bolder text-xs">{{ 'Today' }}</span>
                    </div>
                `);
            }
            if(!$('#no-activity-section').hasClass('d-none')){
                $('#no-activity-section').addClass('d-none')
            }

            let notes = $('#notes-input').val();
            if(notes.search(':') != -1){
                type = notes.split(':')[0];
                notes = notes.split(':')[1];
            }
            $('#notes-input').val("");

            let receipt_note = $('#note_type').is(':checked');

            $('#notes-section .timeline-block:first').after(`
                    <div class="timeline-block mb-3">
                        <span class="timeline-step">
                            <i class="fas fa-sticky-note"></i>
                        </span>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between">
                                <h6 class="text-dark text-sm font-weight-bold mb-0 w-80">${type}</h6>
                                <span class="text-xs">`+getCurrentTime()+`</span>
                            </div>
                            <p class="text-dark text-sm mb-0">
                                ${notes}
                            </p>
                            <small class="text-secondary text-xs d-flex justify-content-start mb-3 mt-1">
                            <i class="far fa-user-circle d-flex align-items-center me-1"></i>
                            <span class="text-secondary text-xs  me-1">`+getCurrentUser()+`</span>
                            </small>
                        </div>
                    </div>
                <input type="hidden" class="c-note" value="`+type+`|`+getCurrentUser()+`|`+`{{ \Illuminate\Support\Carbon::now()->format('M d Y, g:i A') }}`+`|`+notes+`|`+receipt_note+`">
            `);
        }
        $('#notes-attachment-label').removeClass('d-none');
        $('#notes-attachment-input-section').addClass('d-none');
        $('#schedule-note-label').removeClass('d-none');
        $('#notes-attachment-input-section').prev('br').remove();
    }
</script>
