<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Employee List</title>


    <link href="{{ asset('css/employee.css') }}" rel="stylesheet">

</head>


<body>

    <div class="header">
        <h1>Employee List</h1>

        <!-- <form id="sear">
            @csrf
            <input name="search" />
            <button type="submit">Search</button>
        </form> -->

        <div class="user-area">
            Hi, Admin
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="logout-link" style="background:none;border:none;cursor:pointer;">
                    Log Out
                </button>
            </form>
        </div>
    </div>




    <div class="container">


        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Qualification</th>
                        <th>Action</th>

                    </tr>
                </thead>

                <tbody>
                    @foreach($employees as $emp)
                    <tr>
                        <td>{{ $emp->name }}</td>
                        <td>{{ $emp->email }}</td>
                        <td>

                            @if($emp->qualifications->count() >2)

                            @foreach($emp->qualifications->take(2) as $q)

                            {{ $q->title }}
                            @endforeach
                            +{{$emp->qualifications->count()-2}}
                            @else
                            Not Mention
                            @endif


                        </td>
                        <td>
                            <a href="{{ route('admin.profile.show', $emp->id) }}" class="view-btn">
                                View
                            </a>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>





</body>


</html>