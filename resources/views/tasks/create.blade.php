@extends('layouts.app')
@section('content')
<h2>Create Task</h2>
<form id="task-create-form" method="POST" action="{{ route('tasks.store') }}">
  @csrf
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-control">
      <option value="to-do">To-do</option>
      <option value="in-progress">In-progress</option>
      <option value="done">Done</option>
    </select>
  </div>
  <button class="btn btn-primary" id="create-btn">Create</button>
</form>

<script>
$(function(){
    $('#task-create-form').on('submit', function(e){
        e.preventDefault();
        var $f = $(this);
        $('#create-btn').prop('disabled', true);
        $.ajax({
            url: $f.attr('action'),
            method: 'POST',
            data: $f.serialize(),
            success: function(){ 
                alert('Task created.');
                // refresh DataTable if present
                if (window.tasksDataTable) { window.tasksDataTable.ajax.reload(null, false); }
                window.location = '{{ route('tasks.index') }}';
            },
            error: function(xhr){
                alert('Error: ' + (xhr.responseJSON?.message || 'Validation error'));
            },
            complete: function(){ $('#create-btn').prop('disabled', false); }
        });
    });
});
</script>
@endsection
