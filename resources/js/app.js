import './bootstrap';
import * as bootstrap from 'bootstrap';
import { focusFirstInvalidField, initConfirm, initPasswordReveal, initSubmitOnce } from './forms';
import { initTryQuestion } from './home/try-question';
import { initTabIndent } from './indent';

initPasswordReveal();
initConfirm();
initSubmitOnce();
focusFirstInvalidField();
initTabIndent();

// Answer feedback takes focus so screen readers read it before the "next" button.
document.querySelector('[data-autofocus]')?.focus();

document.querySelectorAll('[data-try-question]').forEach(initTryQuestion);

// CodeMirror is large, so only pages with a code editor load it. Until it's there,
// or if it can't load, the plain textarea is the editor.
const codeEditors = document.querySelectorAll('[data-code-editor]');

if (codeEditors.length > 0) {
    import('./code-editor').then(({ initCodeEditor }) => codeEditors.forEach(initCodeEditor));
}

// Flash messages render visible (so they work without JS) and hide themselves after a while.
document.querySelectorAll('[data-autohide-toast]').forEach((element) => {
    bootstrap.Toast.getOrCreateInstance(element, { delay: 6000 }).show();
});
