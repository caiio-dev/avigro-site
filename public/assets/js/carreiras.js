document.addEventListener('DOMContentLoaded', function () {

    /* ========================================
       CONFIGURAÇÕES
    ======================================== */

    const MAX_FILE_SIZE = 5 * 1024 * 1024;

    const EXTENSOES_PERMITIDAS = [
        'pdf',
        'doc',
        'docx'
    ];


    /* ========================================
       FORMATA TAMANHO
    ======================================== */

    function formatarTamanho(bytes) {

        if (bytes < 1024) {
            return bytes + ' bytes';
        }

        if (bytes < 1024 * 1024) {

            return (
                bytes / 1024
            ).toFixed(1) + ' KB';
        }

        return (
            bytes / (1024 * 1024)
        ).toFixed(2) + ' MB';
    }


    /* ========================================
       PEGA EXTENSÃO
    ======================================== */

    function obterExtensao(nomeArquivo) {

        const partes =
            nomeArquivo
                .toLowerCase()
                .split('.');

        if (partes.length < 2) {
            return '';
        }

        return partes.pop();
    }


    /* ========================================
       CONFIGURA UM INPUT
    ======================================== */

    function configurarUpload(input) {

        if (!input) {
            return;
        }


        /*
         * Localiza o label visual associado
         * ao input através do atributo "for".
         */

        const label =
            document.querySelector(
                '.file-upload[for="' +
                input.id +
                '"]'
            );


        if (!label) {
            return;
        }


        const icone =
            label.querySelector('i');

        const titulo =
            label.querySelector('strong');

        const descricao =
            label.querySelector('span');


        if (
            !titulo
            || !descricao
        ) {
            return;
        }


        /*
         * Guarda o conteúdo original para
         * permitir voltar ao estado inicial.
         */

        const tituloOriginal =
            titulo.textContent.trim();

        const descricaoOriginal =
            descricao.textContent.trim();

        const classeIconeOriginal =
            icone
                ? icone.className
                : '';


        /* ========================================
           ALTERAÇÃO DO ARQUIVO
        ======================================== */

        input.addEventListener(
            'change',
            function () {

                const arquivo =
                    input.files
                    && input.files.length > 0
                        ? input.files[0]
                        : null;


                /* ========================================
                   NENHUM ARQUIVO
                ======================================== */

                if (!arquivo) {

                    label.classList.remove(
                        'file-upload-selected',
                        'file-upload-error'
                    );

                    titulo.textContent =
                        tituloOriginal;

                    descricao.textContent =
                        descricaoOriginal;


                    if (icone) {
                        icone.className =
                            classeIconeOriginal;
                    }

                    return;
                }


                const extensao =
                    obterExtensao(
                        arquivo.name
                    );


                /* ========================================
                   EXTENSÃO INVÁLIDA
                ======================================== */

                if (
                    !EXTENSOES_PERMITIDAS.includes(
                        extensao
                    )
                ) {

                    input.value = '';

                    label.classList.remove(
                        'file-upload-selected'
                    );

                    label.classList.add(
                        'file-upload-error'
                    );


                    titulo.textContent =
                        'Formato de arquivo não permitido';


                    descricao.textContent =
                        'Selecione um arquivo PDF, DOC ou DOCX.';


                    if (icone) {

                        icone.className =
                            'fa-solid fa-circle-exclamation';
                    }

                    return;
                }


                /* ========================================
                   ARQUIVO MAIOR QUE 5 MB
                ======================================== */

                if (
                    arquivo.size
                    > MAX_FILE_SIZE
                ) {

                    input.value = '';

                    label.classList.remove(
                        'file-upload-selected'
                    );

                    label.classList.add(
                        'file-upload-error'
                    );


                    titulo.textContent =
                        'Arquivo muito grande';


                    descricao.textContent =
                        'O currículo deve ter no máximo 5 MB.';


                    if (icone) {

                        icone.className =
                            'fa-solid fa-circle-exclamation';
                    }

                    return;
                }


                /* ========================================
                   ARQUIVO SELECIONADO
                ======================================== */

                label.classList.remove(
                    'file-upload-error'
                );

                label.classList.add(
                    'file-upload-selected'
                );


                titulo.textContent =
                    arquivo.name;


                descricao.textContent =
                    'Arquivo selecionado • '
                    + formatarTamanho(
                        arquivo.size
                    );


                if (icone) {

                    icone.className =
                        'fa-solid fa-circle-check';
                }

            }
        );
    }


    /* ========================================
       BANCO DE TALENTOS
    ======================================== */

    configurarUpload(
        document.getElementById(
            'curriculo'
        )
    );


    /* ========================================
       CANDIDATURA PARA VAGA
    ======================================== */

    configurarUpload(
        document.getElementById(
            'candidatura_curriculo'
        )
    );

});