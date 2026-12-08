const fs=require('fs');fs.mkdirSync('public/assets',{recursive:true});for(const f of ['leaflet.js','leaflet.css'])fs.copyFileSync('node_modules/leaflet/dist/'+f,'public/assets/'+f);
