/**
 * Slices `monolithic-preview.baseline.js` (frozen copy of the legacy single-file preview).
 * Run from theme root: node inc/src/customizer/preview/tools/generate-binding-modules.mjs
 */
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const previewPath = path.join(__dirname, 'monolithic-preview.baseline.js');
const lines = fs.readFileSync(previewPath, 'utf8').split(/\r?\n/);

function getSlice(start, end) {
    return lines.slice(start - 1, end).join('\n');
}

const bindingsDir = path.join(__dirname, '..', 'bindings');
fs.mkdirSync(bindingsDir, { recursive: true });

/** @type {Array<{file:string,start:number,end:number,imports:string,fn:string,extraParams?:string,typographyAlias?:boolean}>} */
const specs = [
    {
        file: 'core-layout.js',
        start: 84,
        end: 236,
        imports: "import { extractResponsiveValue, extractResponsiveUnit } from '../lib/responsive-parsers.js';\n",
        fn: 'registerCoreLayoutPreview',
    },
    { file: 'cursor.js', start: 242, end: 320, imports: '', fn: 'registerCursorPreview' },
    { file: 'colors-site.js', start: 326, end: 475, imports: '', fn: 'registerColorsSitePreview' },
    {
        file: 'typography-controls.js',
        start: 482,
        end: 561,
        imports: '',
        fn: 'registerTypographyControlsPreview',
        extraParams: ', typography',
        typographyAlias: true,
    },
    { file: 'buttons.js', start: 568, end: 741, imports: '', fn: 'registerButtonsPreview' },
    { file: 'ui-chrome.js', start: 746, end: 1080, imports: '', fn: 'registerUiChromePreview' },
    { file: 'header-footer.js', start: 1087, end: 1351, imports: '', fn: 'registerHeaderFooterPreview' },
    { file: 'single-post.js', start: 1358, end: 1445, imports: '', fn: 'registerSinglePostPreview' },
    { file: 'archives-taxonomies.js', start: 1451, end: 2261, imports: '', fn: 'registerArchivesTaxonomiesPreview' },
    { file: 'search-results.js', start: 2266, end: 2613, imports: '', fn: 'registerSearchResultsPreview' },
    { file: 'blog-index.js', start: 2618, end: 2855, imports: '', fn: 'registerBlogIndexPreview' },
    { file: 'pages-sidebar.js', start: 2862, end: 3161, imports: '', fn: 'registerPagesSidebarPreview' },
];

for (const spec of specs) {
    const extraParams = spec.extraParams || '';
    let inner = getSlice(spec.start, spec.end);
    if (spec.typographyAlias) {
        inner =
            '    const updateTypographyVariables = (prefix, data) => typography.update(prefix, data);\n' +
            inner;
    }
    const out =
        (spec.imports || '') +
        `\n/**\n * @param {object} wp\n` +
        (spec.typographyAlias ? ' * @param {object} typography\n' : '') +
        ' */\n' +
        `export function ${spec.fn}(wp${extraParams}) {\n` +
        inner +
        `\n}\n`;
    fs.writeFileSync(path.join(bindingsDir, spec.file), out);
}

console.log('Wrote', specs.length, 'files to', bindingsDir);
