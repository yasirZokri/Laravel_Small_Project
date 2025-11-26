@extends("layouts.default");

@section("content")
    <div class="d-flex justify-content-center mt-5">
        <div class="card shadow-sm p-4" style="max-width: 500px; width: 100%; margin-top: 60px;">

            <form method="POST" action="{{ route("add.task.post") }}">
                @csrf
                <!-- Time Picker at the top -->
                <div class="mb-3">
                    <label class="form-label">Choose Time</label>
                    <input type="time" name="lasttime" class="form-control">
                </div>
                
                <div class="mb-3">
                    <input type="text" name="title" class="form-control" placeholder="Title">
                </div>

                <div class="mb-3">
                    <textarea name="task" class="form-control" rows="3" placeholder="Description"></textarea>
                </div>

                <button class="btn btn-outline-success w-100" type="submit">Add Task</button>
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
            </form>

        </div>
    </div>

@endsection
