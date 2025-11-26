@extends('layouts.default');

@section("content")
    <main class="container mt-5 d-flex justify-content-center">
        @if (session()->has('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Failed Message --}}
            @if (session()->has('failed'))
                <div class="alert alert-danger text-center">
                    {{ session('failed') }}
                </div>
            @endif
        <div class="card shadow-sm p-4" style="max-width: 600px; width:100%;">
            <h3 class="mb-3 text-center">Your Tasks</h3>

            @if($getTasks->count() > 0)
                <ul class="list-group">
                    @foreach($getTasks as $task)


                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $task->title }}</strong><br>
                                <small class="text-muted">{{ $task->task }}</small>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary rounded-pill">
                                    {{ $task->lasttime }}
                                </span>

                                {{-- زر إكمال المهمة --}}
                                @if($task->status == "New Task")
                                <a href="{{ route('task.status.update', $task->id) }}"
                               class="btn btn-outline-warning btn-sm">
                                   {{ $task->status }}
                               </a>
                                @else
                                <a href="{{ route('task.status.update', $task->id) }}"
                                class="btn btn-success btn-sm">
                                    {{ $task->status }}
                                </a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
        <div class="alert alert-info text-center mt-3">
            No tasks yet 🌿
        </div>
    @endif

        </div>
    </main>
@endsection


