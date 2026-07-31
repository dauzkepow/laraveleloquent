<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Eloquent Relationships : One To One & One To Many</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="card mt-5">
            <div class="card-body">
                <h3 class="text-center"><a href="https://santrikoding.com">www.santrikoding.com</a></h3>
                <h5 class="text-center my-4">Laravel Eloquent Relationships : One To One & Many To Many</h5>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nama User</th>
                            <th>Nomor Telepon</th>
                            <th>Roles</th>
                            <th>Users</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            {{-- $user = data object user --}}
                            {{-- phone = nama relasi / method yang ada di dalam Model User --}}
                            {{-- phone = nama field yang ada di dalam table phone --}}
                            <td>{{ $user->phone->phone }}</td>
                            {{-- tampilkan relasi many to many data roles --}}
                            {{-- roles() = relasi / method di Model User --}}
                            {{-- name = field di dalam table roles --}}
                            <td>
                                @foreach ($user->roles()->get() as $role)
                                    <button class="btn btn-sm btn-primary me-2">{{ $role->name }}</button>
                                @endforeach
                            </td>
                            {{-- tampilkan relasi many to many data users --}}
                            <td>
                                @foreach ($role->users()->get() as $user)
                                    <button class="btn btn-sm btn-warning me-2">{{ $user->name }}</button>
                                @endforeach
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
