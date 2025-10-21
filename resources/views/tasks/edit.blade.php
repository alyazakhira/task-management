@extends('layouts.app')
@section('content')
<h2>Edit Task</h2>
<form id="task-edit-form" method="POST" action="{{ route('tasks.update',$task) }}">@csrf @method('PUT')
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" value="{{ $task->title }}" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ $task->description }}</textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-control">
      <option value="to-do" {{ $task->status=='to-do'?'selected':'' }}>To-do</option>
      <option value="in-progress" {{ $task->status=='in-progress'?'selected':'' }}>In-progress</option>
      <option value="done" {{ $task->status=='done'?'selected':'' }}>Done</option>
    </select>
  </div>
  <button class="btn btn-primary" id="save-btn">Save</button>
</form>

<script>
$(function(){
    $('#task-edit-form').on('submit', function(e){
        e.preventDefault();
        var $f = $(this);
        $('#save-btn').prop('disabled', true);
        $.ajax({
            url: $f.attr('action'),
            method: 'POST',
            data: $f.serialize(),
            success: function(){ 
                alert('Task updated.');
                if (window.tasksDataTable) { window.tasksDataTable.ajax.reload(null, false); }
                window.location = '{{ route('tasks.index') }}';
            },
            error: function(xhr){
                alert('Error: ' + (xhr.responseJSON?.message || 'Validation error'));
            },
            complete: function(){ $('#save-btn').prop('disabled', false); }
        });
    });
});
</script>
@endsection
