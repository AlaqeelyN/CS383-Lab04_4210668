<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Lab04</title>
</head>
<body class="antialiased">
    <div class="container mt-4">
        <h1>Lab04</h1>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Birthday</th>
                    <th>Sex</th>
                    <th>Department</th>
                    <th>Role</th>
                    <th>Age</th>
                    <th>Phone Number</th>
                </tr>
            </thead>
            <tbody>
                @foreach($persons as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->birthday }}</td>
                    <td>{{ $p->sex }}</td>
                    <td>{{ $p->department }}</td>
                    <td>{{ $p->role }}</td>
                    <td>{{ $p->age }}</td>
                    <td>{{ $p->phone }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
       <div class="mt-3">
         {{$persons->links()}}
       </div>
    </div>
</body>
</html>
