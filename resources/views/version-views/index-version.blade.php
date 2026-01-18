<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Version form</title>
    <link rel="stylesheet" href="{{ asset('design/task.css') }}">
</head>
<body>
    
    <form class="form-task" method="POST" action="{{ route('add-version', $task->id) }}" enctype="multipart/form-data">
    @csrf

    <h1>Version Form</h1>
    <select name="status" class="task-sel">
        <option value="" selected disabled>Select an option</option>
        <option value="open">Open</option>
        <option value="in_progress">In progress</option>
        <option value="canceled">cancelled</option>
        <option value="done">Done</option>
    </select>
    <input name="description" type="text" placeholder="Description" class="task-inputs">

    <label for="excel">Upload library</label>
    <input class="task-inputs" 
        type="file" 
        name="excel" 
        id="excel"
        accept=".xls,.xlsx,.xlsm"
        required
    >
    <div class="task-bts">
    <a class="back-bt" href="{{ route('home') }}">Go back</a>
    <button class="add-bt" type="submit">Add version</button>
    </div>
    </form>
</body>
</html>