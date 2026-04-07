$("#sear").on("submit", function (e) {
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('admin.search') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            "X-CSRF-TOKEN": $("input[name=_token]").val(),
        },
        success: function (data) {
            console.log("Employees:", data.employees);
            document.getElementById("t").innerHTML = "";
            let html = "";
            data.employees.forEach((element) => {
                html += `<tr>
                        <td>${element.name}</td>
                        <td>${element.email}</td>
                    </tr>`;
            });
            document.getElementById("t").innerHTML = html;
        },
        error: function (xhr) {
            console.log(xhr.responseText);
        },
    });
});

// public function search(Request $request)
// {
//     $search = $request->search;

//     $employees = User::where('is_admin', false)
//         ->where('name', 'LIKE', "%$search%")
//         ->with('qualifications')
//         ->get();

//     return response()->json([
//         'status' => 'success',
//         'employees' => $employees,
//     ]);
// }
