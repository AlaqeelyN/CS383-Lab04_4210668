<!DOCTYPE html>
<html>
<head>
    <title>Pagination</title>
</head>
<body>

<h2>All Persons</h2>
<table border="1">
    <tr><th>ID</th><th>Name</th><th>Birthday</th><th>Sex</th><th>Department</th><th>Role</th><th>Phone</th><th>Age</th></tr>
    @foreach($all as $person)
    <tr>
        <td>{{ $person->id }}</td>
        <td>{{ $person->name }}</td>
        <td>{{ $person->birthday }}</td>
        <td>{{ $person->sex }}</td>
        <td>{{ $person->department }}</td>
        <td>{{ $person->role }}</td>
        <td>{{ $person->phone }}</td>
        <td>{{ $person->age }}</td>
    </tr>
    @endforeach
</table>
{{ $all->links() }}

<h2>Teachers</h2>
<table border="1">
    <tr><th>ID</th><th>Name</th><th>Birthday</th><th>Sex</th><th>Department</th><th>Role</th><th>Phone</th><th>Age</th></tr>
    @foreach($teachers as $person)
    <tr>
        <td>{{ $person->id }}</td>
        <td>{{ $person->name }}</td>
        <td>{{ $person->birthday }}</td>
        <td>{{ $person->sex }}</td>
        <td>{{ $person->department }}</td>
        <td>{{ $person->role }}</td>
        <td>{{ $person->phone }}</td>
        <td>{{ $person->age }}</td>
    </tr>
    @endforeach
</table>
{{ $teachers->links() }}

<h2>Students older than 30</h2>
<table border="1">
    <tr><th>ID</th><th>Name</th><th>Birthday</th><th>Sex</th><th>Department</th><th>Role</th><th>Phone</th><th>Age</th></tr>
    @foreach($students30 as $person)
    <tr>
        <td>{{ $person->id }}</td>
        <td>{{ $person->name }}</td>
        <td>{{ $person->birthday }}</td>
        <td>{{ $person->sex }}</td>
        <td>{{ $person->department }}</td>
        <td>{{ $person->role }}</td>
        <td>{{ $person->phone }}</td>
        <td>{{ $person->age }}</td>
    </tr>
    @endforeach
</table>
{{ $students30->links() }}

<h2>Number of Teachers older than 50: {{ $teacherCount }}</h2>

</body>
</html>