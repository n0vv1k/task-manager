<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Projects</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold">Projects</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($projects as $project)
                <a href="{{ route('projects.show', $project) }}"
                    class="block rounded-xl bg-white p-4 shadow hover:shadow-md transition">
                    <div class="text-lg font-medium">{{ $project->name }}</div>
                    <div class="text-sm text-gray-600 mt-1">{{ $project->description ?? '—' }}</div>
                    <div class="text-xs text-gray-400 mt-3">#{{ $project->id }}</div>
                </a>
            @endforeach
        </div>
    </div>
</body>

</html>