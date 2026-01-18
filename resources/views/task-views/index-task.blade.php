<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task form</title>
    <link rel="stylesheet" href="{{ asset('design/task.css') }}">
</head>
<body>
    
    <form class="form-task" method="POST" action="{{ route('add-task') }}">
    @csrf

    <h1>Task Form</h1>
    <input name="name" type="text" placeholder="Task Name" class="task-inputs">
    <select name="status" class="task-sel">
        <option value="" selected disabled>Select an option</option>
        <option value="open">Open</option>
        <option value="in_progress">In progress</option>
        <option value="canceled">cancelled</option>
        <option value="done">Done</option>
    </select>
    <input name="action_number" type="text" placeholder="Action Number" class="task-inputs">
    <input name="description" type="text" placeholder="Description" class="task-inputs">
    <input name="category" type="text" placeholder="Category" class="task-inputs">
    <input name="program" type="text" placeholder="Program" class="task-inputs">
    <input name="requester" type="text" placeholder="Requester" class="task-inputs"> 

    <div class="task-bts">
    <a class="back-bt" href="{{ route('home') }}">Go back</a>
    <button class="add-bt" type="submit">Add task</button>
    </div>
    </form>
</body>
</html>