const fs = require('fs');
const path = require('path');
const version = '?v=' + Date.now();
function replaceVersion(file) {
  let content = fs.readFileSync(file, 'utf8');
  content = content.replace(/\?v=\d+/g, version);
  content = content.replace(/(\.png)("|')/g, `$1${version}$2`);
  content = content.replace(/(\.js)("|')/g, `$1${version}$2`);
  content = content.replace(/(\.css)("|')/g, `$1${version}$2`);
  fs.writeFileSync(file, content);
}
const files = [
  'src/views/home.php',
  'src/views/aviso_privacidad.php',
  'public/js/app.js',
  'public/css/style.css'
];
files.forEach(f => replaceVersion(path.join(__dirname, f)));
console.log('Versioning applied with', version);
