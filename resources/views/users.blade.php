<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users and Tasks</title>
    <style>
        body{font-family: Arial, Helvetica, sans-serif; padding:20px}
        .user{margin-bottom:24px}
        .task{margin-left:18px}
        .completed{color:green}
        .not-completed{color:red}
    </style>
</head>
<body>
    <h1>Usuarios y sus tareas</h1>

    @forelse($users as $user)
        <div class="user">
            <h2>{{ $user->name }} &lt;{{ $user->email }}&gt;</h2>
            @if($user->tasks->isEmpty())
                <p>No tiene tareas.</p>
            @else
                <ul>
                    @foreach($user->tasks as $task)
                        <li class="task">
                            <strong>{{ $task->title }}</strong> -
                            <span class="{{ $task->completed ? 'completed' : 'not-completed' }}">{{ $task->completed ? 'Completada' : 'Pendiente' }}</span>
                            <div>{{ $task->description }}</div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @empty
        <p>No hay usuarios.</p>
    @endforelse
</body>
</html>
