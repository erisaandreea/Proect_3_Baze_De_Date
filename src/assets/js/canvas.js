document.addEventListener("DOMContentLoaded", function() {
    var canvas1 = document.getElementById("canvas1");
var ctx1 = canvas1.getContext("2d");
var painting = false;

// Schimbă culoarea cercului în albastru
canvas1.addEventListener("mousedown", function(e) {
    painting = true;
    ctx1.clearRect(0, 0, canvas1.width, canvas1.height); // Curăță canvasul la fiecare click
    ctx1.beginPath();
    ctx1.arc(e.offsetX, e.offsetY, 50, 0, 2 * Math.PI);
    ctx1.fillStyle = "#3498db"; // Albastru deschis
    ctx1.fill();
});

canvas1.addEventListener("mousemove", function(e) {
    if (painting) {
        ctx1.clearRect(0, 0, canvas1.width, canvas1.height); // Curăță canvasul la fiecare mișcare
        ctx1.beginPath();
        ctx1.arc(e.offsetX, e.offsetY, 50, 0, 2 * Math.PI);
        ctx1.fillStyle = "#3498db"; // Albastru deschis
        ctx1.fill();
    }
});

canvas1.addEventListener("mouseup", function() {
    painting = false;
});
    
    // Canvas 2: Desenarea unui dreptunghi care acoperă întregul canvas
    var canvas2 = document.getElementById("canvas2");
    var ctx2 = canvas2.getContext("2d");
    var drawnRectangle = false;
    var canvasFilled = false; // Variabilă pentru a verifica dacă întregul canvas este colorat
    
    canvas2.addEventListener("mousedown", function(e) {
        // Desenăm un dreptunghi care acoperă întregul canvas
        ctx2.fillStyle = "#A7C7E7"; // Portocaliu deschis
        ctx2.fillRect(0, 0, canvas2.width, canvas2.height); // Acoperim întregul canvas cu dreptunghiul
        drawnRectangle = true;
    
        // După ce dreptunghiul acoperă întregul canvas, afișăm mesajul
        if (drawnRectangle) {
            canvasFilled = true; // Am colorat întregul canvas
        }
    
        // Afișăm mesajul doar dacă întregul canvas este colorat
        if (canvasFilled) {
            ctx2.fillStyle = "black"; // Culoare pentru text (albastru)
            ctx2.font = "24px Arial";
            ctx2.fillText("Susține artiștii locali!!", 50, canvas2.height - 50); // Poziționăm textul
        }
    });
});