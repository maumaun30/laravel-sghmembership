@php $previousTypeId = null; @endphp
<h6 class="fw-bold mb-3">Membership Privileges</h6>
<ul class="list-group list-group-flush small">
  @foreach($details as $item)
    @if(!empty($item->access))
    <li class="list-group-item">
    {{-- Group header by Type of Privilege --}}
    @if($item->top_id !== $previousTypeId)
        <h6 class="fw-bold mb-1">
            {{ $item->typeOfPrivilege->type_of_privilege }}
        </h6>
        @php $previousTypeId = $item->top_id; @endphp
    @endif

    {{-- Description + Usage indented --}}
    <p class="mb-1">{{ strip_tags($item->lop_description) }}</p>
    </li>
    @endif
  @endforeach
</ul>