/**
 * Tab stops every 4 columns, shared by the "Tulis Kode" editor and the textareas
 * where learners type code ([data-tab-indent], e.g. a forum post). Tab moves on to the
 * next stop, so from column 3 it goes to 4, not 7; Shift+Tab moves the line's indent
 * back to the previous stop.
 */
export const TAB_SIZE = 4;

// After Escape, Tab moves focus on for this long, as in CodeMirror, so keyboard users
// can still leave the field.
const ESCAPE_MS = 2000;

const MODIFIER_KEYS = ['Shift', 'Control', 'Alt', 'Meta'];

function nextStop(column) {
    return (Math.floor(column / TAB_SIZE) + 1) * TAB_SIZE;
}

function previousStop(column) {
    return Math.max(0, Math.ceil(column / TAB_SIZE) - 1) * TAB_SIZE;
}

// A tab character in pasted code reaches the next stop too.
function columnAfter(text) {
    let column = 0;

    for (const char of text) column = char === '\t' ? nextStop(column) : column + 1;

    return column;
}

// The spaces Tab adds at the cursor; textBefore is the line up to the cursor.
export function spacesToNextStop(textBefore) {
    const column = columnAfter(textBefore);

    return ' '.repeat(nextStop(column) - column);
}

/**
 * The change, as { from, to, insert } within the line, that moves its indent to the
 * next (direction 1) or previous (-1) stop. Only the part that differs is replaced, so
 * the cursor keeps its place in the text. Blank lines stay empty.
 */
export function shiftIndent(line, direction) {
    if (line === '') return { from: 0, to: 0, insert: '' };

    const space = /^[ \t]*/.exec(line)[0];
    const column = columnAfter(space);
    const insert = ' '.repeat(direction > 0 ? nextStop(column) : previousStop(column));
    let keep = 0;

    while (keep < space.length && space[keep] === insert[keep]) keep++;

    return { from: keep, to: space.length, insert: insert.slice(keep) };
}

// insertText keeps the change in the browser's undo history; setRangeText is only for
// browsers that don't support it.
function replace(textarea, from, to, text) {
    textarea.setSelectionRange(from, to);

    if (!document.execCommand('insertText', false, text)) textarea.setRangeText(text, from, to, 'end');
}

// Shifts the indent of the selected lines, or the cursor's line, and keeps the same
// text selected.
function shiftLines(textarea, direction) {
    const { value, selectionStart, selectionEnd, selectionDirection } = textarea;
    const blockStart = value.slice(0, selectionStart).lastIndexOf('\n') + 1;
    // A selection that ends at the start of a line leaves that line alone.
    const lastEnd = selectionEnd > selectionStart && value[selectionEnd - 1] === '\n' ? selectionEnd - 1 : selectionEnd;
    const newline = value.indexOf('\n', lastEnd);
    const blockEnd = newline === -1 ? value.length : newline;

    let lineStart = blockStart;
    let shift = 0;
    let start = selectionStart;
    let end = selectionEnd;

    const lines = value.slice(blockStart, blockEnd).split('\n').map((line) => {
        const { from, to, insert } = shiftIndent(line, direction);
        const lineEnd = lineStart + line.length;
        const delta = insert.length - (to - from);
        // The start of a selection stays before an indent added there, so whole lines stay selected.
        const moved = (position, before) => {
            const column = position - lineStart;

            if (column < from || (before && column === from)) return position + shift;
            if (column >= to) return position + shift + delta;

            return lineStart + shift + from + insert.length;
        };

        if (selectionStart >= lineStart && selectionStart <= lineEnd) start = moved(selectionStart, selectionStart !== selectionEnd);
        if (selectionEnd >= lineStart && selectionEnd <= lineEnd) end = moved(selectionEnd, false);

        shift += delta;
        lineStart = lineEnd + 1;

        return line.slice(0, from) + insert + line.slice(to);
    });

    if (selectionEnd > blockEnd) end = selectionEnd + shift;

    replace(textarea, blockStart, blockEnd, lines.join('\n'));
    textarea.setSelectionRange(start, end, selectionDirection);
}

export function initTabIndent() {
    document.querySelectorAll('textarea[data-tab-indent]').forEach((textarea) => {
        let escapedAt = 0;

        textarea.addEventListener('keydown', (event) => {
            if (MODIFIER_KEYS.includes(event.key)) return;

            const leaving = Date.now() - escapedAt <= ESCAPE_MS;
            escapedAt = event.key === 'Escape' ? Date.now() : 0;

            if (event.key !== 'Tab' || leaving || event.ctrlKey || event.altKey || event.metaKey) return;

            event.preventDefault();

            const { value, selectionStart, selectionEnd } = textarea;

            if (event.shiftKey || selectionStart !== selectionEnd) {
                shiftLines(textarea, event.shiftKey ? -1 : 1);
                return;
            }

            const lineStart = value.slice(0, selectionStart).lastIndexOf('\n') + 1;
            replace(textarea, selectionStart, selectionEnd, spacesToNextStop(value.slice(lineStart, selectionStart)));
        });
    });
}
