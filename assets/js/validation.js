// ==== SIMPLE FORM VALIDATION ====

// Validate Login Form
function validateLogin() {
    let user = document.getElementById("username").value.trim();
    let pass = document.getElementById("password").value.trim();
    let msg  = document.getElementById("loginError");

    if (user === "" || pass === "") {
        msg.textContent = "Username and password cannot be empty.";
        msg.style.color = "red";
        return false;
    }

    msg.textContent = "";
    return true;
}

// Validate Register Form
function validateRegister() {
    let user = document.getElementById("reg_username").value.trim();
    let pass = document.getElementById("reg_password").value.trim();
    let msg  = document.getElementById("regError");

    if (user === "" || pass === "") {
        msg.textContent = "All fields are required.";
        msg.style.color = "red";
        return false;
    }

    msg.textContent = "";
    return true;
}

// Validate Add Habit Form
function validateHabitInput() {
    let name = document.getElementById("habitName").value.trim();
    let goal = document.getElementById("habitGoal").value.trim();
    let category = document.getElementById("habitCategory").value;
    let frequency = document.getElementById("habitFrequency").value;

    if (name === "" || goal === "" || category === "" || frequency === "") {
        alert("Please fill all required fields.");
        return false;
    }

    return true;
}

