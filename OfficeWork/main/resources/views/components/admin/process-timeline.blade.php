<style>
    .clearfix:after {
        clear: both;
        content: "";
        display: block;
        height: 0;
    }
    .container {
        margin: 0 auto;
    }
    .wrapper {
        display: table-cell;
        height: 0px;
        vertical-align: middle;
        font-family: Open Sans !important;
        font-weight: 600 !important;
    }
    .nav {
        margin-top: 2px;
    }
    .pull-right {
        float: right;
    }
    a, a:active {
        color: #212121;
        text-decoration: none;
    }
    a:hover {
        color: #999;
    }
    .arrow-steps .step {
        font-size: 14px;
        text-align: center;
        color: #666;
        cursor: default;
        margin: 0 3px;
        padding: 7px 20px 7px 30px;
        float: left;
        position: relative;
        background-color: #e7e7e7;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        transition: background-color 0.2s ease;
    }
    .arrow-steps .step:after,
    .arrow-steps .step:before {
        content: " ";
        position: absolute;
        top: 0;
        right: -17px;
        width: 0;
        height: 0;
        border-top: 19px solid transparent;
        border-bottom: 17px solid transparent;
        border-left: 17px solid #e7e7e7;
        z-index: 2;
        transition: border-color 0.2s ease;
    }
    .arrow-steps .step:before {
        right: auto;
        left: 0;
        border-left: 17px solid #fff;
        z-index: 0;
    }
    .arrow-steps .step:first-child:before {
        border: none;
    }
    .arrow-steps .step:first-child {
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    }
    .arrow-steps .step span {
        position: relative;
    }
    .arrow-steps .step span:before {
        opacity: 0;
        content: "✔";
        position: absolute;
        top: -2px;
        left: -20px;
        color: #06ac77;
    }
    .arrow-steps .step.done span:before {
        opacity: 1;
        -webkit-transition: opacity 0.3s ease 0.5s;
        -moz-transition: opacity 0.3s ease 0.5s;
        -ms-transition: opacity 0.3s ease 0.5s;
        transition: opacity 0.3s ease 0.5s;
    }
    .arrow-steps .step.current {
        color: #fff;
        background-color: #cb0c9f;
    }
    .arrow-steps .step.current:after {
        border-left: 17px solid #cb0c9f;
    }
    .arrow-steps .step.completed {
        color: #fff;
        background-color: #cb0c9f61;
    }
    .arrow-steps .step.completed:after {
        border-left: 17px solid #cb0c9f61;
    }
    @media (max-width: 765px) {
        .arrow-steps .step {
            min-width: 35px;
            padding: 1px 5px 1px 19px;
        }
        .arrow-steps .step:after, .arrow-steps .step:before {
            border-top: 13px solid transparent;
            border-bottom: 12px solid transparent;
            border-left: 17px solid #e7e7e7;
        }
    }
</style>
@php
    $work_request = $ticket?->work_request->first();
    $checkin = $ticket?->checkin->first();
    $diagnostics = $ticket?->diagnostics->first();
    $customer_quote = $ticket?->customer_quote->first();

@endphp
<div class="container-fluid my-0 p-0">
    <div class="wrapper">
        <div class="arrow-steps clearfix">
            <div class="step" id="request" style="width:145px"> <span> Request</span> </div>
            <div class="step" id="checkin" style="width: 130px"> <span>Checkin</span> </div>
            @if(!is_null($diagnostics))
                <div class="step" id="diagnostics" style="width: 130px"> <span>Diagnostics</span> </div>
            @endif
            <div class="step" id="quote" style="width: 130px"> <span>Quote</span> </div>
            <div class="step" id="work_order" style="width: 130px"> <span>Work Order</span> </div>
            <div class="step" id="invoice" style="width: 130px"> <span>Invoice</span> </div>
        </div>
    </div>
</div>
<br>
<script>
    let current_phase = '{{ $phase }}';
    let ticket = '{{ $ticket }}';
    let work_request = '{{ $work_request }}';
    let checkin = '{{ $checkin }}';
    let diagnostics = '{{ $diagnostics }}';
    let quote = '{{ $customer_quote }}';

    switch (current_phase){
        case 'work_request':
            $('#request').addClass('current');
            break;
        case 'checkin':
            if(ticket != '' && work_request != ''){
                $('#request').addClass('completed');
            }
            $('#checkin').addClass('current');
            break;

        case 'quote':
            if(ticket != '' && work_request != ''){
                $('#request').addClass('completed');
            }
            $('#checkin').addClass('completed');
            $('#quote').addClass('current');
            if(ticket != '' && diagnostics != ''){
                $('#diagnostics').addClass('completed');
            }
            break;

        case 'diagnostics':
            if(ticket != '' && work_request != ''){
                $('#request').addClass('completed');
            }
            $('#checkin').addClass('completed');
            $('#diagnostics').addClass('current');
            break;

        case 'work_order':
            if(ticket != '' && work_request != ''){
                $('#request').addClass('completed');
            }
            if(ticket != '' && checkin != ''){
                $('#checkin').addClass('completed');
            }
            if(ticket != '' && diagnostics != ''){
                $('#diagnostics').addClass('completed');
            }
            if(ticket != '' && quote != ''){
                $('#quote').addClass('completed');
            }
            $('#work_order').addClass('current');
            break;

        case 'invoice':
            if(ticket != '' && work_request != ''){
                $('#request').addClass('completed');
            }
            if(ticket != '' && checkin != ''){
                $('#checkin').addClass('completed');
            }
            if(ticket != '' && diagnostics != ''){
                $('#diagnostics').addClass('completed');
            }
            if(ticket != '' && quote != ''){
                $('#quote').addClass('completed');
            }
            $('#work_order').addClass('completed');
            $('#invoice').addClass('current');
            break;
    }
</script>
