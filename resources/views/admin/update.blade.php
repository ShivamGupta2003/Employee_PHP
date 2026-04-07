<!-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details</title>
</head>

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
    }

    .header h1 {
        font-size: 32px;
    }

    .user-area {
        font-size: 18px;
    }

    .logout-link {
        margin-left: 20px;
        color: #0066ff;
        text-decoration: none;
        font-weight: 600;
    }
</style>


<body>



    <div class="header">
        <h1>Employee Profile </h1>

        <div class="user-area">
            Hi,
            <span id="header-username">

                Admin

            </span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="logout-link" style="background:none;border:none;cursor:pointer;">
                    Log Out
                </button>
            </form>
        </div>
    </div>

    <div>
        <label>Profile Picture</label>
        @if($user->profile_picture)
        <div>
            <img id="profile-img" src="{{ asset('storage/'.$user->profile_picture) }}" width="100">

        </div>
        @else
        <h3>No Profile Picture</h3>
        @endif
    </div>

    <p><strong>Email:</strong> {{ $user->email }}</p>

    <div id="message"></div>

    <form id="profile-form" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Upload New Picture</label>
            <input type="file" name="profile_picture">
        </div>

        <div>
            <label>Full Name</label>
            <input type="text" name="name" value="{{ $user->name }}">
        </div>

        <div>
            <label>Date of Birth</label>
            <input type="date" name="dob" value="{{ $user->dob }}">
        </div>

        <h3>Qualifications</h3>
        <div id="qualifications-wrapper">
            @foreach($user->qualifications as $q)
            <div>
                <input type="text" name="qualifications[]" value="{{ $q->title }}">
                <button type="button" class="remove-row">Remove</button>
            </div>
            @endforeach
        </div>
        <button type="button" id="add-qualification">Add Qualification</button>

        <h3>Experiences</h3>
        <div id="experiences-wrapper">
            @foreach($user->experiences as $e)
            <div>
                <input type="text" name="experiences[]" value="{{ $e->title }}">
                <button type="button" class="remove-row">Remove</button>
            </div>
            @endforeach
        </div>
        <button type="button" id="add-experience">Add Experience</button>

        <h3>Permanent Address</h3>
        <input type="text" name="permanent_line1" value="{{ optional($user->permanentAddress)->line1 }}">
        <input type="text" name="permanent_line2" value="{{ optional($user->permanentAddress)->line2 }}">
        <input type="text" name="permanent_city" value="{{ optional($user->permanentAddress)->city }}">


        @php
        $states = [
        "Andhra Pradesh","Arunachal Pradesh","Assam","Bihar","Chhattisgarh","Goa",
        "Gujarat","Haryana","Himachal Pradesh","Jharkhand","Karnataka","Kerala",
        "Madhya Pradesh","Maharashtra","Manipur","Meghalaya","Mizoram","Nagaland",
        "Odisha","Punjab","Rajasthan","Sikkim","Tamil Nadu","Telangana","Tripura",
        "Uttar Pradesh","Uttarakhand","West Bengal","Andaman and Nicobar Islands",
        "Chandigarh","Dadra and Nagar Haveli and Daman and Diu","Delhi",
        "Jammu and Kashmir","Ladakh","Lakshadweep","Puducherry"
        ];
        @endphp

        <select name="permanent_state">
            <option value="">Select State</option>
            @foreach($states as $state)
            <option value="{{ $state }}" {{ optional($user->permanentAddress)->state == $state ? 'selected' : '' }}>

                {{ $state }}
            </option>
            @endforeach
        </select>
        {{$user->permanent_state }}

        <h3>Current Address</h3>
        <input type="text" name="current_line1" value="{{ optional($user->currentAddress)->line1 }}">
        <input type="text" name="current_line2" value="{{ optional($user->currentAddress)->line2 }}">
        <input type="text" name="current_city" value="{{ optional($user->currentAddress)->city }}">


        <select name="current_state">
            <option value="">Select State</option>
            @foreach($states as $state)
            <option value="{{ $state }}" {{ optional($user->currentAddress)->state == $state ? 'selected' : '' }}>

                {{ $state }}
            </option>
            @endforeach
        </select>

        <br><br>
        <button type="submit">Save Changes</button>
    </form>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $("#profile-form").on("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ auth()->user()->is_admin ? route('admin.profile.update' ,$user->id) : route('profile.update') }}",

                // url: "{{  route('profile.update') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    "X-CSRF-TOKEN": $("input[name=_token]").val()
                },
                success: function(data) {
                    $("#message").html("<p style='color:green;'>" + data.message + "</p>");

                    if (data.image) {
                        $("#profile-img").attr("src", data.image + "?t=" + new Date().getTime());
                    }
                    if (data.name) {
                        $("#header-username").text(data.name);
                    }
                },
                error: function() {
                    $("#message").html("<p style='color:red;'>Error while saving</p>");
                }
            });
        });






        $("#add-qualification").click(function() {
            $("#qualifications-wrapper").append(`
        <div>
            <input type="text" name="qualifications[]">
            <button type="button" class="remove-row">Remove</button>
        </div>
    `);
        });



        $("#add-experience").click(function() {
            $("#experiences-wrapper").append(`
        <div>
            <input type="text" name="experiences[]">
            <button type="button" class="remove-row">Remove</button>
        </div>
    `);
        });



        $(document).on("click", ".remove-row", function() {
            $(this).parent().remove();
        });
    </script>

</body>

</html> -->