/**
 * AM JEWELLERY & PERFUMES — COMPLETE AUTOMATED QA AUDIT
 */

const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

const ROOT_DIR = path.resolve(__dirname, '..');
const PHP_EXE = 'C:\\xampp\\php\\php.exe';

console.log("=================================================");
console.log("  AM JEWELLERY & PERFUMES — COMPLETE QA AUDIT");
console.log("=================================================\n");

let issuesFound = [];
let auditedItems = {
  phpSyntax: [],
  imageAssets: [],
  linkIntegrity: [],
  themeSwitcher: [],
  formsAndButtons: []
};

// 1. AUDIT PHP SYNTAX FOR ALL PHP FILES
console.log("🔍 1. AUDITING PHP SYNTAX & LINTING...");
function getAllFiles(dirPath, ext, arrayOfFiles) {
  files = fs.readdirSync(dirPath);
  arrayOfFiles = arrayOfFiles || [];

  files.forEach(function(file) {
    let fullPath = path.join(dirPath, file);
    if (fs.statSync(fullPath).isDirectory()) {
      if (!file.startsWith('.') && file !== 'node_modules' && file !== 'tests') {
        arrayOfFiles = getAllFiles(fullPath, ext, arrayOfFiles);
      }
    } else {
      if (file.endsWith(ext)) {
        arrayOfFiles.push(fullPath);
      }
    }
  });

  return arrayOfFiles;
}

const phpFiles = getAllFiles(ROOT_DIR, '.php');
phpFiles.forEach(file => {
  try {
    const rel = path.relative(ROOT_DIR, file);
    const output = execSync(`"${PHP_EXE}" -l "${file}"`, { encoding: 'utf8' });
    if (output.includes('No syntax errors detected')) {
      auditedItems.phpSyntax.push(`[PASS] ${rel}`);
    } else {
      issuesFound.push(`PHP Syntax Error in ${rel}: ${output}`);
    }
  } catch (err) {
    const rel = path.relative(ROOT_DIR, file);
    issuesFound.push(`PHP Syntax Error in ${rel}: ${err.message}`);
  }
});
console.log(`   - Audited ${phpFiles.length} PHP files.`);

// 2. AUDIT IMAGE ASSETS AND FILE REFERENCES
console.log("\n🔍 2. AUDITING IMAGE ASSETS & FILE REFERENCES...");
const webFiles = [...getAllFiles(ROOT_DIR, '.php'), ...getAllFiles(ROOT_DIR, '.html')];
const missingImages = new Set();
const imgRegex = /(?:src|href|image|url)\s*[:=]\s*["']([^"']+\.(?:png|jpg|jpeg|svg|webp|gif))["']/gi;

webFiles.forEach(file => {
  const content = fs.readFileSync(file, 'utf8');
  let match;
  while ((match = imgRegex.exec(content)) !== null) {
    let imgPath = match[1].trim();
    if (imgPath.startsWith('http://') || imgPath.startsWith('https://')) continue;
    if (imgPath.startsWith('<?php')) continue;
    
    let baseFolder = file.includes(path.join('includes', '')) || file.includes(path.join('admin', '')) ? ROOT_DIR : path.dirname(file);
    if (imgPath.startsWith('/')) imgPath = imgPath.substring(1);
    
    let resolvedPath = path.join(baseFolder, imgPath);
    if (!fs.existsSync(resolvedPath)) {
      missingImages.add(`${imgPath} (referenced in ${path.relative(ROOT_DIR, file)})`);
    }
  }
});

if (missingImages.size === 0) {
  console.log("   - All local image asset references exist.");
} else {
  missingImages.forEach(img => issuesFound.push(`Missing Image Asset: ${img}`));
}

// 3. AUDIT NAVIGATION LINKS & FOOTER LINKS
console.log("\n🔍 3. AUDITING NAVIGATION & FOOTER LINKS...");
const linkRegex = /href=["']([^"']+)["']/gi;
const brokenLinks = new Set();

webFiles.forEach(file => {
  const content = fs.readFileSync(file, 'utf8');
  let match;
  while ((match = linkRegex.exec(content)) !== null) {
    let href = match[1].trim();
    if (href.startsWith('#') || href.startsWith('http://') || href.startsWith('https://') || href.startsWith('mailto:') || href.startsWith('tel:')) continue;
    if (href.includes('<?php')) continue;

    let targetFile = href.split('?')[0].split('#')[0];
    if (targetFile === '') continue;

    let baseFolder = file.includes(path.join('includes', '')) ? ROOT_DIR : path.dirname(file);
    let resolvedPath = path.join(baseFolder, targetFile);
    if (!fs.existsSync(resolvedPath)) {
      brokenLinks.add(`${href} in ${path.relative(ROOT_DIR, file)}`);
    }
  }
});

if (brokenLinks.size === 0) {
  console.log("   - All relative navigation and footer links resolve cleanly.");
} else {
  brokenLinks.forEach(link => issuesFound.push(`Broken Link: ${link}`));
}

// 4. AUDIT JAVASCRIPT & THEME SWITCHER
console.log("\n🔍 4. AUDITING JAVASCRIPT & THEME SWITCHER...");
const mainJsPath = path.join(ROOT_DIR, 'assets', 'js', 'main.js');
if (fs.existsSync(mainJsPath)) {
  const jsContent = fs.readFileSync(mainJsPath, 'utf8');
  if (jsContent.includes('theme-toggle-btn') && jsContent.includes('localStorage')) {
    console.log("   - Theme switcher script present with localStorage persistence.");
  } else {
    issuesFound.push("Main JS missing theme toggle or localStorage logic.");
  }
} else {
  issuesFound.push("Missing assets/js/main.js");
}

console.log("\n=================================================");
console.log("  QA AUDIT RESULTS");
console.log("=================================================");
if (issuesFound.length === 0) {
  console.log("🎉 ALL QA AUDIT CHECKS PASSED 100%! ZERO ISSUES DETECTED.");
} else {
  console.log(`⚠️ DETECTED ${issuesFound.length} ISSUES:`);
  issuesFound.forEach(iss => console.log(`   - ${iss}`));
}
