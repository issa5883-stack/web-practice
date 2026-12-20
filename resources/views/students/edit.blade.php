<html>
    <head>
        <title>Edit Student</title>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    </head>
    <body>
    @include('partials.nav', ['area' => 'admin'])

        <div class="container">
            <h1>Edit Student</h1>

            @if ($errors->any())
                <ul style="color:red">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}" class="form-control" required>
                </div>
                <br>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}" class="form-control" required>
                </div>
                <br>
                <div class="form-group">
                    <label>Current Image:</label><br>
                    @if($student->image)
                        <img src="{{ asset('storage/' . $student->image) }}"
                             alt="Student Image"
                             style="width:100px; height:100px; object-fit:cover; border-radius:8px; border:2px solid #e2e8f0;">
                    @else
                        <span style="color:#999;">No image</span>
                    @endif
                </div>
                <br>
                <div class="form-group">
                    <label for="image">New Image (optional):</label>
                    <input type="file" name="image" id="image" accept="image/*">
                </div>
                <br>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('students.index') }}">back</a>
            </form>
        </div>
    </body>
</html>
