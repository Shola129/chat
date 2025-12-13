// apply-theme.js - Run this once to update all HTML files
const fs = require('fs');
const path = require('path');

const htmlFiles = [
    'dashboard.html',
    'chat.html',
    'profile.html',
    'settings.html',
    'contacts-modal.html',
    'login.html',
    'register.html',
    'index.html'
];

htmlFiles.forEach(file => {
    const filePath = path.join(__dirname, file);
    if (fs.existsSync(filePath)) {
        let content = fs.readFileSync(filePath, 'utf8');
        
        // Add theme.css link if not present
        if (!content.includes('theme.css')) {
            content = content.replace(
                '<link rel="stylesheet" href="../css/index.css">',
                '<link rel="stylesheet" href="../css/index.css">\n    <link rel="stylesheet" href="../css/theme.css">'
            );
        }
        
        // Add theme.js script if not present
        if (!content.includes('theme.js')) {
            content = content.replace(
                '</body>',
                '    <script src="../js/theme.js"></script>\n</body>'
            );
        }
        
        fs.writeFileSync(filePath, content, 'utf8');
        console.log(`✅ Updated ${file}`);
    }
});

console.log('🎨 Theme system applied to all files!');