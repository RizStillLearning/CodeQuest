/**
 * The code editor of "Tulis Kode" questions: CodeMirror over the form's textarea, which
 * keeps the code for the form and stays the editor when this script can't load. Tab and
 * Shift+Tab move to the next and previous tab stop (indent.js); Escape, then Tab, still
 * moves focus on, so keyboard users can leave the editor. While typing it suggests words from
 * code-words.js and names from the learner's own code, never whole blocks of code, so
 * learners still write the program themselves. Its reset button puts the question's
 * starter code back.
 */
import { acceptCompletion, autocompletion, closeBrackets, closeBracketsKeymap } from '@codemirror/autocomplete';
import { defaultKeymap, history, historyKeymap, isolateHistory } from '@codemirror/commands';
import { bracketMatching, ensureSyntaxTree, HighlightStyle, indentOnInput, indentUnit, syntaxHighlighting, syntaxTree } from '@codemirror/language';
import { EditorSelection, EditorState } from '@codemirror/state';
import { EditorView, keymap, lineNumbers } from '@codemirror/view';
import { tags } from '@lezer/highlight';
import { CODE_WORDS } from './code-words';
import { shiftIndent, spacesToNextStop, TAB_SIZE } from './indent';

// Each page needs one language's parser, so each is loaded on its own.
const LANGUAGES = {
    python: () => import('@codemirror/lang-python').then(({ python }) => python()),
    java: () => import('@codemirror/lang-java').then(({ java }) => java()),
    c: () => import('@codemirror/lang-cpp').then(({ cpp }) => cpp()),
};

// Syntax nodes that name something the learner wrote: variables, functions, fields, classes.
const NAME_NODES = /^(VariableName|PropertyName|Identifier|Definition|TypeName|TypeIdentifier|FieldIdentifier)$/;

// CodeMirror injects its own styles after app.css, so its theme API is what reliably
// overrides them. Colors still come from the --cq-* tokens.
const theme = EditorView.theme({
    '&': {
        backgroundColor: 'var(--cq-ink)',
        color: 'var(--cq-lavender)',
        fontSize: '1.125rem',
    },
    '&.cm-focused': {
        outline: '3px dashed var(--cq-cyan)',
        outlineOffset: '-6px',
    },
    '.cm-scroller': {
        fontFamily: 'var(--cq-font-code)',
        lineHeight: '1.4',
    },
    '.cm-content': {
        // As tall as the textarea's rows, so short starter code still leaves room to write.
        minHeight: 'calc(var(--cq-editor-rows) * 1.4em + 2rem)',
        padding: '1rem 0',
        caretColor: 'var(--cq-mint)',
    },
    '.cm-line': {
        padding: '0 1.25rem 0 .25rem',
    },
    '.cm-content ::selection': {
        backgroundColor: 'var(--cq-cyan)',
        color: 'var(--cq-ink)',
    },
    '.cm-gutters': {
        border: 0,
        backgroundColor: 'var(--cq-ink)',
        color: 'var(--cq-mint)',
    },
    '.cm-lineNumbers .cm-gutterElement': {
        minWidth: '2.5rem',
        padding: '0 .75rem 0 .5rem',
    },
    '&.cm-focused .cm-matchingBracket': {
        backgroundColor: 'transparent',
        outline: '2px solid var(--cq-mint)',
    },
    '.cm-tooltip': {
        border: '2px solid var(--cq-ink)',
        backgroundColor: 'var(--cq-lavender)',
        color: 'var(--cq-ink)',
        boxShadow: 'var(--cq-shadow-sm)',
    },
    '.cm-tooltip.cm-tooltip-autocomplete > ul': {
        maxHeight: '13.5rem',
        fontFamily: 'var(--cq-font-code)',
        fontSize: '1rem',
    },
    '.cm-tooltip.cm-tooltip-autocomplete > ul > li': {
        padding: '.125rem .75rem .125rem .5rem',
        lineHeight: '1.25',
    },
    '.cm-tooltip.cm-tooltip-autocomplete > ul > li[aria-selected]': {
        backgroundColor: 'var(--cq-peach)',
        color: 'var(--cq-ink)',
    },
    '.cm-completionDetail': {
        marginLeft: '1rem',
        fontStyle: 'normal',
        opacity: '.75',
    },
}, { dark: true });

