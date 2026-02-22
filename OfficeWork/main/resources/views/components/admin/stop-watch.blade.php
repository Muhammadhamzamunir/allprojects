@php
    $working_time = "00:00:00";
    if($model?->timer_status == 'working'){
       $diff = \Illuminate\Support\Carbon::now()->diff($model->updated_at)->format('%H:%I:%S');
       $seconds1 = \Illuminate\Support\Carbon::createFromFormat('H:i:s', $model->timer)->secondsSinceMidnight();
       $seconds2 = \Illuminate\Support\Carbon::createFromFormat('H:i:s',$diff)->secondsSinceMidnight();
       $working_time = \Illuminate\Support\Carbon::createFromTime(0, 0, 0)->addSeconds($seconds1 + $seconds2)->format('H:i:s');
    }
 @endphp
<div class="d-flex">
    <div class="timer-action-section d-flex align-items-center">
        @if(isset($model?->technician) && app('user')->id != $model?->technician?->id)

        @else
            <small class="text-xs text-danger me-2 d-none" id="working-error">Working on Another Ticket</small>
            <div class="timer-action-btn text-secondary play watch-start-btn {{ $model?->status == 'completed' ? 'point-event-none' : '' }}" onclick="watchStart('{{ $url }}')"><i class="fas fa-play text-xxs"></i></div>
            <div class="timer-action-btn text-secondary ms-2 {{ $model?->status == 'completed' ? 'point-event-none' : '' }}" onclick="watchReset('{{ $url }}')"><i class="fas fa-undo text-xxs"></i></div>
        @endif

        <span class="font-weight-bolder timer ms-3" style="font-size: 22px">{{ $model?->timer }}</span>
{{--        <i class="fas fa-thumbtack ms-1 cursor-pointer" id="pinAssessmentStopwatchAction" onclick="changePinnedStopwatch()"></i>--}}
    </div>
</div>

