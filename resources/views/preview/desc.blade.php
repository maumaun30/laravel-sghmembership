@php $previousTypeId = null; @endphp

<ul class="list-group list-group-flush">
    @foreach($details as $item)
        @if(!empty($item->access))
            <li class="list-group-item">
                {{-- Group header by Type of Privilege --}}
                @if($item->top_id !== $previousTypeId)
                    <h6 class="fw-bold mb-2">
                        {{ $item->typeOfPrivilege->type_of_privilege }}
                    </h6>
                    @php $previousTypeId = $item->top_id; @endphp
                @endif

                {{-- Description + Usage indented --}}
                <div class="ms-3">
                    <p class="mb-1">{{ strip_tags($item->lop_description) }}</p>
                    <small class="text-muted d-block mb-2">
                        @switch($item->is_once_used)
                            @case(1) one-time use @break
                            @case(2) unlimited @break
                            @case(3) {{ $item->number_of_usage }} times @break
                            @case(4) once a day @break
                            @case(5) one-time use per outlet @break
                            @case(6) once a day per outlet @break
                            @default <span class="text-danger">Please contact MIS Department.</span>
                        @endswitch
                    </small>
                </div>
            </li>
        @endif
    @endforeach
</ul>