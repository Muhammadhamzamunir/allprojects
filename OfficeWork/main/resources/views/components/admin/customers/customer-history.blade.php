<div class="modal fade" id="customerHistoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-body">
                <div class="d-flex justify-content-between p-2">
                    <h5 class="text-dark font-weight-bolder"> <i class="fas fa-history me-2"></i>Customer History</h5>
                    <button type="button" id="closeCustomerHistoryModal" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0" id="history-table">
                        <thead>
                        <tr>
                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start">ID</th>
                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start ps-2">Item/Service Details</th>
                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start">Status</th>
                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start ps-2">Checkin Date</th>
                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start ps-2">Days In</th>
                            <th class="text-uppercase text-dark text-xxs font-weight-bolder text-start ps-2">Total Amount</th>
                        </tr>
                        </thead>
                        <tbody id="customer-history-table-section"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    let table4 = $('#history-table').DataTable({
        "order": [],
    });
</script>