<script>
    let [hours, minutes, seconds] = [0,0,0];
    timer = null;

    $(document).ready(function () {
        let prev_timer = '{{ $model?->timer_status == 'idle' ? $model?->timer : $working_time }}';
        let prev_count = prev_timer.split(":");
        [hours, minutes, seconds] = [parseInt(prev_count[0]), parseInt(prev_count[1]), parseInt(prev_count[2])];
        let h = hours < 10 ? "0" + hours : hours;
        let m = minutes < 10 ? "0" + minutes : minutes;
        let s = seconds < 10 ? "0" + seconds : seconds;
        $('.timer').html(h +":"+ m +":"+ s);
        let countup = hours +":"+ minutes +":"+ seconds;
        localStorage.setItem('countup', countup);
        localStorage.setItem('stopwatch-state', '{{ $model?->timer_status == 'working' ? 'play' : 'stop' }}' );
        if('{{ $model?->timer_status }}' === 'working'){
            watchStart('{{ $url }}');
        }
    });

    window.onbeforeunload = function() {
        if($('#mark-as-completed').is(':checked') || '{{ $model?->status != 'diagnostics in progress' }}'){
            return;
        }
        changeStatusAJAX('{{ $url }}');
    }

    document.addEventListener('visibilitychange', function() {
        if($('#mark-as-completed').is(':checked') || '{{ $model?->status != 'diagnostics in progress' }}') return;
        if (document.hidden) {
            changeStatusAJAX('{{ $url }}');
        }
    });

    function stopwatch(){
        seconds++;
        if(seconds == 60){
            seconds = 0;
            minutes++;
            if(minutes == 60){
                minutes = 0;
                hours++;
            }
        }
        let h = hours < 10 ? "0" + hours : hours;
        let m = minutes < 10 ? "0" + minutes : minutes;
        let s = seconds < 10 ? "0" + seconds : seconds;
        let countup = hours +":"+ minutes +":"+ seconds;
        $('.timer').html(h +":"+ m +":"+ s);
        localStorage.setItem('countup', countup);
    }

    function watchStart(url){
        if($('.watch-start-btn').hasClass('play')){
            $('.watch-start-btn').html('<i class="fas fa-stop text-xxs"></i>').removeClass('play').addClass('stop');
            @if(request()->routeIs('checkin.*'))
                $('#process-status').text('Diagnostics In Progress');
                $('input[name="status"]').val('diagnostics in progress');
            @else
                $('#process-status').text('In Progress');
                $('input[name="status"]').val('in progress');
            @endif

            if(timer !== null){
                clearInterval(timer);
            }
            timer = setInterval(stopwatch, 1000);
            localStorage.setItem('stopwatch-state', 'play');
            $('#technician').val('{{ auth()->user()->id }}');
            changeStatusAJAX(url);
        }else{
            watchStop();
        }
    }
    function watchStop(){
        $('.watch-start-btn').html('<i class="fas fa-play text-xxs"></i>').addClass('play').removeClass('stop');
        $('#working-error').addClass('d-none');
        localStorage.setItem('stopwatch-state', 'stop');
        clearInterval(timer);
        changeStatusAJAX('{{ $url }}');
    }

    function watchReset(url){
        $('.watch-start-btn').html('<i class="fas fa-play text-xxs"></i>');
        changeStatusAJAX(url, true)
        clearInterval(timer);
        [hours, minutes, seconds] = [0,0,0];
        $('.timer').html("00:00:00");
        if (localStorage.getItem("countup") != null) {
            localStorage.removeItem('countup');
        }
        if (localStorage.getItem('stopwatch-state') != null) {
            localStorage.removeItem('stopwatch-state');
        }
        if (localStorage.getItem("pinSection") != null) {
            localStorage.removeItem('pinSection');
        }
    }

    function changePinnedStopwatch(){
        if($('.assessment-timer-section').hasClass('d-none')){
            $('.assessment-timer-section').removeClass('d-none');
            localStorage.setItem('pinSection', true);
            $("#pinAssessmentStopwatchAction").addClass('text-danger');
        }else{
            $('.assessment-timer-section').addClass('d-none');
            localStorage.setItem('pinSection', false);
            $("#pinAssessmentStopwatchAction").removeClass('text-danger');
        }
    }

    function changeStatusAJAX(url, reset = false){
        if('{{ isset($model?->technician) }}' && ('{{ app('user')->id }}' !== '{{  $model?->technician?->id }}')){
            return;
        }
       let timer = getCurrentTimer();
        let status = 'in progress';
        @if(request()->routeIs('checkin.*'))
            status = 'diagnostics in progress';
        @endif

        let data = {
            '_method' : 'PUT',
            'status' : status,
            'timer_status' : timer.status,
            'timer' : timer.time,
            'technician_id' : '{{ $model?->technician ? $model?->technician?->id : app('user')->id }}',
        };
        $.ajax({
            method: 'POST',
            url: url,
            data: data,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success:  function (xhr) {
                // localStorage.clear();
            }
        });
    }

    function getCurrentTimer(){
        let timer = localStorage.getItem("countup") != null ?  localStorage.getItem('countup') : '0:0:0';
        let timer_status = localStorage.getItem("stopwatch-state") != null && localStorage.getItem('stopwatch-state') === 'play'? 'working' : 'idle';

        let t_timer = timer.split(':');
        let h = parseInt(t_timer[0]) < 10 ? "0" + parseInt(t_timer[0]) : parseInt(t_timer[0]);
        let m = parseInt(t_timer[1]) < 10 ? "0" + parseInt(t_timer[1]) : parseInt(t_timer[1]);
        let s = parseInt(t_timer[2]) < 10 ? "0" + parseInt(t_timer[2]) : parseInt(t_timer[2]);
        timer = h +":"+ m +":"+ s;
        return {
            time: timer,
            status: timer_status,
        }
    }
</script>
