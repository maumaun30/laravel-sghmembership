// (PART A) NEW IMAGE
var img = new Image();

// (PART B) ADD TEXT TO IMAGE
img.onload = () => {
  // (B1) CREATE NEW CANVAS
  let canvas = document.createElement("canvas"),
  ctx = canvas.getContext("2d");

  // (B2) DRAW IMAGE ONTO CANVAS
  canvas.width = img.naturalWidth;
  canvas.height = img.naturalHeight;
  ctx.drawImage(img, 0, 0, img.naturalWidth, img.naturalHeight);

  // (B3) DRAW TEXT ONTO CANVAS
  ctx.font = "bold 48px Arial";
  ctx.fillStyle = "rgb(0, 0, 0)";
  ctx.fillText("Iced Coffee", 30, 220);

  // (B4) ADD CANVAS TO DOCUMENT
  document.body.appendChild(canvas);
};

// (PART C) GO!
img.src = "coffee.webp";