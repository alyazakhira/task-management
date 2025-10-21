@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>Tasks</h3>
  <button id="createTaskBtn" class="btn btn-primary">Create Task</button>
</div>

<div id="alert-container"></div>

<div class="mb-3">
  <select id="filterStatus" class="form-select w-auto d-inline">
    <option value="">All status</option>
    <option value="to-do">To-do</option>
    <option value="in-progress">In-progress</option>
    <option value="done">Done</option>
  </select>
  <input id="globalSearch" class="form-control w-25 d-inline" placeholder="Search...">
</div>

<table id="tasksTable" class="display table table-bordered" style="width:100%">
  <thead>
    <tr>
      <th>ID</th>
      <th>Title</th>
      <th>Description</th>
      <th>Status</th>
      <th>User</th>
      <th>Actions</th>
    </tr>
  </thead>
</table>

<!-- Modal for create -->
<div class="modal fade" id="createTaskModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="createTaskForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="modalTitle" class="modal-title">Create Task</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="task_id">
          <div class="mb-3">
            <label>Title</label>
            <input id="title" name="title" class="form-control"/>
            <div class="invalid-feedback" id="error-title"></div>
          </div>
          <div class="mb-3">
            <label>Description</label>
            <textarea id="description" name="description" class="form-control"></textarea>
            <div class="invalid-feedback" id="error-description"></div>
          </div>
          <div class="mb-3">
            <label>Status</label>
            <select id="status" name="status" class="form-select">
              <option value="to-do">to-do</option>
              <option value="in-progress">in-progress</option>
              <option value="done">done</option>
            </select>
            <div class="invalid-feedback" id="error-status"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" id="saveBtn" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal for show details -->
<div class="modal fade" id="showTaskModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Task Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>ID:</strong> <span id="show_id"></span></p>
        <p><strong>Title:</strong> <span id="show_title"></span></p>
        <p><strong>Description:</strong> <span id="show_description"></span></p>
        <p><strong>Status:</strong> <span id="show_status"></span></p>
        <p><strong>User:</strong> <span id="show_user"></span></p>
        <p><strong>Created At:</strong> <span id="show_created_at"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal for edit -->
<div class="modal fade" id="editTaskModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Task</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="editTaskForm">
        @csrf
        @method('PUT')
        <input type="hidden" id="edit_task_id" name="id">
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_title" class="form-label">Title</label>
            <input type="text" class="form-control" id="edit_title" name="title">
          </div>
          <div class="mb-3">
            <label for="edit_description" class="form-label">Description</label>
            <textarea class="form-control" id="edit_description" name="description"></textarea>
          </div>
          <div class="mb-3">
            <label for="edit_status" class="form-label">Status</label>
            <select class="form-select" id="edit_status" name="status">
              <option value="to-do">To-Do</option>
              <option value="in-progress">In Progress</option>
              <option value="done">Done</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
$(function(){
  $.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
  });

  // Just in case to show proper alert on frontend
  function showAlert(html) {
    $('#alert-container').html(html);
  }

  const table = $('#tasksTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('tasks.index') }}",
      data: function(d) {
        d.status = $('#filterStatus').val();
        d.search = $('#globalSearch').val();
      }
    },
    columns: [
      { data: 'id' },
      { data: 'title' },
      { data: 'description' },
      { data: 'status' },
      { data: 'user.name', name: 'user.name' },
      { data: 'actions', orderable: false, searchable: false }
    ],
    pageLength: 10,
  });

  // To reload when searching/filtering
  $('#filterStatus, #globalSearch').on('change keyup', function(){
    table.ajax.reload();
  });

  // Create button handler
  $('#createTaskBtn').click(function(){
    $('#createTaskForm')[0].reset();
    $('#task_id').val('');
    $('#modalTitle').text('Create Task');
    $('#createTaskModal').modal('show');
    clearErrors();
  });

  // Show button handler
  $(document).on('click', '.showTaskBtn', function () {
      const id = $(this).data('id');

      $.ajax({
          url: `/tasks/${id}`,
          type: 'GET',
          success: function (res) {
              $('#show_id').text(res.id);
              $('#show_title').text(res.title);
              $('#show_description').text(res.description);
              $('#show_status').text(res.status);
              $('#show_user').text(res.user.name);
              $('#show_created_at').text(res.created_at);

              $('#showTaskModal').modal('show');
          },
          error: function (xhr) {
              console.error(xhr.responseText);
              alert('Failed to load task info.');
          }
      });
  });

  // Update button handler
  $(document).on('click', '.editTaskBtn', function () {
      const id = $(this).data('id');

      $.ajax({
          url: `/tasks/${id}/edit`,
          type: 'GET',
          success: function (res) {
              $('#edit_task_id').val(res.id);
              $('#edit_title').val(res.title);
              $('#edit_description').val(res.description);
              $('#edit_status').val(res.status);
              $('#editTaskModal').modal('show');
          },
          error: function (xhr) {
              console.error(xhr.responseText);
              alert('Failed to load edit form.');
          }
      });
  });

  // Store data
  $('#createTaskForm').submit(function(e){
    e.preventDefault();
    const id = $('#task_id').val();
    const url = id ? `/tasks/${id}` : '/tasks';
    const method = id ? 'PUT' : 'POST';
    $.ajax({
      url,
      method,
      data: {
        title: $('#title').val(),
        description: $('#description').val(),
        status: $('#status').val()
      },
      success(res){
        $('#createTaskModal').modal('hide');
        table.ajax.reload(null, false);
      },
      error(xhr){
        if (xhr.status === 422) {
          const errors = xhr.responseJSON.errors;
          Object.keys(errors).forEach(k => {
            $(`#${k}`).addClass('is-invalid');
            $(`#error-${k}`).text(errors[k][0]);
          });
        } else {
          alert('Error: ' + (xhr.responseJSON?.message || 'Unknown'));
        }
      }
    });
  });

  // Update data
  $('#editTaskForm').on('submit', function (e) {
    e.preventDefault();

    const id = $('#edit_task_id').val();
    const formData = {
        _token: $('meta[name="csrf-token"]').attr('content'),
        _method: 'PUT',
        title: $('#edit_title').val(),
        description: $('#edit_description').val(),
        status: $('#edit_status').val(),
    };

    $.ajax({
        url: `/tasks/${id}`,
        type: 'POST', // Laravel will treat it as PUT via _method
        data: formData,
        success: function (res) {
            if (res.success) {
                $('#editTaskModal').modal('hide');
                $('#tasksTable').DataTable().ajax.reload(null, false);
            } else {
                alert('Update failed.');
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Error updating task.');
        }
    });
  });

 // Delete data
  $('#tasksTable').on('click', '.deleteTaskBtn', function(){
    if (!confirm('Delete this task?')) return;
    const id = $(this).data('id');
    $.ajax({
      url: `/tasks/${id}`,
      method: 'DELETE',
      success(){
        table.ajax.reload(null, false);
      },
      error(){ alert('Failed to delete'); }
    });
  });

});
</script>
@endpush