const highlight = HighlightStyle.define([
    { tag: [tags.keyword, tags.processingInstruction], color: 'var(--cq-peach)' },
    { tag: tags.string, color: 'var(--cq-mint)' },
    { tag: [tags.number, tags.bool, tags.null], color: 'var(--cq-cyan)' },
    { tag: [tags.typeName, tags.className], color: 'var(--cq-coral)' },
    { tag: tags.comment, opacity: '.75' },
]);

// Suggestions would get in the way of ordinary words in strings and comments. An
// f-string's {...} and C's <stdio.h> are code, though.
function inTextOrComment(context) {
    for (let node = syntaxTree(context.state).resolveInner(context.pos, -1); node; node = node.parent) {
        if (node.name === 'FormatReplacement') return false;
        if (/String|Comment|Literal/.test(node.name) && node.name !== 'SystemLibString') return true;
    }

    return false;
}

// The word before the cursor, when it's long enough to suggest something for.
function typedWord(context, pattern) {
    const word = context.matchBefore(pattern);

    if (word.text !== '' && !/^[#A-Za-z_]/.test(word.text)) return null;
    if (word.text.length < 2 && !context.explicit) return null;
    if (inTextOrComment(context)) return null;

    return word;
}

function wordsSource(words, labels) {
    // Among equally good matches, words listed first come first: print before printf.
    const options = Object.entries(words).flatMap(([kind, list]) => list.split(' ').map((label, index) => ({ label, type: kind, detail: labels[kind], boost: -index })));
    const methods = options.filter((option) => option.type === 'method');
    const others = options.filter((option) => option.type !== 'method');

    return (context) => {
        const word = typedWord(context, /#?\w*/);
        if (!word) return null;

        const name = context.matchBefore(/[\w.]+/);

        if (name?.text.includes('.')) {
            const prefix = name.text.slice(0, name.text.lastIndexOf('.') + 1);
            const dotted = others.filter((option) => option.label.startsWith(prefix));

            // "System.out.pr" and "java.util.Sc" complete as a whole, "scores.ap" as a method.
            return dotted.length > 0
                ? { from: name.from, options: dotted, validFor: /^[\w.]*$/ }
                : { from: word.from, options: methods, validFor: /^\w*$/ };
        }

        return { from: word.from, options: others, validFor: /^#?\w*$/ };
    };
}

// Names the learner's code already uses: their variables, functions, and fields.
function namesSource(words, label) {
    const known = new Set(Object.values(words).flatMap((list) => list.split(' ')));

    return (context) => {
        const word = typedWord(context, /\w*/);
        if (!word) return null;

        const names = new Set();
        const tree = ensureSyntaxTree(context.state, context.state.doc.length, 50) ?? syntaxTree(context.state);

        tree.iterate({
            enter: (node) => {
                // Not the word being typed itself.
                if (NAME_NODES.test(node.name) && node.to !== word.to) names.add(context.state.sliceDoc(node.from, node.to));
            },
        });

        const options = [...names]
            .filter((name) => name.length > 1 && !known.has(name))
            .map((name) => ({ label: name, type: 'variable', detail: label }));

        return { from: word.from, options, validFor: /^\w*$/ };
    };
}

// Moves the indent of the selected lines, or the cursor's line, to the next or previous tab stop.
function shiftLines(view, direction) {
    const { doc } = view.state;
    const { anchor, head, from, to } = view.state.selection.main;
    // A selection that ends at the start of a line leaves that line alone.
    const last = doc.lineAt(to > from && doc.lineAt(to).from === to ? to - 1 : to).number;
    const changes = [];

    for (let number = doc.lineAt(from).number; number <= last; number++) {
        const line = doc.line(number);
        const change = shiftIndent(line.text, direction);

        changes.push({ from: line.from + change.from, to: line.from + change.to, insert: change.insert });
    }

    const changeSet = view.state.changes(changes);
    // The start of a selection stays before an indent added there, so whole lines stay selected.
    const moved = (position) => changeSet.mapPos(position, position === from ? -1 : 1);

    view.dispatch({
        changes: changeSet,
        selection: EditorSelection.single(moved(anchor), moved(head)),
        scrollIntoView: true,
        userEvent: direction > 0 ? 'input.indent' : 'delete.dedent',
    });

    return true;
}

// Tab takes a suggestion when one is open, indents the selected lines, or adds spaces up to the next tab stop.
function tab(view) {
    if (acceptCompletion(view)) return true;

    const { head, empty } = view.state.selection.main;

    if (!empty) return shiftLines(view, 1);

    const line = view.state.doc.lineAt(head);
    view.dispatch(view.state.replaceSelection(spacesToNextStop(line.text.slice(0, head - line.from))), { scrollIntoView: true, userEvent: 'input' });

    return true;
}

// [data-code-reset] holds the editor's id and [data-code] the starter code; the
// confirmation text comes from Blade.
function initCodeReset(button, view) {
    button.hidden = false;
    button.addEventListener('click', () => {
        const code = button.dataset.code;

        if (view.state.doc.toString() !== code && !window.confirm(button.dataset.confirm)) return;

        // Its own undo step, so one Ctrl+Z brings back exactly the learner's code.
        view.dispatch({
            changes: { from: 0, to: view.state.doc.length, insert: code },
            selection: { anchor: code.length },
            annotations: isolateHistory.of('full'),
        });
        view.focus();
    });
}

// [data-code-editor] holds the language key and [data-code-labels] the Indonesian
// kinds shown next to suggestions.
export async function initCodeEditor(textarea) {
    const words = CODE_WORDS[textarea.dataset.codeEditor];
    const labels = JSON.parse(textarea.dataset.codeLabels);
    const label = document.querySelector(`label[for="${textarea.id}"]`);
    const language = await LANGUAGES[textarea.dataset.codeEditor]();
    // Read after loading: the learner may have started typing in the textarea meanwhile.
    const hadFocus = document.activeElement === textarea;

    const view = new EditorView({
        parent: textarea.parentElement,
        state: EditorState.create({
            doc: textarea.value,
            selection: { anchor: textarea.selectionStart, head: textarea.selectionEnd },
            extensions: [
                lineNumbers(),
                history(),
                indentOnInput(),
                bracketMatching(),
                closeBrackets(),
                autocompletion({
                    override: [wordsSource(words, labels), namesSource(words, labels.yours)],
                    // Only words that start with what was typed: "co" suggests coins, not scores.
                    filterStrict: true,
                    icons: false,
                }),
                keymap.of([{ key: 'Tab', run: tab, shift: (view) => shiftLines(view, -1) }, ...closeBracketsKeymap, ...defaultKeymap, ...historyKeymap]),
                language,
                indentUnit.of(' '.repeat(TAB_SIZE)),
                EditorState.tabSize.of(TAB_SIZE),
                syntaxHighlighting(highlight),
                theme,
                EditorView.contentAttributes.of({
                    'aria-label': label.textContent.trim(),
                    'aria-describedby': textarea.getAttribute('aria-describedby'),
                    ...(textarea.classList.contains('is-invalid') ? { 'aria-invalid': 'true' } : {}),
                }),
                // The textarea is what the form sends.
                EditorView.updateListener.of((update) => {
                    if (update.docChanged) textarea.value = update.state.doc.toString();
                }),
            ],
        }),
    });

    view.dom.style.setProperty('--cq-editor-rows', textarea.rows);
    textarea.hidden = true;
    label.addEventListener('click', () => view.focus());

    // The page may have put focus on the textarea already, e.g. after a form error.
    if (hadFocus) view.focus();

    const reset = document.querySelector(`[data-code-reset="${textarea.id}"]`);
    if (reset) initCodeReset(reset, view);
}
