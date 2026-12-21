import { readFileSync } from 'node:fs';
import { Script } from 'node:vm';

const viewPath = 'app/Views/manager/halaman/editor.php';
const source = readFileSync(viewPath, 'utf8');
const blocks = [...source.matchAll(/<script\b(?![^>]*\bsrc=)[^>]*>([\s\S]*?)<\/script>/gi)];
if (blocks.length === 0) {
  throw new Error('No inline JavaScript blocks found in ' + viewPath);
}
for (const [index, match] of blocks.entries()) {
  new Script(match[1], { filename: viewPath + '#inline-script-' + (index + 1) });
}
if (source.includes('document.execCommand')) {
  throw new Error('Deprecated document.execCommand remains in the Page Editor.');
}
if (!source.includes("restoreEditorHistory(event.shiftKey?'redo':'undo')")) {
  throw new Error('Undo/redo keyboard shortcuts are missing.');
}
console.log('Validated ' + blocks.length + ' inline JavaScript blocks in ' + viewPath + '.');
