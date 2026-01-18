<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task view</title>
    <link rel="stylesheet" href="{{ asset('design/view-task.css') }}">
</head>
<body>
    <div class="container-task">
    <div class="container-name-ver">
        @if ($task->status === 'open')
        <span class="status-open">{{ $task->status }}</span>
        @elseif ($task->status === 'done')
        <span class="status-done">{{ $task->status }}</span>
        @elseif ($task->status === 'canceled')
        <span class="status-canceled">{{ $task->status }}</span>
        @else
        <span class="status-in-progress">{{ $task->status }}</span>
        @endif
    <h1>{{ $task->name }}</h1>
    <select class="ver-sel" id="verSel">
    @foreach ($versions as $version)
        <option
            data-description="{{ $version->description }}"
            data-excel="{{ $version->excel_path ? asset('storage/'.$version->excel_path) : '' }}"
        >
            v{{ $version->version_number }}
        </option>
    @endforeach
    </select>
    </div>
    <div class="container-body-task">
    <div class="column-task">
        <h3>Action number: {{ $task->action_number }} </h3>
        <h3>Program: {{ $task->program }}</h3>
        <h3>Requester: {{ $task->requester }}</h3>
    </div>
    
    <div class="desc-box">
        <h2>Description:</h2>
        <p class="desc" id="verDesc">
        {{ $versions->first()?->description ?? 'Sem descrição disponível' }}
        </p>
    </div>
    </div>
    <div class="links-cont">
    <a
        id="downloadExcel"
        href="#"
        download
        class="download-btn"
    >
        Excel
    </a>
    <div class="links">
    <a href="{{ route('home') }}">Close task</a>
    <a href="{{ route('version', $task->id) }}">New Version</a>
    </div>
    </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
    const verSel = document.getElementById("verSel");
    const verDesc = document.getElementById("verDesc");
    const downloadBtn = document.getElementById("downloadExcel");

    function updateView() {
        const opt = verSel.options[verSel.selectedIndex];

        verDesc.textContent =
            opt.dataset.description || "No description available";

        if (opt.dataset.excel) {
            downloadBtn.href = opt.dataset.excel;
            downloadBtn.style.display = "inline-block";
        } else {
            downloadBtn.style.display = "none";
        }
    }

    verSel.addEventListener("change", updateView);
    updateView();
    });
    </script>
</body>
</html>