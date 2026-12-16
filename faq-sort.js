jQuery(function ($) {
    const $faqs = $('#directorist-draggable-faq-container');

    if (!$faqs.length || !$.fn.sortable || !$faqs.sortable('instance')) {
        return;
    }

    let draggedEditorIds = [];

    $faqs.sortable('option', {
        start: function (event, ui) {
            draggedEditorIds = [];
            const tinyMCE = window.tinymce;

            if (!tinyMCE || window.listing_faqs?.ans_field === 'normal') {
                return;
            }

            ui.item.find('textarea').each(function () {
                const editor = this.id && tinyMCE.get(this.id);

                if (!editor || editor.isHidden()) {
                    return;
                }

                editor.save();
                tinyMCE.execCommand('mceRemoveEditor', false, this.id);
                draggedEditorIds.push(this.id);
            });
        },
        stop: function () {
            const tinyMCE = window.tinymce;

            if (tinyMCE) {
                draggedEditorIds.forEach(function (id) {
                    tinyMCE.execCommand('mceAddEditor', true, id);
                });
            }

            draggedEditorIds = [];
        },
    });
});
