<div class="row">
    @if(isset($assessment))
        <input type="hidden" name="assessment_id" value="{{ $assessment->id }}">
    @endif
    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" id="advanced_diagnostics_input" type="checkbox" name="advanced_diagnostics" {{ isset($assessment) ? 'checked' : '' }}>
            <label class="col-form-label-sm">Advanced Diagnostics</label>
        </div>
    </div>
</div>
<div class="row {{ isset($assessment) ? '' : 'd-none ' }}mt-2" id="advancedDiagnosticsSection">
    <div class="col-lg-4 col-md-6 col-sm-12">
        <label for="firstNameInput" class="col-form-label-sm">Pre Approval</label>
        <input type="number" class="c-input form-control form-control-sm" name="pre_approval" placeholder="$" id="pre_approval" value="{{ isset($assessment) ? $assessment->pre_approval : '' }}">
    </div>
    <div class="col-lg-4 col-md-6 col-sm-12">
        <label class="col-form-label-sm" for="flexSwitchCheckDefault">Requires Quote</label>
        <div class="form-check form-switch d-flex align-items-center">
            <input name="require_quote" class="form-check-input" type="checkbox" {{ (isset($assessment) && $assessment->require_quote ) ? 'checked': "" }}>
        </div>
    </div>
{{--    <div class="col-lg-4 col-md-6 col-sm-12">--}}
{{--        <label class="col-form-label-sm" for="flexSwitchCheckDefault">Add Diagnostic Notes</label>--}}
{{--        <input type="text" id="assessment-note-input"  onkeypress="addNoteKeyCheck(event, '#assessment-note-input', 'Diagnostic')" class="c-input form-control form-control-sm" value="{{ isset($assessment) ? $assessment->assessment_notes : '' }}" placeholder="Write Notes Here" />--}}
{{--    </div>--}}
</div>
<script>
    $('#advanced_diagnostics_input').on('change', function (){
        if($('#advanced_diagnostics_input').is(':checked')){
            $('#advancedDiagnosticsSection').removeClass('d-none');
            $('#start-assessment-btn').removeClass('disabled');
            $('#move-to-assessment-btn').removeClass('disabled');
            $('#start-workorder-btn').addClass('disabled');
            $('#move-to-workorder-btn').addClass('disabled');
        }else{
            $('#start-assessment-btn').addClass('disabled');
            $('#move-to-assessment-btn').addClass('disabled');
            $('#start-workorder-btn').removeClass('disabled');
            $('#move-to-workorder-btn').removeClass('disabled');
        }
    });
    function assignTeam(label, section) {
        $(section).removeClass('d-none');
        $(label).addClass('d-none');
    }
</script>
