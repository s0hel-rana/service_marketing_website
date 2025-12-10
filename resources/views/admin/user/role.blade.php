@if($row->getRoleNames()->isNotEmpty())
<span class="badge rounded-pill bg-primary me-1">
    {!! $row->getRoleNames()->implode("</span> <span class='badge rounded-pill bg-primary'>") !!}
</span>
@endif