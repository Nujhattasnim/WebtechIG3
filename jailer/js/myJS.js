function setError(id, message) {
    document.getElementById(id).textContent = message;
    return message == "";
}

function getValue(id) {
    return document.getElementById(id).value.trim();
}

function isUpdateMode() {
    return document.getElementById("original_badge").value != "";
}

function validateName() {
    var name = getValue("fullname");
    if (name == "") return setError("nameError", "Full Name cannot be empty.");
    if (!/^[A-Za-z ]+$/.test(name) || name.length > 100)
        return setError("nameError", "Full Name should contain only letters and spaces (max 100).");
    return setError("nameError", "");
}

function validateEmail() {
    var email = getValue("email");
    if (email == "") return setError("emailError", "Email cannot be empty.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return setError("emailError", "Enter a valid email address.");
    return setError("emailError", "");
}

function validatePhone() {
    var phone = getValue("phone");
    if (phone == "") return setError("phoneError", "Phone Number cannot be empty.");
    if (!/^01[0-9]{9}$/.test(phone)) return setError("phoneError", "Phone must be 11 digits starting with 01.");
    return setError("phoneError", "");
}

function validateDOB() {
    var dob = getValue("dob");
    if (dob == "") return setError("dobError", "Date of Birth is required.");

    var parts = dob.split("-");
    var date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));

    if (!/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/.test(dob) ||
        date.getMonth() != Number(parts[1]) - 1 || date.getDate() != Number(parts[2]))
        return setError("dobError", "Please enter a valid date of birth. YYYY-MM-DD");
    if (date > new Date()) return setError("dobError", "Date of birth cannot be in the future.");
    return setError("dobError", "");
}

function validateGender() {
    var checked = document.querySelector("input[name='gender']:checked");
    return setError("genderError", checked ? "" : "Please select a gender.");
}

function validateAddress() {
    var address = getValue("address");
    if (address.length < 10 || address.length > 255)
        return setError("addressError", "Address must be 10 to 255 characters.");
    return setError("addressError", "");
}

function validateBadge() {
    if (!/^JLR-[0-9]{4}-[0-9]{3}$/.test(getValue("badge")))
        return setError("badgeError", "Badge format must be JLR-2024-001.");
    return setError("badgeError", "");
}

function validateShift() {
    return setError("shiftError", getValue("shift") == "" ? "Please select a shift schedule." : "");
}

function validateBlock() {
    return setError("blockError", getValue("block") == "" ? "Please select an assigned block." : "");
}

function validatePasscode() {
    var passcode = document.getElementById("passcode").value;
    if (passcode == "" && isUpdateMode()) return setError("passcodeError", "");
    if (passcode.length < 6 || !/[0-9]/.test(passcode))
        return setError("passcodeError", "Passcode must be 6+ characters with at least one number.");
    return setError("passcodeError", "");
}

function validateExperience() {
    var experience = getValue("experience");
    if (!/^[0-9]+$/.test(experience) || Number(experience) > 50)
        return setError("experienceError", "Years of Service must be a whole number between 0 and 50.");
    return setError("experienceError", "");
}

function validateUsername() {
    if (!/^[A-Za-z0-9]{4,50}$/.test(getValue("username")))
        return setError("usernameError", "Username must be 4 to 50 letters/numbers (no symbols).");
    return setError("usernameError", "");
}

function validatePassword() {
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirm").value;

    if (password == "" && confirmPassword == "" && isUpdateMode()) {
        setError("confirmError", "");
        return setError("passwordError", "");
    }

    var passwordValid = setError("passwordError",
        (password.length < 6 || !/[0-9]/.test(password) || !/[A-Za-z]/.test(password))
            ? "Password needs 6+ characters with a letter and a number." : "");
    var confirmValid = setError("confirmError",
        (confirmPassword == "" || confirmPassword != password) ? "Passwords do not match." : "");

    return passwordValid && confirmValid;
}

function validatePhoto() {
    var photo = document.getElementById("photo");
    if (photo.files.length == 0)
        return setError("fileError", isUpdateMode() ? "" : "Please upload a profile photo.");

    var file = photo.files[0];
    if (file.type != "image/jpeg" && file.type != "image/png")
        return setError("fileError", "Only JPG and PNG files are allowed.");
    if (file.size > 2 * 1024 * 1024) return setError("fileError", "File size must not exceed 2 MB.");
    return setError("fileError", "");
}

function validateTerms() {
    return setError("termsError",
        document.getElementById("terms").checked ? "" : "You must agree to the terms and conditions.");
}

function validateJailerForm(event) {
    // Only check the form when saving; Load, Delete and Clear do not need it
    if (event.submitter && event.submitter.name != "Reg") {
        return true;
    }

    var results = [
        validateName(), validateEmail(), validatePhone(), validateDOB(), validateGender(),
        validateAddress(), validatePhoto(), validateBadge(), validateShift(), validateBlock(),
        validatePasscode(), validateExperience(), validateUsername(), validatePassword(),
        validateTerms()
    ];

    return results.indexOf(false) == -1;
}

function searchJailer() {
    var searchdata = getValue("search_jailer");
    var message = document.getElementById("searchResult");

    message.textContent = "";

    if (!setError("searchJailerError", searchdata == "" ? "Enter a username or badge number" : "")) {
        return;
    }

    var xttp = new XMLHttpRequest();

    xttp.onreadystatechange = function () {
        if (this.readyState != 4) {
            return;
        }

        if (this.status != 200) {
            message.textContent = "Search failed. Please log in again or try later.";
            return;
        }

        var jsonobj = JSON.parse(this.responseText);

        if (jsonobj.status == "not_found") {
            message.textContent = "No jailer found";
            return;
        }

        var fields = ["fullname", "email", "phone", "dob", "address", "badge",
                      "shift", "block", "experience", "username"];

        for (var i = 0; i < fields.length; i++) {
            document.getElementById(fields[i]).value = jsonobj[fields[i]];
        }

        document.getElementById("male").checked = (jsonobj.gender == "male");
        document.getElementById("female").checked = (jsonobj.gender == "female");
        document.getElementById("other").checked = (jsonobj.gender == "other");

        document.getElementById("original_badge").value = jsonobj.badge;
        document.getElementById("selected_badge").value = jsonobj.badge;

        document.getElementById("password").value = "";
        document.getElementById("confirm").value = "";
        document.getElementById("passcode").value = "";
        document.getElementById("photo").value = "";
        document.getElementById("currentPhoto").textContent = "Current photo: " + jsonobj.filename;

        var errors = document.getElementsByClassName("error-text");
        for (var j = 0; j < errors.length; j++) {
            errors[j].textContent = "";
        }

        message.textContent = "Jailer details loaded successfully.";
    };

    xttp.open("GET", "../control/jailer_search_control.php?searchkey=" + encodeURIComponent(searchdata), true);
    xttp.send();
}
