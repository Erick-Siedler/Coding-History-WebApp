<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('design/home.css') }}">
</head>
<body>
    <div class="header">
    <form class="form-header" method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit">Log out</button>
        <div class="container-search">
        <img src="imgs/search-icon.png" alt="search">
        <input type="text" placeholder="Search task" id="searchInput">
        </div>
    </form>
        
    </div>
    <div class="bts-task">
        <a href="{{ route('task') }}" class="btn">
            Add Task
        </a>
    </div>
    <div class="container-cards">
        @foreach ($tasks as $task)
        <div class="card" 
        data-name="{{ strtolower($task->name) }}"
        data-action="{{ strtolower($task->action_number) }}"
        data-program="{{ strtolower($task->program) }}"
        data-status="{{ strtolower($task->status) }}">

            @if ($task->status === 'open')
            <span class="status-open">{{ $task->status }}</span>
            @elseif ($task->status === 'done')
            <span class="status-done">{{ $task->status }}</span>
            @elseif ($task->status === 'canceled')
            <span class="status-canceled">{{ $task->status }}</span>
            @else
            <span class="status-in-progress">{{ $task->status }}</span>
            @endif

            <div class="card-top-bottom">
            <div class="card-top">
            <h3>{{ $task->name }}</h3>
            <h4>{{ $task->action_number }} - {{ $task->program }}</h4>
            </div>
            <a class="view-bt" href="{{ route('view-task', $task->id) }}">view task</a>
            </div>
        </div>
        @endforeach
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const searchInput = document.getElementById("searchInput");
        const cards = document.querySelectorAll(".card");

        if (!searchInput) return;

        searchInput.addEventListener("input", () => {
            const value = searchInput.value.toLowerCase();

            cards.forEach(card => {
                const name = card.dataset.name;
                const action = card.dataset.action;
                const program = card.dataset.program;
                const status = card.dataset.status;

                const match =
                    name.includes(value) ||
                    action.includes(value) ||
                    program.includes(value) ||
                    status.includes(value);

                card.style.display = match ? "flex" : "none";
            });
        });
    });
    </script>
</body>
</html>