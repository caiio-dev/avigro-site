document.addEventListener('DOMContentLoaded', function () {

    const sections = document.querySelectorAll('.privacy-section');

    if (!sections.length) {
        return;
    }


    /*
     * Só ativa o efeito de scroll
     * depois que o JavaScript realmente carregou.
     */
    document.documentElement.classList.add(
        'privacy-effects-ready'
    );


    /*
     * Caso o navegador não suporte IntersectionObserver,
     * exibe tudo normalmente.
     */
    if (!('IntersectionObserver' in window)) {

        sections.forEach(function (section) {
            section.classList.add('privacy-visible');
        });

        return;
    }


    const observer = new IntersectionObserver(

        function (entries) {

            entries.forEach(function (entry) {

                if (!entry.isIntersecting) {
                    return;
                }

                const section = entry.target;

                section.classList.add(
                    'privacy-visible'
                );

                observer.unobserve(section);

            });

        },

        {
            threshold: 0.10,
            rootMargin: '0px 0px -40px 0px'
        }

    );


    sections.forEach(function (section, index) {

        /*
         * Pequeno atraso entre os cards.
         */
        section.style.transitionDelay =
            `${Math.min(index * 60, 180)}ms`;

        observer.observe(section);

    });

});