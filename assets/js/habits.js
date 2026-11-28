// ==== ADD & DELETE HABITS ====

function addHabit() {
    if (!validateHabitInput()) return;

    let habitName = document.getElementById("habitName").value;
    let list = document.getElementById("habitList");

    // Create list item
    let li = document.createElement("li");
    li.textContent = habitName;

    // Create delete button
    let delBtn = document.createElement("button");
    delBtn.textContent = "❌";
    delBtn.style.marginLeft = "10px";

    delBtn.onclick = function () {
        li.remove();
    };

    li.appendChild(delBtn);
    list.appendChild(li);

    // Clear input
    document.getElementById("habitName").value = "";
}
