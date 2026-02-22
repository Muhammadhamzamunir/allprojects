    <div class="modal fade" id="lockModal" data-controls-modal="lockModal" data-bs-backdrop="static" data-bs-keyboard="false"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="text-center" id="lockContainer">
                    <img src="{{ asset('assets/img/lock.png') }}" width="100px">
                    <h4 class="text-dark font-weight-bolder">Locked</h4>
                    <a id="unlockAction" class="text-xs"><i class="fas fa-unlock"></i> <u class="opacity-7">Unlock Screen</u></a>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('#unlockAction').on('click', function (){
        $('#lockModal').modal('hide');
        $('#switch-user').text('{{ app('user')?->full_name }}');
        $('#user_id').val('{{ app('user')?->id }}');
        openScanner();
    });
</script>
