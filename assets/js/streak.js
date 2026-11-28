// ==== STREAK CALCULATION ====

// Save completion date to localStorage
function completeHabit(habitName) {
    const today = new Date().toDateString();
    localStorage.setItem(habitName + "_lastDone", today);

    updateStreak(habitName);
}

// Update streak counter
function updateStreak(habitName) {
    const lastDone = localStorage.getItem(habitName + "_lastDone");
    const streakKey = habitName + "_streak";

    let streak = localStorage.getItem(streakKey);
    if (!streak) streak = 0;

    const today = new Date();
    const last = new Date(lastDone);

    const diff = (today - last) / (1000 * 60 * 60 * 24);

    if (diff === 1) {
        streak++;
    } else if (diff > 1) {
        streak = 1; // reset
    }

    localStorage.setItem(streakKey, streak);

    // show streak somewhere
    const display = document.getElementById("streakDisplay");
    if (display) display.textContent = "🔥 Streak: " + streak + " days";
}
