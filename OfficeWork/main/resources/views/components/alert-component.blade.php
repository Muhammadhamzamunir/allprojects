<div class="toast toast-success" data-bs-autohide="true" data-bs-delay="3000">
    <div class="toast-header">
        <i class="toast-icon far fa-check-circle pe-3"></i>
        <div class="w-100 d-flex justify-content-between align-items-center">
            <div>
                <strong class="mr-auto">Success</strong> <br>
                <small class="toast-body"></small>
            </div>
            <a type="button" class="ml-2 mb-1 close-toast">
                <i class="toast-icon fas fa-times pe-2" style="font-size: 16px!important;"></i>
            </a>
        </div>
    </div>
</div>

<div class="toast toast-error" data-bs-autohide="true" data-bs-delay="3000">
    <div class="toast-header">
        <i class="toast-icon far fa-check-circle pe-3"></i>
        <div class="w-100 d-flex justify-content-between align-items-center">
            <div>
                <strong class="mr-auto">Error</strong> <br>
                <small class="toast-body"></small>
            </div>
            <a type="button" class="ml-2 mb-1 close-toast">
                <i class="toast-icon fas fa-times pe-2" style="font-size: 16px!important;"></i>
            </a>
        </div>
    </div>
</div>

<script>
    function showSuccess(message = 'Added Successfully!'){
        $('#loaderModal').modal('hide')
        let myAlert = document.querySelector('.toast-success');
        let toastBody = myAlert.querySelector('.toast-body');
        toastBody.textContent = message;
        let bsAlert = new bootstrap.Toast(myAlert);
        bsAlert.show();
    }

    function showError(message = 'Something went wrong!'){
        $('#loaderModal').modal('hide')
        let myAlert = document.querySelector('.toast-error');
        let toastBody = myAlert.querySelector('.toast-body');
        toastBody.textContent = message;
        let bsAlert = new bootstrap.Toast(myAlert);
        bsAlert.show();
    }
</script>
