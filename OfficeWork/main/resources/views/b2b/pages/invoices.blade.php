@extends('b2b.main')
@section('page-action', 'Customer Portal')
@section('page-title', 'Invoices')
@section('page-content')
    <div class="row">
        <div class="col-12">
            <div class="card min-height-full-body">
                <div class="card-header pb-0">
                    <div class="row justify-content-between">
                        <div class="col-sm-6 col-lg-2 col-xl-2 d-flex align-items-center">
                            <i class="fas fa-receipt me-2" style="font-size: 30px"></i>
                            <h4 class="text-dark font-weight-bolder">Invoices</h4>
                        </div>

                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2 text-center">
                    @if(count($invoices) != 0)
                        <div class="table-responsive p-0 h-100">
                            <table class="table align-items-center justify-content-center mb-0"
                                   id="work-requests-table">
                                <thead>
                                <tr>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center">Ticket
                                        ID
                                    </th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder">Customer</th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">
                                        Status
                                    </th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">
                                        Subtotal
                                    </th>
                                    <th class="text-uppercase text-dark text-xxs font-weight-bolder text-center ps-2">
                                        Total
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($invoices as $invoice)
                                    @php
                                        $ticket = $invoice->ticket->first();
                                        $quote =  isset($ticket) ? $ticket->quote->first() : $invoice->quote;
                                    @endphp
                                    <tr class="cursor-pointer" onclick="showDetails('{{ $invoice->id }}')">
                                        <td>
                                            <span class="text-xs font-weight-bold">{{ $ticket->uid }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <p class="text-sm font-weight-bold mb-0 text-xs" style="text-align: left">
                                                <span class="font-weight-bold text-dark">{{ $invoice->customer->full_name  }} <span
                                                            class="text-danger"><small><i>{{ ucfirst($invoice->customer->business_name) }} </i></small></span></span>
                                                <br> <span
                                                        class="font-weight-normal">{{ $invoice->customer->email }}</span>
                                                <br>
                                                <span class="font-weight-normal">{{ $invoice->customer->phone }}</span>
                                            </p>
                                        </td>
                                        <td class="align-middle text-sm">
                                            @php
                                                $text_color = 'primary';
                                                if ($invoice->status == 'on bench'){
                                                    $text_color = 'info';
                                                }
                                                if ($invoice->status == 'competed'){
                                                    $text_color = 'success';
                                                }
                                            @endphp
                                            <span class="badge badge-sm bg-gradient-{{$text_color}}">{{ ucwords($invoice->status) }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="text-xs font-weight-bold"> {{ '$'.$quote->subtotal }}</span>
                                        </td>

                                        <td class="align-middle">
                                            <span class="text-xs font-weight-bold"> {{ '$'.$quote->total }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-dark font-weight-bolder mt-3 mb-3">No Invoice Available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        let table = $('#work-requests-table').DataTable({
            "order": [],
        });

        function showDetails(id){
            window.location  = '{{ route('b2b.invoices') }}'+'/'+id;
        }
    </script>
@endsection
