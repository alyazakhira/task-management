<div class="btn-group btn-group-sm" role="group">
  <button type="button" class="btn btn-info showTaskBtn" data-id="{{ $task->id }}">
    <i class="bi bi-info-circle"></i> Info
  </button>

  @can('update', $task)
    <button type="button" class="btn btn-warning editTaskBtn" data-id="{{ $task->id }}">
      <i class="bi bi-pencil"></i> Update
    </button>
  @endcan

  @can('delete', $task)
    <button type="button" class="btn btn-danger deleteTaskBtn" data-id="{{ $task->id }}">
      <i class="bi bi-trash"></i> Delete
    </button>
  @endcan
</div>
