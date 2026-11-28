// ==== MOTIVATIONAL QUOTES ====

const quotes = [
    "Small steps every day lead to big results.",
    "Stay consistent, not perfect.",
    "Discipline is choosing what you want most over what you want now.",
    "Your future is created by what you do today, not tomorrow.",
    "Progress is progress, no matter how small.",
    "Consistency is the DNA of mastery.",
    "Motivation gets you started; habit keeps you going."
];

function displayQuote() {
    const box = document.getElementById("quoteBox");
    if (!box) return;

    const randomIndex = Math.floor(Math.random() * quotes.length);
    box.textContent = '"' + quotes[randomIndex] + '"';
}
