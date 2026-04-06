document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-editor]').forEach((editorRoot) => {
        const targetSelector = editorRoot.getAttribute('data-target');
        const textarea = targetSelector ? document.querySelector(targetSelector) : null;
        if (!textarea) return;

        editorRoot.querySelectorAll('[data-wrap]').forEach((button) => {
            button.addEventListener('click', () => {
                const wrap = button.getAttribute('data-wrap') || '';
                const close = button.getAttribute('data-close') || wrap;
                const start = textarea.selectionStart || 0;
                const end = textarea.selectionEnd || 0;
                const selected = textarea.value.slice(start, end) || button.getAttribute('data-placeholder') || 'text';
                const replacement = wrap + selected + close;
                textarea.setRangeText(replacement, start, end, 'end');
                textarea.focus();
            });
        });

        editorRoot.querySelectorAll('[data-block]').forEach((button) => {
            button.addEventListener('click', () => {
                const block = button.getAttribute('data-block') || 'p';
                const placeholder = button.getAttribute('data-placeholder') || 'Write here';
                const snippet = `<${block}>${placeholder}</${block}>`;
                const pos = textarea.selectionStart || 0;
                textarea.setRangeText(snippet, pos, pos, 'end');
                textarea.focus();
            });
        });
    });
});
