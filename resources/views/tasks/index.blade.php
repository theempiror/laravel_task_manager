<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Tasks</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-4">
                    <div class="text-lg font-medium text-gray-900 dark:text-gray-100">Task List</div>
                    <div class="flex justify-between items-center flex-wrap gap-2">
                        <button type="button" data-filter-action="all" class="inline-flex items-center px-3 py-2 bg-yellow-600 text-white rounded-md text-sm hover:bg-yellow-700">All Tasks</button>
                        <button type="button" data-filter-action="uncompleted" class="inline-flex items-center px-3 py-2 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">Uncompleted</button>
                        <button type="button" data-filter-action="completed" class="inline-flex items-center px-3 py-2 bg-green-600 text-white rounded-md text-sm hover:bg-green-700">Completed</button>
                        <button type="button" onclick="window.location='{{ route('todolist.create') }}'" class=" inline-flex items-center px-5 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">New Task</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-sm text-gray-500">Done</th>
                                <th class="px-4 py-2 text-left text-sm text-gray-500">Title & Description</th>
                                <th class="px-4 py-2 text-left text-sm text-gray-500">Category</th>
                                <th class="px-4 py-2 text-right text-sm text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                            @forelse($tasks as $task)
                                <tr data-completed="{{ $task->is_completed ? 'true' : 'false' }}">
                                    <td class="px-4 py-3">
                                            {{-- <input type="hidden" name="completed" value="{{ $task->completed ? 0 : 1 }}"> --}}
                                            <label class="inline-flex items-center">
                                                <input type="checkbox" name="completed_checkbox" data-url="{{ route('todolist.toggle', $task->id) }}" class="form-checkbox h-5 w-5 text-indigo-600" {{ $task->is_completed ? 'checked' : '' }}>
                                            </label>
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex flex-col">
                                            <span class="font-medium text-gray-900 dark:text-gray-100">{{ $task->title }}</span>
                                            <span class="text-sm text-gray-500 mt-1">{{ \Illuminate\Support\Str::limit($task->description ?? '', 120) }}</span>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3">
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $task->category->name ?? '—' }}</span>
                                    </td>

                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('todolist.edit', $task) }}" class="text-sm text-indigo-600 hover:underline me-3">Edit</a>
                                        <a href="{{ route('todolist.destroy', $task) }}" data-action="delete" class="text-sm text-red-600 hover:underline">Delete</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">No tasks yet. <a href="{{ route('todolist.create') }}" class="text-indigo-600 hover:underline">Create one</a>.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
