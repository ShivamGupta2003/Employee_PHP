<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration</title>
    <link href="{{ asset('css/register.css') }}" rel="stylesheet">
    <style>
        .ans {
            display: none;
        }

        .ansi {
            display: none;
        }
    </style>


</head>

<body>
    <div>





        <h1>Employee Registration Form</h1>
        <div class="container">

            <!-- @if ($errors->any())
    <div>
        <strong>Errors:</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif -->

            <form action="{{ route('register') }}" method="post" enctype="multipart/form-data" id="myform">

                @csrf
                <div class="pro">
                    <div class="profile">

                        <div class="form">
                            <label>Full Name</label>
                            <input type="text" name="name" id="name" placeholder="Enter Full Name" value="{{ old('name') }}" required>
                            @error('name')
                            <div style="color:red;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form">
                            <label>Date of Birth</label>
                            <input type="date" id="dob" name="dob" value="{{ old('dob') }}" required>
                            @error('dob')
                            <div style="color:red;">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="profile-pic-section">

                        <label>Profile Picture</label>

                        <div class="profile-pic">
                            <img id="previewImage"
                                src="{{ asset('image/user-icon.svg') }}"
                                alt="Profile">
                        </div>

                        <input type="file" name="profile_picture" accept="image/*" onchange="filesize(event)">

                        @error('profile_picture')
                        <div style="color:red;">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                <div class="form">
                    <label>Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form">
                    <label>Password</label>
                    <input type="password" name="password" required>
                    @error('password')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form">
                    <label>Re - Password</label>
                    <input type="password" name="password_confirmation" required>
                    @error('password_confirmation')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>



                <h3>Add your Qualifications</h3>
                <div id="qualifications-wrapper">
                    <div class="form">
                        <input type="text" name="qualifications[]" placeholder="Qualifications 1" class="qual">
                    </div>
                </div>
                <button type="button" id="add-qualification" class="addbtn">+ Add Qualification</button>

                @error('qualifications.*')
                <div style="color:red;">{{ $message }}</div>
                @enderror

                <!-- Experiences -->
                <h3>Add your Experiences</h3>
                <div id="experiences-wrapper">
                    <div class="form">
                        <input type="text" name="experiences[]" id="h" placeholder="Experiences 1" class="exp">
                    </div>
                </div>
                <button type="button" id="add-experience" class="addbtn">+ Add Experience</button>

                @error('experiences.*')
                <div style="color:red;">{{ $message }}</div>
                @enderror


                <h3>Permanent Address</h3>
                <div class="form">
                    <label>Line 1</label>
                    <input type="text" name="permanent_line1" placeholder="Line 1" value="{{ old('permanent_line1') }}">
                    @error('permanent_line1')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form">
                    <label>Line 2</label>
                    <input type="text" name="permanent_line2" placeholder="Line 2" value="{{ old('permanent_line2') }}">
                    @error('permanent_line2')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form">
                    <label>City</label>
                    <input type="text" name="permanent_city" placeholder="City" value="{{ old('permanent_city') }}">
                    @error('permanent_city')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form">
                    <label>State</label>
                    <select name="permanent_state" required>
                        <option value="">Select State</option>
                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                        <option value="Assam">Assam</option>
                        <option value="Bihar">Bihar</option>
                        <option value="Chhattisgarh">Chhattisgarh</option>
                        <option value="Goa">Goa</option>
                        <option value="Gujarat">Gujarat</option>
                        <option value="Haryana">Haryana</option>
                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                        <option value="Jharkhand">Jharkhand</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Manipur">Manipur</option>
                        <option value="Meghalaya">Meghalaya</option>
                        <option value="Mizoram">Mizoram</option>
                        <option value="Nagaland">Nagaland</option>
                        <option value="Odisha">Odisha</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Rajasthan">Rajasthan</option>
                        <option value="Sikkim">Sikkim</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Telangana">Telangana</option>
                        <option value="Tripura">Tripura</option>
                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                        <option value="Uttarakhand">Uttarakhand</option>
                        <option value="West Bengal">West Bengal</option>
                        <option value="Andaman and Nicobar Islands">Andaman & Nicobar Islands</option>
                        <option value="Chandigarh">Chandigarh</option>
                        <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra & Nagar Haveli and Daman & Diu</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Jammu and Kashmir">Jammu & Kashmir</option>
                        <option value="Ladakh">Ladakh</option>
                        <option value="Lakshadweep">Lakshadweep</option>
                        <option value="Puducherry">Puducherry</option>
                    </select>

                    @error('permanent_state')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>

                <h3>Current Address</h3>
                <div class="form">
                    <label>Line 1</label>
                    <input type="text" name="current_line1" placeholder="Line 1" value="{{ old('current_line1') }}">
                    @error('current_line1')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form">
                    <label>Line 2</label>
                    <input type="text" name="current_line2" placeholder="Line 2" value="{{ old('current_line2') }}">
                    @error('current_line2')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>

                <div id="he"></div>

                <div class="form">
                    <label>City</label>
                    <input type="text" name="current_city" placeholder="City" value="{{ old('current_city') }}">
                    @error('current_city')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form">
                    <label>State</label>
                    <select name="current_state" required>
                        <option value="">Select State</option>
                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                        <option value="Assam">Assam</option>
                        <option value="Bihar">Bihar</option>
                        <option value="Chhattisgarh">Chhattisgarh</option>
                        <option value="Goa">Goa</option>
                        <option value="Gujarat">Gujarat</option>
                        <option value="Haryana">Haryana</option>
                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                        <option value="Jharkhand">Jharkhand</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Manipur">Manipur</option>
                        <option value="Meghalaya">Meghalaya</option>
                        <option value="Mizoram">Mizoram</option>
                        <option value="Nagaland">Nagaland</option>
                        <option value="Odisha">Odisha</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Rajasthan">Rajasthan</option>
                        <option value="Sikkim">Sikkim</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Telangana">Telangana</option>
                        <option value="Tripura">Tripura</option>
                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                        <option value="Uttarakhand">Uttarakhand</option>
                        <option value="West Bengal">West Bengal</option>
                        <option value="Andaman and Nicobar Islands">Andaman & Nicobar Islands</option>
                        <option value="Chandigarh">Chandigarh</option>
                        <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra & Nagar Haveli and Daman & Diu</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Jammu and Kashmir">Jammu & Kashmir</option>
                        <option value="Ladakh">Ladakh</option>
                        <option value="Lakshadweep">Lakshadweep</option>
                        <option value="Puducherry">Puducherry</option>
                    </select>

                    @error('current_state')
                    <div style="color:red;">{{ $message }}</div>
                    @enderror
                </div>
                <br>
                <button type="submit" class="subbtn">Sign Up</button>
            </form>
            <div id="message"></div>
            <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
        </div>

        <!-- <button id="pro">Submit</button>

        <div id="main"></div> -->




    </div>

    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <!-- <script src="{{ asset('js/preview.js') }}"></script> -->
    <script>
        $('#add-qualification').on('click', function() {
            $('#qualifications-wrapper').append('<div><input type="text" name="qualifications[]" placeholder="Qualification" class="qual" > <button type="button" class="remove-row">Remove</button></div>');

        });

        $('#add-experience').on('click', function() {
            $('#experiences-wrapper').append('<div><input type="text" name="experiences[]" placeholder="Experience" class="exp" > <button type="button" class="remove-row">Remove</button></div>');
        });


        $(document).on('click', '.remove-row', function() {
            $(this).parent().remove();

        });
    </script>

</body>

</html>







































<!-- 
 $("#pro").on("submit", function(e) {
            e.preventDefault();

            $.ajax({
                url: "",
                type: "GET",

                success: function(data) {
                    $("#main").html(
                        "<p style='color:green'>" + data.message + "</p>"
                    );
                },

                error: function() {
                    $("#message").html(
                        "<p style='color:red'>Error while fetching data</p>"
                    );
                },
            });
        }); -->