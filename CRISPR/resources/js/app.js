import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine
Alpine.start()

const canvas = document.getElementById("fishCanvas");
const ctx = canvas.getContext("2d");

// Set canvas size
function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener("resize", resizeCanvas);

// Mouse tracking
let mouse = {
    x: undefined,
    y: undefined,
};

window.addEventListener("mousemove", function (event) {
    mouse.x = event.x;
    mouse.y = event.y;
});

// Fish class
function Fish(x, y, dx, dy, size) {
    this.x = x;
    this.y = y;
    this.dx = dx;
    this.dy = dy;
    this.size = size;
    this.originalSize = size;
    this.maxSize = size * 1.4; // Reduced max size
    this.minDistance = 100;
    this.angle = 0;
    this.targetAngle = 0;
    this.baseSpeed = Math.random() * 0.5 + 0.3; // Base swimming speed

    // Fish colors - ocean themed
    this.colors = [
        "#2563eb", // darker blue (from #60a5fa)
        "#059669", // darker green (from #34d399)
        "#0284c7", // darker sky blue (from #38bdf8)
        "#7c3aed", // darker purple (from #a78bfa)
        "#db2777", // darker pink (from #f472b6)
        "#d97706", // darker amber (from #fbbf24)
    ];
    this.color = this.colors[Math.floor(Math.random() * this.colors.length)];

    this.draw = function () {
        ctx.save();
        ctx.translate(this.x, this.y);
        ctx.rotate(this.angle);

        // Fish body (ellipse)
        ctx.beginPath();
        ctx.ellipse(0, 0, this.size, this.size * 0.6, 0, 0, Math.PI * 2);

        // Create gradient
        const gradient = ctx.createRadialGradient(0, 0, 0, 0, 0, this.size);
        gradient.addColorStop(0, this.color);
        gradient.addColorStop(1, this.color + "40");

        ctx.fillStyle = gradient;
        ctx.fill();

        // Fish tail
        ctx.beginPath();
        ctx.moveTo(-this.size, 0);
        ctx.lineTo(-this.size * 1.5, -this.size * 0.4);
        ctx.lineTo(-this.size * 1.3, 0);
        ctx.lineTo(-this.size * 1.5, this.size * 0.4);
        ctx.closePath();
        ctx.fillStyle = this.color;
        ctx.fill();

        // Fish eye
        ctx.beginPath();
        ctx.arc(
            this.size * 0.3,
            -this.size * 0.2,
            this.size * 0.15,
            0,
            Math.PI * 2
        );
        ctx.fillStyle = "white";
        ctx.fill();

        // Eye pupil
        ctx.beginPath();
        ctx.arc(
            this.size * 0.3,
            -this.size * 0.2,
            this.size * 0.08,
            0,
            Math.PI * 2
        );
        ctx.fillStyle = "black";
        ctx.fill();

        ctx.restore();
    };

    this.update = function () {
        // Add continuous base movement to prevent stopping
        if (Math.abs(this.dx) < 0.1 && Math.abs(this.dy) < 0.1) {
            this.dx += (Math.random() - 0.5) * 0.5;
            this.dy += (Math.random() - 0.5) * 0.5;
        }

        // Add slight random movement for natural swimming
        this.dx += (Math.random() - 0.5) * 0.05;
        this.dy += (Math.random() - 0.5) * 0.05;

        // Bounce off edges with some padding
        const padding = 50;
        if (
            this.x + this.size > canvas.width - padding ||
            this.x - this.size < padding
        ) {
            this.dx = -this.dx * 0.8;
        }
        if (
            this.y + this.size > canvas.height - padding ||
            this.y - this.size < padding
        ) {
            this.dy = -this.dy * 0.8;
        }

        // Move towards mouse when close
        if (mouse.x && mouse.y) {
            const distanceToMouse = Math.sqrt(
                Math.pow(mouse.x - this.x, 2) + Math.pow(mouse.y - this.y, 2)
            );

            if (distanceToMouse < this.minDistance) {
                // Gentle attraction to mouse
                const attraction = 0.008; // Reduced attraction force
                this.dx += (mouse.x - this.x) * attraction;
                this.dy += (mouse.y - this.y) * attraction;

                // Gradual size increase
                if (this.size < this.maxSize) {
                    this.size += 0.15; // Slower growth
                }
            } else {
                // Gradual return to original size
                if (this.size > this.originalSize) {
                    this.size -= 0.1; // Slower shrink
                }
            }
        }

        // Apply gentle damping to prevent excessive speed
        this.dx *= 0.995;
        this.dy *= 0.995;

        // Maintain minimum speed
        const currentSpeed = Math.sqrt(this.dx * this.dx + this.dy * this.dy);
        if (currentSpeed < this.baseSpeed) {
            const speedMultiplier = this.baseSpeed / currentSpeed;
            this.dx *= speedMultiplier;
            this.dy *= speedMultiplier;
        }

        // Limit maximum speed
        const maxSpeed = 2;
        if (currentSpeed > maxSpeed) {
            this.dx = (this.dx / currentSpeed) * maxSpeed;
            this.dy = (this.dy / currentSpeed) * maxSpeed;
        }

        // Update position
        this.x += this.dx;
        this.y += this.dy;

        // Smooth angle transition
        this.targetAngle = Math.atan2(this.dy, this.dx);
        const angleDiff = this.targetAngle - this.angle;

        // Handle angle wrapping
        let adjustedAngleDiff = angleDiff;
        if (angleDiff > Math.PI) adjustedAngleDiff -= 2 * Math.PI;
        if (angleDiff < -Math.PI) adjustedAngleDiff += 2 * Math.PI;

        // Smooth angle interpolation
        this.angle += adjustedAngleDiff * 0.1; // Much slower rotation

        this.draw();
    };
}

// Create fish array
let fishArray = [];
const numberOfFish = 25;

function initFish() {
    fishArray = [];
    for (let i = 0; i < numberOfFish; i++) {
        const size = Math.random() * 6 + 5; // Slightly smaller fish
        const x = Math.random() * (canvas.width - size * 2) + size;
        const y = Math.random() * (canvas.height - size * 2) + size;
        const dx = (Math.random() - 0.5) * 1.5; // Slower initial speed
        const dy = (Math.random() - 0.5) * 1.5;

        fishArray.push(new Fish(x, y, dx, dy, size));
    }
}

// Animation loop
function animate() {
    requestAnimationFrame(animate);
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    fishArray.forEach((fish) => {
        fish.update();
    });
}

// Initialize and start animation
initFish();
animate();

// Interactive functionality for cards
document.addEventListener("DOMContentLoaded", function () {
    const cards = document.querySelectorAll(".glass-card");
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 200}ms`;

        card.addEventListener("click", function () {
            console.log("Card clicked:", this.querySelector("h3").textContent);
        });
    });

    const buttons = document.querySelectorAll("button");
    buttons.forEach((button) => {
        button.addEventListener("click", function () {
            console.log("Button clicked:", this.textContent.trim());

            this.style.transform = "scale(0.95)";
            setTimeout(() => {
                this.style.transform = "";
            }, 150);
        });
    });
});