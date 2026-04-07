function previewProfile(event) {
    const reader = new FileReader();
    reader.onload = function () {
        const output = document.getElementById("previewImage");
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}

function filesize(event) {
    const file = event.target.files[0];

    if (!file) return;

    const allowedTypes = ["image/jpeg", "image/png", "image/jpg", "image/webp"];
    const maxSize = 2 * 1024 * 1024;

    if (!allowedTypes.includes(file.type)) {
        alert("Only JPG, PNG, JPEG, and WEBP images are allowed");
        event.target.value = "";

        return;
    }

    if (file.size > maxSize) {
        alert("Image must be less than 2 MB");
        event.target.value = "";
        return;
    }

    console.log(file.name, file.type, file.size);
}

$("#pro").on("submit", function (e) {
    e.preventDefault();

    $.ajax({
        url: "{{ route('profile.up') }}",
        type: "GET",

        success: function (data) {
            $("#message").html(
                "<p style='color:green'>" + data.message + "</p>"
            );
        },

        error: function () {
            $("#message").html(
                "<p style='color:red'>Error while fetching data</p>"
            );
        },
    });
});

document.getElementById("myform").addEventListener("submit", function (e) {
    let d = document.getElementById("dob");

    if (!d.value) {
        e.preventDefault();
        alert("Please select Date of Birth");
        return;
    }

    let year = parseInt(d.value.substring(0, 4));

    if (year < 1980) {
        e.preventDefault();
        alert("Date of Birth must be 1980 or later");
        return;
    }
});

console.log(new Date().getFullYear());
console.log(new Date().getMonth());
console.log(new Date().getDate());

//  <button type="button" id="modeToggle" class="mode-btn">
//          Dark Mode
//     </button>

// $(document).ready(function () {
//     if (localStorage.getItem("theme") === "dark") {
//         $("body").addClass("dark-mode");
//         $("#modeToggle").text("Light Mode");
//     }

//     $("#modeToggle").on("click", function () {
//         $("body").toggleClass("dark-mode");

//         if ($("body").hasClass("dark-mode")) {
//             localStorage.setItem("theme", "dark");
//             $("#modeToggle").text("Light Mode");
//         } else {
//             localStorage.setItem("theme", "light");
//             $("#modeToggle").text("Dark Mode");
//         }
//     });
// });
