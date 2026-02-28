(function($) {
    'use strict';

    const summernoteOptions = {
        height: 500,
        tabsize: 2,
        toolbar: [
            ['style', ['bold', 'italic', 'underline']],
            ['table', ['table']],
            ['link', ['link']],
            ['para', ['ul', 'ol']],
            ['codeview', ['codeview']],
        ],
        callbacks: {
            onPaste: function (e) {
                var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                e.preventDefault();
                setTimeout(function () {
                    document.execCommand('insertText', false, bufferText);
                }, 10);
            }
        }
    };

    // INICIALIZACIÓN DINÁMICA:
    // Selecciona todos los elementos con la clase y los convierte en Summernote
    $('.summernote-editor').summernote(summernoteOptions);

})(jQuery);