var checklist_images_dropzone;
$(document).ready(function () {
    (function () {
        $('#checklist_images_form_section').wrap('<form method="post" action="{{ route("attachment.store") }}" enctype="multipart/form-data" id="checklist_images_form" class="dropzone"></form>');
    })();

    Dropzone.autoDiscover = false;
    checklist_images_dropzone = new Dropzone("#checklist_images_form", {
        thumbnailWidth: 200,
        maxFilesize:10,
        parallelUploads: 25,
        maxFiles: 25,
        autoProcessQueue: false,
        uploadMultiple: true,
        addRemoveLinks: true,
        acceptedFiles:".jpeg, .jpg, .png, .pdf, .docx",
        previewTemplate: document.getElementById('custom-preview').innerHTML,
        init: function() {
            this.on("addedfile", function(file) {
                // Check if the file is an image and has a preview element.
                if (file.type.startsWith('image/') && file.previewElement) {
                    file.previewElement.addEventListener("click", function(e) {
                        e.preventDefault();
                        var assetPath = "{{ asset('files/') }}"; // Get the asset path from Laravel
                        var fileUrl = assetPath + '/' + file.name
                        // Set the src of the image in the modal and show the modal
                        $('#main-image').attr('src', fileUrl);
                        $('#imagePreviewModal').modal('show');
                    });
                }
            });
        }
    });
    checklist_images_dropzone.on("thumbnail", function(file, dataUrl) {
        file.dataURL = dataUrl;
    });
});
