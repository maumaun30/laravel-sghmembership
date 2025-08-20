// (PART A) NEW IMAGE
var img = new Image();

// (PART B) ADD TEXT TO IMAGE
img.onload = async () => {
  // (B1) CREATE NEW CANVAS
  let canvas = document.createElement("canvas"),
  ctx = canvas.getContext("2d");


/*

  let width = 200;
let ratio = width / img.naturalWidth;
let height = Math.ceil(ratio * img.naturalHeight);
*/
  // (B2) DRAW IMAGE ONTO CANVAS
  canvas.width = img.naturalWidth;
  canvas.height = img.naturalHeight;
  //ctx.drawImage(img, 0, 0, img.naturalWidth, img.naturalHeight);
  ctx.drawImage(img, 0, 0, 300, 500);

  // (B3) LOAD FONT
  let font = new FontFace("myFont", "url(assets/physicalcard/Neusharp-Bold.woff2)");
  await font.load();
  document.fonts.add(font);

  let fullname = $('#card_member_fullname').text();

  /*let countstr = fullname.length;
  let namestrlength = 0;*/


  // (B4) TEXT SETTINGS
  let txt = [fullname], x = 280, y = 450;
  ctx.font = "15px myFont";
  ctx.textAlign  = "end";
  ctx.strokeStyle = "#676767";
  ctx.lineWidth = 1;
  ctx.fillStyle = "rgb(0, 0, 0)";

  let accountno = $('#card_member_accountno').text();
  let result = accountno.replace(/^(.{3})(.{3})(.*)$/, "$1 $2 $3")
  // (B7) TEXT SETTINGS
  let txt2 = [result], x2 = 280, y2 = 470;
  ctx.font = "15px myFont";
  ctx.strokeStyle = "#676767";
  ctx.lineWidth = 1;
  ctx.fillStyle = "rgb(0, 0, 0)";

  // (B5) DRAW TEXT ONTO CANVAS
  for (let t of txt) {
    ctx.strokeText(t, x, y);
    ctx.fillText(t, x, y);
    y += 70;
  }

  // (B8) TEXT SETTINGS
  for (let t2 of txt2) {
    ctx.strokeText(t2, x2, y2);
    ctx.fillText(t2, x2, y2);
    y += 70;
  }

  console.log(canvas)

  // (B6) ADD CANVAS TO DOCUMENT
  //document.body.appendChild(canvas);//
  
  $('#physical_card').html(canvas);


  //$('img[name="physical_card"]').attr('src',canvas);
};

// (PART C) GO!
//img.src = "coffee.webp";


img.src = $('.ximg').attr('src');//"assets/images/promos/6616a1713f17d.jpg";

/*
img = new Image();
img.src = 'http://i.imgur.com/SHo6Fub.jpg';

img.onload = function(){
  var canvas = document.createElement('canvas');
    var ctx = canvas.getContext('2d');
    canvas.width=300
    canvas.height=234
    ctx.drawImage(img, 0, 0, 100, 234);
    document.body.appendChild(canvas);
};
*/


/*
window.performance = (window.performance || {
  offset: Date.now(),
  now: function now() {
    return Date.now() - this.offset;
  }
});

img = new Image();
img.crossOrigin = "Anonymous";
img.onload = function() {
  var width = 200;
  source_info(img, width);


  browser_scale(img, width);

}
img.src = "assets/images/promos/6616a1713f17d.jpg";

function browser_scale(img, width) {
  // -- browser scaling --
  var browser = document.getElementById("browser");
  browser.width = width;
  browser.src = img.src;
}






function source_info(img, width) {
  document.getElementById("info").innerHTML = 'width: ' + img.width + '<br>' + 'height: ' + img.height + '<br>' + 'scaling: ' + Math.round(width / img.width * 1000) / 1000 + '<br>';
}

function time_diff(time) {
  return Math.round((window.performance.now() - time) * 10000) / 10000
}
*/