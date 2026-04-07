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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
            max-width: 950px;
            margin: 40px auto;
            background: #fff;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        h3 {
            margin-top: 30px;
            margin-bottom: 12px;
            color: #333;
            border-bottom: 1px solid #eee;
            padding-bottom: 6px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        input,
        select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #6c63ff;
        }

        button {
            padding: 10px 18px;
            background: #6c63ff;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
        }



        .add-btn {
            margin-bottom: 10px;
        }

        .remove-row {
            background: #ff4d4d;
            margin-left: 10px;
        }

        .remove-row:hover {
            background: #d93636;
        }


        .profile-box {
            text-align: center;
            margin-bottom: 20px;
        }

        #profile-img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            border: 2px solid #ddd;
            object-fit: cover;
        }

        #message {
            text-align: center;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .inline-row {
            display: flex;
            gap: 10px;
            align-items: center;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <h1>Employee Profile</h1>

        <div class="user-area">
            Hi, <strong id="header-username"> {{ $user->name }}</strong>

            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="logout-link">Log Out</button>
            </form>
        </div>
    </div>


    <div class="container">


        <div class="profile-box">
            <label>Profile Picture</label>
            @if($user->profile_picture)

            <img id="profile-img" src="{{ asset('storage/'.$user->profile_picture) }}">

            @else
            <img id="profile-img" src="{{ asset('image/user-icon.svg') }}">
            @endif
        </div>

        <p><strong>Email:</strong> {{ $user->email }}</p>

        <div id="message"></div>


        <form id="profile-form" enctype="multipart/form-data">
            @csrf

            <label>Upload New Picture</label>
            <input type="file" name="profile_picture">

            <label>Full Name</label>
            <input type="text" name="name" value="{{ $user->name }}">

            <label>Date of Birth</label>
            <input type="date" name="dob" value="{{ $user->dob }}">


            <h3>Qualifications</h3>
            <div id="qualifications-wrapper">
                @foreach($user->qualifications as $q)
                <div class="inline-row">
                    <input type="text" name="qualifications[]" value="{{ $q->title }}">
                    <button type="button" class="remove-row">Remove</button>
                </div>
                @endforeach
            </div>
            <button type="button" id="add-qualification" class="add-btn">+ Add Qualification</button>


            <h3>Experiences</h3>
            <div id="experiences-wrapper">
                @foreach($user->experiences as $e)
                <div class="inline-row">
                    <input type="text" name="experiences[]" value="{{ $e->title }}">
                    <button type="button" class="remove-row">Remove</button>
                </div>
                @endforeach
            </div>
            <button type="button" id="add-experience" class="add-btn">+ Add Experience</button>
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

            <h3>Permanent Address</h3>
            <input type="text" name="permanent_line1" value="{{ optional($user->permanentAddress)->line1 }}" placeholder="Line 1">
            <input type="text" name="permanent_line2" value="{{ optional($user->permanentAddress)->line2 }}" placeholder="Line 2">
            <input type="text" name="permanent_city" value="{{ optional($user->permanentAddress)->city }}" placeholder="City">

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
            <input type="text" name="current_line1" value="{{ optional($user->currentAddress)->line1 }}" placeholder="Line 1">
            <input type="text" name="current_line2" value="{{ optional($user->currentAddress)->line2 }}" placeholder="Line 2">
            <input type="text" name="current_city" value="{{ optional($user->currentAddress)->city }}" placeholder="City">
            <select name="current_state">
                <option value="">Select State</option>
                @foreach($states as $state)
                <option value="{{ $state }}" {{ optional($user->currentAddress)->state == $state ? 'selected' : '' }}>

                    {{ $state }}
                </option>
                @endforeach
            </select>

            <br><br>
            <br>
            <button type="submit">Save Changes</button>
        </form>
    </div>


    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>

    <script>
        $("#profile-form").on("submit", function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('profile.update') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    "X-CSRF-TOKEN": $("input[name=_token]").val()
                },
                success: function(data) {
                    $("#message").html("<p style='color:green'>" + data.message + "</p>");
                    if (data.image) {
                        $("#profile-img").attr("src", data.image + "?t=" + new Date().getTime());
                    }
                    if (data.name) {
                        $("#header-username").text(data.name);
                    }
                },
                error: function() {
                    $("#message").html("<p style='color:red'>Error while saving</p>");
                }
            });
        });

        $("#add-qualification").click(() => {
            $("#qualifications-wrapper").append(`
                <div class="inline-row">
                    <input type="text" name="qualifications[]">
                    <button type="button" class="remove-row">Remove</button>
                </div>
            `);
        });

        $("#add-experience").click(() => {
            $("#experiences-wrapper").append(`
                <div class="inline-row">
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

</html>