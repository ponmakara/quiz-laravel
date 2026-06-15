<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h1>Edit Student</h1>

<form action="{{ route('student.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $student->name }}">
    <br><br>

    <input type="email" name="email" value="{{ $student->email }}">
    <br><br>

    <input type="text" name="phone" value="{{ $student->phone }}">
    <br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>