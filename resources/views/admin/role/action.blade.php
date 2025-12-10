<div class="project-actions text-right">
    <form action="{{route('roles.destroy', encrypt($row->id))}}" method="post">
        <input type="hidden" name="_method" value="DELETE">
        @csrf
        <a href="{{ route('roles.edit',encrypt($row->id))}}" class="btn btn-info btn-sm">
            <i class="fadeIn animated bx bx-edit"></i>
        </a>
        <a href="{{ route('roles.addPermissionRole',encrypt($row->id))}}" class="btn btn-info btn-sm">
            PerRole
        </a>
        {{-- <a href="{{ route('roles.show', encrypt($row->id)) }}" class="btn btn-xs btn-primary">
            <i class="fas fa-folder">
            </i> Show
        </a> --}}
        <button class="btn btn-danger btn-sm btnDelete"><i class="fadeIn animated bx bx-trash"></i></button>
    </form>
</div>
<script>
    confirmAlert('.btnDelete')
</script>   


