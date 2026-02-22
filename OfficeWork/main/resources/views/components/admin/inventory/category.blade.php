<div class="accordion" id="accordion-{{ $category->id }}">
    @php
        $count = $category->children->count();
    @endphp
    <div class="d-flex justify-content-start align-items-center px-2">
        @if($count > 0)
            <i class="fas fa-folder-minus cursor-pointer toggle-action-{{ $category->id }} me-1 text-sm" onclick="toggleIcon('{{ $category->id }}')" data-toggle="collapse" data-target="#collapse-{{ $category->id }}" aria-controls="collapse-{{ $category->id }}"  aria-expanded="true"></i>
        @else
            <i class="fas fa-circle me-1 text-xs"></i>
        @endif
        <u onclick="javascript:window.location='{{ route('settings.inventory-category.edit', $category) }}';" class="font-weight-bold text-sm m-0 ms-2 cursor-pointer">{{ $category->name }} @if($count > 0) ({{ $count }}) @endif</u>
    </div>
    <div class="px-2 py-0" style="border-left: 2px dashed #e9ebec !important; margin-left: 13px !important;">
        <div id="collapse-{{ $category->id }}" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion-{{ $category->id }}">
            @foreach($category->children as $child)
                <x-inventory-category :category="$child"></x-inventory-category>
            @endforeach
        </div>
    </div>
</div>

<script>
    function toggleIcon(id){
        var $icon = $(`.toggle-action-${ id }`);
        if ($icon.hasClass('fas fa-folder')) {
            $icon.removeClass('fas fa-folder').addClass('fas fa-folder-minus');
        } else {
            $icon.removeClass('fas fa-folder-minus').addClass('fas fa-folder');
        }
    }
</script>
