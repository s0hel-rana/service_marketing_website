<div class="project-actions text-right">
    <form action="{{route('subscribe.destroy', encrypt($row->id))}}" method="post">
        <input type="hidden" name="_method" value="DELETE">
        @csrf
        <button class="btn btn-danger btn-sm btnDelete"><i class="fadeIn animated bx bx-trash"></i></button>
    </form>
</div>
<script>
    confirmAlert('.btnDelete')
</script>   


