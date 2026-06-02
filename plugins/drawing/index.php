<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drawing Pad</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        canvas {
            border: 1px solid #000;
            margin-top: 20px;
        }
        #saveButton, #clearButton {
            margin-top: 20px;
        }
        #savedImage {
            margin-top: 20px;
            display: none; /* Hidden initially */
        }
    </style>
</head>
<body>

<h1>Draw something!</h1>

<canvas id="drawingCanvas" width="500" height="400"></canvas>
<br>
<button id="saveButton">Save Drawing</button>
<button id="clearButton">Clear Drawing</button>

<!-- Image preview will be shown here -->
<div id="savedImage">
    <h3>Saved Drawing:</h3>
    <img id="savedImg" src="" alt="Saved Image" width="500" />
</div>

<script>
    const canvas = document.getElementById("drawingCanvas");
    const ctx = canvas.getContext("2d");

    let drawing = false;
    let currentImagePath = "";  // Variable to store the saved image path

    // Mouse events to draw
    canvas.addEventListener("mousedown", startDrawing);
    canvas.addEventListener("mousemove", draw);
    canvas.addEventListener("mouseup", stopDrawing);
    canvas.addEventListener("mouseout", stopDrawing);

    function startDrawing(e) {
        drawing = true;
        draw(e);  // Draw the first point when mouse is pressed
    }

    function draw(e) {
        if (!drawing) return;
        
        ctx.lineWidth = 5;
        ctx.lineCap = "round";
        ctx.strokeStyle = "black";

        const rect = canvas.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        ctx.lineTo(x, y);
        ctx.stroke();
    }

    function stopDrawing() {
        drawing = false;
        ctx.beginPath(); // Reset path to avoid lines being connected
    }

    // Save drawing to server
    document.getElementById("saveButton").addEventListener("click", function() {
        const imageData = canvas.toDataURL("image/png");

        // Send the image data to the server (PHP)
        fetch("save_drawing.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ image: imageData })
        })
        .then(response => response.json())
        .then(data => {
            if (data.imagePath) {
                // Show the saved image below the canvas
                currentImagePath = data.imageName;  // Store the path of the saved image
                document.getElementById("savedImg").src = data.imagePath;
                document.getElementById("savedImage").style.display = "block";  // Display the saved image container
            } else {
                alert("Error saving drawing.");
            }
        })
        .catch(error => console.error('Error saving drawing:', error));
    });

    // Clear the canvas and delete the saved image from the server
    document.getElementById("clearButton").addEventListener("click", function() {
        // Clear the canvas
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        if (currentImagePath !== "") {
            // Send a request to the server to delete the saved image
            fetch("clear_drawing.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ imagePath: currentImagePath })  // Send the path of the saved image to delete
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.message) {
                    alert('Canvas cleared and saved image deleted!');
                    document.getElementById("savedImage").style.display = "none";  // Hide the saved image container
                    currentImagePath = "";  // Reset the image path after deletion
                }
            })
            .catch(error => console.error('Error clearing canvas:', error));
        }
    });
</script>

</body>
</html>
