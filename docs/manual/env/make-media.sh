#!/usr/bin/env bash
# Draws the demo channel's media (photos, a video thumbnail and two stickers) with ImageMagick,
# so the manual uses no real photos. The files are committed; run this only to change them.
set -euo pipefail
cd "$(dirname "$0")/media"

# Raised beds under a morning sky.
convert -size 1280x853 gradient:'#a8d8f0'-'#f7ecc4' \
  -fill '#7fb069' -draw 'ellipse 640 980 1100 420 0 360' \
  -fill '#5e8c4a' -draw 'ellipse 200 900 520 260 0 360' \
  -fill '#8b5a2b' -draw 'roundrectangle 140,560 560,700 14,14' -draw 'roundrectangle 700,560 1140,700 14,14' \
  -fill '#3f7d3a' -draw 'circle 200,580 228,580' -draw 'circle 290,575 320,575' -draw 'circle 380,582 406,582' -draw 'circle 470,578 498,578' \
  -fill '#d9534f' -draw 'circle 770,585 790,585' -draw 'circle 860,580 882,580' -draw 'circle 950,586 970,586' -draw 'circle 1040,580 1062,580' \
  -fill '#fff3b0' -draw 'circle 1080,170 1150,170' \
  -quality 88 garden-beds.jpg

# The harvest table.
convert -size 1280x853 gradient:'#c89f6d'-'#8a5a32' \
  -fill '#f2e6cf' -draw 'roundrectangle 80,120 1200,760 40,40' \
  -fill '#d9412b' -draw 'circle 330,360 420,360' -draw 'circle 520,420 600,420' -draw 'circle 420,540 500,540' \
  -fill '#f08a24' -draw 'circle 850,430 1010,430' \
  -fill '#4f8a3a' -draw 'ellipse 850,280 30,60 0 360' -draw 'ellipse 330,272 18,30 0 360' \
  -fill '#7a3e9d' -draw 'ellipse 700,620 70,40 0 360' -draw 'ellipse 1010,640 60,36 0 360' \
  -quality 88 harvest.jpg

# The compost workshop video's thumbnail.
convert -size 1280x720 gradient:'#6b4f3a'-'#3b2a1e' \
  -fill '#4f8a3a' -draw 'roundrectangle 160,200 620,600 30,30' \
  -fill '#2f5d2a' -draw 'roundrectangle 680,200 1120,600 30,30' \
  -fill '#c9a66b' -draw 'ellipse 390,400 160,90 0 360' -draw 'ellipse 900,400 160,90 0 360' \
  -fill 'rgba(255,255,255,0.85)' -draw 'circle 640,360 710,360' \
  -fill '#3b2a1e' -draw 'polygon 618,320 618,400 682,360' \
  -quality 88 workshop-thumb.jpg

# A static sticker: a smiling sun on a transparent background.
convert -size 512x512 xc:none \
  -fill '#ffb703' -draw 'circle 256,256 256,96' \
  -stroke '#fb8500' -strokewidth 18 -fill none \
  -draw 'line 256,20 256,70' -draw 'line 256,442 256,492' -draw 'line 20,256 70,256' -draw 'line 442,256 492,256' \
  -draw 'line 90,90 125,125' -draw 'line 422,422 387,387' -draw 'line 422,90 387,125' -draw 'line 90,422 125,387' \
  -stroke '#5a3e00' -strokewidth 14 -draw 'arc 186,250 326,350 20,160' \
  -stroke none -fill '#5a3e00' -draw 'circle 205,215 205,235' -draw 'circle 307,215 307,235' \
  -define webp:lossless=true sun.webp

# An animated sticker (Telegram's TGS: gzipped Lottie JSON): a seedling that sways.
json="$(mktemp)"
cat > "$json" <<'JSON'
{"v":"5.7.4","fr":30,"ip":0,"op":60,"w":512,"h":512,"nm":"sprout","ddd":0,"assets":[],"layers":[
{"ddd":0,"ind":1,"ty":4,"nm":"plant","sr":1,"ks":{"o":{"a":0,"k":100},"r":{"a":1,"k":[{"t":0,"s":[-12],"i":{"x":[0.5],"y":[1]},"o":{"x":[0.5],"y":[0]}},{"t":30,"s":[12],"i":{"x":[0.5],"y":[1]},"o":{"x":[0.5],"y":[0]}},{"t":60,"s":[-12]}]},"p":{"a":0,"k":[256,440,0]},"a":{"a":0,"k":[0,0,0]},"s":{"a":0,"k":[100,100,100]}},"ao":0,
"shapes":[
{"ty":"gr","nm":"stem","it":[{"ty":"rc","p":{"a":0,"k":[0,-120]},"s":{"a":0,"k":[26,240]},"r":{"a":0,"k":13}},{"ty":"fl","c":{"a":0,"k":[0.25,0.55,0.22,1]},"o":{"a":0,"k":100},"r":1},{"ty":"tr","p":{"a":0,"k":[0,0]},"a":{"a":0,"k":[0,0]},"s":{"a":0,"k":[100,100]},"r":{"a":0,"k":0},"o":{"a":0,"k":100}}]},
{"ty":"gr","nm":"leftleaf","it":[{"ty":"el","p":{"a":0,"k":[-80,-230]},"s":{"a":0,"k":[170,90]}},{"ty":"fl","c":{"a":0,"k":[0.42,0.75,0.33,1]},"o":{"a":0,"k":100},"r":1},{"ty":"tr","p":{"a":0,"k":[0,0]},"a":{"a":0,"k":[0,0]},"s":{"a":0,"k":[100,100]},"r":{"a":0,"k":0},"o":{"a":0,"k":100}}]},
{"ty":"gr","nm":"rightleaf","it":[{"ty":"el","p":{"a":0,"k":[80,-270]},"s":{"a":0,"k":[170,90]}},{"ty":"fl","c":{"a":0,"k":[0.36,0.68,0.29,1]},"o":{"a":0,"k":100},"r":1},{"ty":"tr","p":{"a":0,"k":[0,0]},"a":{"a":0,"k":[0,0]},"s":{"a":0,"k":[100,100]},"r":{"a":0,"k":0},"o":{"a":0,"k":100}}]},
{"ty":"gr","nm":"pot","it":[{"ty":"rc","p":{"a":0,"k":[0,10]},"s":{"a":0,"k":[200,110]},"r":{"a":0,"k":20}},{"ty":"fl","c":{"a":0,"k":[0.72,0.38,0.2,1]},"o":{"a":0,"k":100},"r":1},{"ty":"tr","p":{"a":0,"k":[0,0]},"a":{"a":0,"k":[0,0]},"s":{"a":0,"k":[100,100]},"r":{"a":0,"k":0},"o":{"a":0,"k":100}}]}
],"ip":0,"op":60,"st":0,"bm":0}]}
JSON
gzip -9 -n -c "$json" > sprout.tgs
rm "$json"
