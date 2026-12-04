/**
 * The code editor of "Tulis Kode" questions, a plain textarea. Tab indents instead
 * of leaving the field, and Enter keeps the line's indentation. Escape, then Tab,
 * still moves focus on, so keyboard users can leave the editor. Its reset button
 * puts the question's starter code back.
 */
const INDENT = '    ';

function insert(textarea, text) {
    // insertText keeps the browser's undo history; setRangeText is for browsers that dropped it.
    if (!document.execCommand('insertText', false, text)) {
        textarea.setRangeText(text, textarea.selectionStart, textarea.selectionEnd, 'end');
    }
}

// [data-code-reset] holds the editor's id and [data-code] the starter code; the
// confirmation text comes from Blade.
export function initCodeReset(button) {
    const textarea = document.getElementById(button.dataset.codeReset);

    button.hidden = false;
    button.addEventListener('click', () => {
        if (textarea.value !== button.dataset.code && !window.confirm(button.dataset.confirm)) return;

        textarea.focus();
        textarea.select();
        // Through insert(), so Ctrl+Z still brings the learner's code back.
        insert(textarea, button.dataset.code);
    });
}

export function initCodeEditor(textarea) {
    let leaving = false;

    textarea.addEventListener('keydown', (event) => {
        if (event.isComposing || event.ctrlKey || event.altKey || event.metaKey) return;

        if (event.key === 'Escape') {
            leaving = true;
            return;
        }

        const wasLeaving = leaving;
        leaving = false;

        if (event.key === 'Tab' && !event.shiftKey && !wasLeaving) {
            event.preventDefault();
            insert(textarea, INDENT);
        } else if (event.key === 'Enter' && !event.shiftKey) {
            const lineStart = textarea.value.lastIndexOf('\n', textarea.selectionStart - 1) + 1;
            const line = textarea.value.slice(lineStart, textarea.selectionStart);
            // A line ending in ":" (Python) or "{" (Java, C) opens a block, so the next one goes in.
            const indent = line.match(/^[ \t]*/)[0] + (/[:{]\s*$/.test(line) ? INDENT : '');

            event.preventDefault();
            insert(textarea, `\n${indent}`);
        }
    });
}
