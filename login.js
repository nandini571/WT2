 let email = document.getElementById("email").value;
let password = document.getElementById("password").value;

    if ( email !== "" && password !== "") {
        window.location.href = "lms.html";
    } else {
        alert("Please fill all the details");
    }