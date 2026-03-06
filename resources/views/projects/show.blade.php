<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $project->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <a href="{{ route('projects.index') }}" class="text-sm text-blue-600 hover:underline">← back</a>
                <h1 class="text-2xl font-semibold mt-2">{{ $project->name }}</h1>
                <p class="text-gray-600 mt-1">{{ $project->description }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($project->boards as $board)
                <div class="rounded-xl bg-white p-4 shadow">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="font-semibold">{{ $board->name }}</h2>
                        <span class="text-xs text-gray-400">#{{ $board->id }}</span>
                    </div>

                    <div class="space-y-3">
                        @forelse($board->tasks as $task)
                            <div class="rounded-lg border p-3">
                                <div class="font-medium">{{ $task->title }}</div>
                                @if($task->description)
                                    <div class="text-sm text-gray-600 mt-1">{{ $task->description }}</div>
                                @endif
                                <div class="text-xs text-gray-400 mt-2">
                                    status: {{ $task->status }} · pos: {{ $task->position }}
                                </div>
                            </div>
                        @empty
                            <div class="text-sm text-gray-500">Нет задач</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>

</html>