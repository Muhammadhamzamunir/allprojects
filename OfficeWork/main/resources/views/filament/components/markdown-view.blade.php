<div class="border border-gray-300 rounded-lg p-4">
    <div class="flex justify-between">
        <h2><b>{{ $title }}</b></h2>
        <span class="badge border rounded-lg py-1 px-2" style="{{ match(strtolower($type)) {
            'bug' => 'background: #fee2e2; color: #b91c1c;',
            'suggestion' => 'background: #e0e7ff; color: #4338ca;',
            'feedback' => 'background: #d1fae5; color: #047857;',
            default => 'background: #f3f4f6; color: #374151;'
        } }}">#{{ ucfirst($type) }}</span>
    </div>
    <br>
    <p>{!! $comment !!}</p>
    <p class="mt-2 text-gray-500">
        <span>
             <span><b>{{ ucfirst($created_by) }}</b></span>
             <span>{{ \Illuminate\Support\Carbon::parse($created_at)->format('M j g:iA') }}</span>
        </span>
    </p>
</div>
<br>
<h2><b>Activity</b></h2>
<div>
    <ul>
        @if($replies->count() > 0)
            @foreach($replies as $reply)
                <li>
                    <p>{!! $reply->comment !!}</p>
                    <p class="mt-2 text-gray-500">
                        <span><b>{{ ucfirst($reply->created_by['user_name']) }}</b></span>
                        <span>{{ \Illuminate\Support\Carbon::parse($reply->created_at)->format('M j g:iA') }}</span>
                    </p>
                </li>
                <br>
            @endforeach
        @else
            <span> No replies yet. </span>
        @endif
    </ul>

</div>

