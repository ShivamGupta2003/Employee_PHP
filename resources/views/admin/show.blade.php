<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile</title>

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #efe4ea;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 60px;
            background: #fff;
        }

        .header h1 {
            font-size: 32px;
            margin: 0;
        }

        .user-area {
            font-size: 18px;
        }

        .logout-link {
            margin-left: 20px;
            color: #0066ff;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }

        .container {
            padding: 40px 60px;
            background: #fff;
            margin: 30px;
            border-radius: 10px;
        }

        h3 {
            margin-top: 30px;
            color: #333;
        }

        p {
            font-size: 16px;
            color: #444;
            margin: 6px 0;
        }

        ul {
            padding-left: 20px;
        }

        li {
            margin-bottom: 6px;
        }

        img {
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>

<body>


    <div class="header">
        <h1>Employee Profile</h1>

        <div class="user-area">
            Hi,
            <strong>Admin</strong>

            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="logout-link">Log Out</button>
            </form>
        </div>
    </div>


    <div class="container">


        <h3>Profile Picture</h3>
        @if($user->profile_picture)

        <a href="{{ asset('storage/'.$user->profile_picture) }}">
            <img src="{{ asset('storage/'.$user->profile_picture) }}" width="120">
        </a>

        @else
        <p>No profile picture uploaded</p>
        @endif


        <h3>Basic Information</h3>
        <p><strong>Full Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Date of Birth:</strong> {{ $user->dob ?? 'N/A' }}</p>


        <h3>Qualifications</h3>
        <ul>
            @forelse($user->qualifications as $q)
            <li>{{ $q->title }}</li>
            @empty
            <li>No qualifications added</li>
            @endforelse
        </ul>


        <h3>Experiences</h3>
        <ul>
            @forelse($user->experiences as $e)
            <li>{{ $e->title }}</li>
            @empty
            <li>No experiences added</li>
            @endforelse
        </ul>


        <h3>Permanent Address</h3>
        <p>{{ optional($user->permanentAddress)->line1 }}</p>
        <p>{{ optional($user->permanentAddress)->line2 }}</p>
        <p>{{ optional($user->permanentAddress)->city }}</p>
        <p>{{ optional($user->permanentAddress)->state }}</p>


        <h3>Current Address</h3>
        <p>{{ optional($user->currentAddress)->line1 }}</p>
        <p>{{ optional($user->currentAddress)->line2 }}</p>
        <p>{{ optional($user->currentAddress)->city }}</p>
        <p>{{ optional($user->currentAddress)->state }}</p>




    </div>

</body>

</html>