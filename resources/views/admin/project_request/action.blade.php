<div class="text-right project-actions">
    <form action="{{route('project_request.destroy', encrypt($row->id))}}" method="post">
        <input type="hidden" name="_method" value="DELETE">
        @csrf
        <a href="{{ route('project_request.show', encrypt($row->id)) }}" class="btn btn-primary btn-sm">
            <i class="fadeIn animated bx bx-show">
            </i>
        </a>
        <button class="btn btn-danger btn-sm btnDelete"><i class="fadeIn animated bx bx-trash"></i></button>
    </form>
</div>
<script>
    confirmAlert('.btnDelete')
</script>


