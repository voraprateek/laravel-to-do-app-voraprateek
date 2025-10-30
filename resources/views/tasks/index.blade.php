@extends('layout')
@section('content')
<div class="card w-full">
    <section id="flash-message">
        <div class="bc-alert bc-alert-success">
        @if(session('success'))
            ✅ {{ session('success')}}
        @endif
        </div>
    </section>
    <section>
        <form class="form grid gap-6" id="add-task-form" action="{{ url('add') }}" method="post">
            @csrf
            <div class="grid gap-2">
                <label for="task_description">Description</label>
                <div class="grid grid-cols-[1fr_180px] gap-2">
                    <input type="text" id="task_description" name="description" placeholder="describe the task..." tabindex="1" autofocus>
                    <button type="button" class="btn" onclick="addTask()" tabindex="3">Add</button>
                </div>
            </div>
            <div class="grid gap-2">
                <label for="task_due_date">Due date</label>
                <input type="date" id="task_due_date" name="due_date" tabindex="2">
            </div>
        </form>
    </section>
    <hr>
    <section>
        <form class="form flex gap-2 mb-6">
            <label for="filter_status">Filter tasks</label>
            @php 
            $currentFilter = ""; 
            $query = request('status');
            if(!empty($query)){
                $currentFilter = trim($query);
            }
            @endphp
            <select id="filter_status" name="status">
                <option value=""  @if(empty($currentFilter) || $currentFilter == "") selected @endif>All</option>
                <option value="open" @if($currentFilter == "open") selected @endif>Open</option>
                <option value="overdue"  @if($currentFilter == "overdue") selected @endif>Overdue</option>
            </select>
            <button type="submit" class="btn">Filter</button>
        </form>
        <ul class="grid gap-4">
            @foreach ($tasks as $task)
            <li class="flex items-center gap-4" id="task-{{ $task->id }}">
                <div class="flex flex-col gap-1 mr-auto flex-1">
                    <!-- Display Mode -->
                    <div id="display-{{ $task->id }}">
                        <p class="text-sm font-medium leading-none @if($task->done == 1) line-through @endif cursor-pointer hover:text-blue-600" onclick="enableEdit({{ $task->id }})">{{ $task->description }}</p>
                        <p class="text-sm font-muted leading-none @if($task->done == 1) line-through @endif cursor-pointer hover:text-blue-600" onclick="enableEdit({{ $task->id }})">{{ $task->due_date }}</p>
                    </div>
                    <!-- Edit Mode -->
                    <div id="edit-{{ $task->id }}" style="display: none;">
                        <form class="form grid gap-2" id="edit-form-{{ $task->id }}">
                            @csrf
                            <input type="text" id="edit-description-{{ $task->id }}" name="description" value="{{ $task->description }}" class="w-full" required>
                            <input type="date" id="edit-due-date-{{ $task->id }}" name="due_date" value="{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}" class="w-full">
                            <div class="flex gap-2">
                                <button type="button" class="btn-sm" onclick="saveTask({{ $task->id }})">Save</button>
                                <button type="button" class="btn-sm-outline" onclick="cancelEdit({{ $task->id }}, '{{ $task->description }}', '{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}')">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
                @if ($task->done == 0)
                    <form class="form" id="mark-as-done-form-{{ $task->id }}">
                        @csrf
                        <button type="button" class="btn-sm-outline" onclick="markAsDone({{ $task->id }})">Done</button>
                    </form>
                @endif
            </li>
            @endforeach
        </ul>
    </section>
</div>
@endsection
@section('script')
<script>
  const today = new Date().toISOString().split('T')[0];
  document.getElementById("task_due_date").setAttribute("min", today);
</script>
<script>
    function addTask() {
        var description = $.trim($('#task_description').val());
        var due_date = $('#task_due_date').val();
        $('#task_description').css('border-color', '');
        if (description == '') {
            $('#task_description').css('border-color', 'red');
            return false;
        }
        $.ajax({
            url: '{{ url('add') }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: $('#add-task-form').serialize(),
            success: function(response) {
                window.location.reload();
            }
        });
    }
    function markAsDone(taskId) {
        $.ajax({
            url: '{{ url('mark-as-done') }}/'+taskId,
            type: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: $('#mark-as-done-form-'+taskId).serialize(),
            success: function(response) {
                window.location.reload();
            }
        });
    }

    function enableEdit(taskId) {
        $('#display-'+taskId).hide();
        $('#edit-'+taskId).show();
        const today = new Date().toISOString().split('T')[0];
        $('#edit-due-date-'+taskId).attr('min', today);
    }

    function cancelEdit(taskId, originalDescription, originalDueDate) {
        $('#edit-'+taskId).hide();
        $('#display-'+taskId).show();
        $('#edit-description-'+taskId).val(originalDescription);
        $('#edit-due-date-'+taskId).val(originalDueDate);
    }

    function saveTask(taskId) {
        var description = $.trim($('#edit-description-'+taskId).val());
        $('#edit-description-'+taskId).css('border-color', '');
        if (description == '') {
            $('#edit-description-'+taskId).css('border-color', 'red');
            return false;
        }
        $.ajax({
            url: '{{ url('update') }}/'+taskId,
            type: 'PUT',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: $('#edit-form-'+taskId).serialize(),
            success: function(response) {
                window.location.reload();
            }
        });
    }
</script>
<script>
    setTimeout(() => {
        const flash = document.getElementById('flash-message');
        if (flash) {
            flash.style.transition = 'opacity 0.5s ease, visibility 0.5s ease';
            flash.style.opacity = '0';
            flash.style.visibility = 'hidden';
        }
    }, 5000);
</script>
@endsection