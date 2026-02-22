<div class="mb-3">
    <div id="checklist_images_form_section">
        @csrf
        <div class="dz-default dz-message" style="margin: 0.5em 0;">
            <i class="fas fa-cloud-upload-alt" style="font-size: 32px"></i>
            <h6>Drag and Drop files here</h6>
            <p class="text-sm">(Max: 5MB)</p>
            <p class="text-xs">Allowed: .jpeg, jpg, .png .pdf .docx</p>
            <input type="hidden" name="type" value="checkin">
        </div>
    </div>
    <div id="preview"></div>
</div>
