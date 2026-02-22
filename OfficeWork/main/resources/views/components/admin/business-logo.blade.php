<style>
    .profile-picture-upload {
        display: inline;
    }

    .imagePreview {
        vertical-align: middle;
        object-fit: contain;
        margin: 2%;
        width: 98%;
        height: 75%;
        -webkit-box-shadow: 0px 3px 10px 2px rgba(0,0,0,0.35);
        -moz-box-shadow: 0px 3px 10px 2px rgba(0,0,0,0.35);
        box-shadow: 0px 3px 10px 2px rgba(0,0,0,0.35);
    }

    .hidden {
        position: absolute;
        width: 0px;
        height: 0px;
        left: -999999px;
    }

    .action-button {
        background: none;
        padding: 8px;
        cursor: pointer;
        outline: 0;
        border-radius: 6px;

        &.mode-upload {
            color: #004085;
        }

        &.mode-remove {
            color: #721c24;
        }
    }
</style>
<br>
<small class="text-danger d-none" id="image-error"></small>
<div class="outer-border text-secondary text-sm text-center cursor-pointer action-button mode-upload @error('image') is-invalid @enderror">
    + Add Logo
</div>

<div class="profile-picture-upload w-100">
    <img src="{{ is_null($image) ? '' : asset('images/business/'.$image) }}" alt="Profile picture preview" class="imagePreview {{ is_null($image) ? 'd-none' : ''}} c-border-dashed-full">
    <input type="file" class="hidden" name="image" accept="image/*" value="{{ $image }}"/>
</div>
<script>
    let picturePreview = document.querySelector(".imagePreview");
    let actionButton = document.querySelector(".action-button");
    let image = document.querySelector("input[name='image']");
    let fileReader = new FileReader();

    const DEFAULT_IMAGE_SRC = '{{ is_null($image) ? 'https://www.drupal.org/files/profile_default.png' : asset('images/business/'.$image) }}';

    actionButton.addEventListener("click", () => {
        if ( picturePreview.src !== DEFAULT_IMAGE_SRC ) {
            resetImage();
        } else {
            image.click();
        }
    });

    image.addEventListener("change", () => {
        refreshImagePreview();
    });

    function resetImage() {
        setActionButtonMode("upload");
        picturePreview.classList.add("d-none");
        picturePreview.src = DEFAULT_IMAGE_SRC;
        image.value = "";
    }

    function setActionButtonMode(mode) {
        let modes = {
            "upload": function() {
                actionButton.innerText = "+ Add Image";
                actionButton.classList.remove("mode-remove");
                actionButton.classList.add("mode-upload");
            },
            "remove": function() {
                actionButton.innerText = "x Remove Image";
                actionButton.classList.remove("mode-upload");
                actionButton.classList.add("mode-remove");
            }
        }
        return (modes[mode]) ? modes[mode]() : console.error("unknown mode");
    }

    function refreshImagePreview() {
        if ( picturePreview.src !== DEFAULT_IMAGE_SRC ) {
            picturePreview.src = DEFAULT_IMAGE_SRC;
        } else {
            if ( image.files && image.files.length > 0 ){
                fileReader.readAsDataURL(image.files[0]);
                fileReader.onload = (e) => {
                    picturePreview.src = e.target.result;
                    setActionButtonMode("remove");
                    picturePreview.classList.remove("d-none");
                }
            }
        }
    }
    refreshImagePreview();

    $(document).ready(function() {
        $('input[name="image"]').on('change', function() {
            var file = this.files[0]; // Get the selected file
            var maxSize = 2 * 1024 * 1024; // 2MB

            if (file.size > maxSize) {
                $('#image-error').removeClass('d-none').text('The image size should not exceed 2MB.');
                $(this).val(''); // Clear the input
            }else{
                $('#image-error').addClass('d-none').text('');
            }
        });
    });
</script>
