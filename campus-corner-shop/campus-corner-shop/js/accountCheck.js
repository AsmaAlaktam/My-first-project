function checkRegisterForm() {
    let errors = [];

    let nameBox = document.getElementById("full_name").value.trim();
    let emailBox = document.getElementById("email_address").value.trim();
    let passBox = document.getElementById("pass_word").value.trim();

    // name check
    if (nameBox.length < 3) {
        errors.push("Student name must be at least 3 characters.");
    }

    // email check
    if (emailBox === "") {
        errors.push("Email is required.");
    } else if (!emailBox.includes("@") || !emailBox.includes(".")) {
        errors.push("Email format is not correct.");
    }

    // password check
    if (passBox.length < 5) {
        errors.push("Password must be at least 5 characters.");
    }

    // show all errors together
    if (errors.length > 0) {
        alert("Please fix these errors:\n\n- " + errors.join("\n- "));
        return false;
    }

    return true;
}

function checkLoginForm() {
    let errors = [];

    let emailBox = document.getElementById("email_address").value.trim();
    let passBox = document.getElementById("pass_word").value.trim();

    if (emailBox === "") {
        errors.push("Email is required.");
    }

    if (passBox === "") {
        errors.push("Password is required.");
    }

    if (errors.length > 0) {
        alert("Please fix these errors:\n\n- " + errors.join("\n- "));
        return false;
    }

    return true;
}