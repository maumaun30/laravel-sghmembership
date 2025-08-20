// (PART A) NEW IMAGE
var img = new Image();

// (PART B) ADD TEXT TO IMAGE
img.onload = async () => {
  // (B1) CREATE NEW CANVAS
  let canvas = document.createElement("canvas"),
  ctx = canvas.getContext("2d");

  // (B2) DRAW IMAGE ONTO CANVAS
  canvas.width = img.naturalWidth;
  canvas.height = img.naturalHeight;
  ctx.drawImage(img, 0, 0, img.naturalWidth, img.naturalHeight);

  // (B3) LOAD FONT
  let font = new FontFace("myFont", "url(MaShanZheng-Regular.ttf)");
  await font.load();
  document.fonts.add(font);

  // (B4) TEXT SETTINGS
  let txt = "Iced Coffee";
  ctx.font = "70px myFont";
  ctx.strokeStyle = "pink";
  ctx.lineWidth = 2;
  ctx.fillStyle = "rgb(0, 0, 0)";

  // (B5) MEASURE TEXT & CENTER POSITION
  let txtdim = ctx.measureText(txt),
      txtwidth = txtdim.width,
      txtheight = txtdim.actualBoundingBoxAscent + txtdim.actualBoundingBoxDescent,
      x = Math.floor((img.naturalWidth - txtwidth) / 2),
      y = Math.floor((img.naturalHeight - txtheight) / 2) + 70;

  // (B6) DRAW TEXT ONTO CANVAS
  ctx.strokeText(txt, x, y);
  ctx.fillText(txt, x, y);

  // (B7) ADD CANVAS TO DOCUMENT
  document.body.appendChild(canvas);
};

// (PART C) GO!
img.src = "coffee.webp";