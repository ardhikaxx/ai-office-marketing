<style type="text/tailwindcss">
    @theme {
        --font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
        --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, monospace;

        --color-charcoal-brown-50: #f3f3f1;
        --color-charcoal-brown-100: #e7e7e4;
        --color-charcoal-brown-200: #d0d0c8;
        --color-charcoal-brown-300: #b8b8ad;
        --color-charcoal-brown-400: #a0a092;
        --color-charcoal-brown-500: #888877;
        --color-charcoal-brown-600: #6d6d5f;
        --color-charcoal-brown-700: #525247;
        --color-charcoal-brown-800: #37372f;
        --color-charcoal-brown-900: #1b1b18;
        --color-charcoal-brown-950: #131311;

        --color-pearl-beige-50: #f6f6ee;
        --color-pearl-beige-100: #ededde;
        --color-pearl-beige-200: #dcdcbc;
        --color-pearl-beige-300: #caca9b;
        --color-pearl-beige-400: #b9b979;
        --color-pearl-beige-500: #a7a758;
        --color-pearl-beige-600: #868646;
        --color-pearl-beige-700: #646435;
        --color-pearl-beige-800: #434323;
        --color-pearl-beige-900: #212112;
        --color-pearl-beige-950: #17170c;

        --color-dark-khaki-50: #f5f4f0;
        --color-dark-khaki-100: #ebe8e0;
        --color-dark-khaki-200: #d6d1c2;
        --color-dark-khaki-300: #c2baa3;
        --color-dark-khaki-400: #ada385;
        --color-dark-khaki-500: #998c66;
        --color-dark-khaki-600: #7a7052;
        --color-dark-khaki-700: #5c543d;
        --color-dark-khaki-800: #3d3829;
        --color-dark-khaki-900: #1f1c14;
        --color-dark-khaki-950: #15140e;

        --color-grey-olive-50: #f3f3f1;
        --color-grey-olive-100: #e8e7e3;
        --color-grey-olive-200: #d0cfc8;
        --color-grey-olive-300: #b9b7ac;
        --color-grey-olive-400: #a19f91;
        --color-grey-olive-500: #8a8775;
        --color-grey-olive-600: #6e6c5e;
        --color-grey-olive-700: #535146;
        --color-grey-olive-800: #37362f;
        --color-grey-olive-900: #1c1b17;
        --color-grey-olive-950: #131310;

        --color-spicy-paprika-50: #fceee9;
        --color-spicy-paprika-100: #f9ddd2;
        --color-spicy-paprika-200: #f3bba5;
        --color-spicy-paprika-300: #ed9978;
        --color-spicy-paprika-400: #e7774b;
        --color-spicy-paprika-500: #e0561f;
        --color-spicy-paprika-600: #b44418;
        --color-spicy-paprika-700: #873312;
        --color-spicy-paprika-800: #5a220c;
        --color-spicy-paprika-900: #2d1106;
        --color-spicy-paprika-950: #1f0c04;
    }
</style>
<style>
    :root {
        --color-charcoal-brown-50: #f3f3f1;
        --color-charcoal-brown-100: #e7e7e4;
        --color-charcoal-brown-200: #d0d0c8;
        --color-charcoal-brown-300: #b8b8ad;
        --color-charcoal-brown-400: #a0a092;
        --color-charcoal-brown-500: #888877;
        --color-charcoal-brown-600: #6d6d5f;
        --color-charcoal-brown-700: #525247;
        --color-charcoal-brown-800: #37372f;
        --color-charcoal-brown-900: #1b1b18;
        --color-charcoal-brown-950: #131311;

        --color-pearl-beige-50: #f6f6ee;
        --color-pearl-beige-100: #ededde;
        --color-pearl-beige-200: #dcdcbc;
        --color-pearl-beige-300: #caca9b;
        --color-pearl-beige-400: #b9b979;
        --color-pearl-beige-500: #a7a758;
        --color-pearl-beige-600: #868646;
        --color-pearl-beige-700: #646435;
        --color-pearl-beige-800: #434323;
        --color-pearl-beige-900: #212112;
        --color-pearl-beige-950: #17170c;

        --color-dark-khaki-50: #f5f4f0;
        --color-dark-khaki-100: #ebe8e0;
        --color-dark-khaki-200: #d6d1c2;
        --color-dark-khaki-300: #c2baa3;
        --color-dark-khaki-400: #ada385;
        --color-dark-khaki-500: #998c66;
        --color-dark-khaki-600: #7a7052;
        --color-dark-khaki-700: #5c543d;
        --color-dark-khaki-800: #3d3829;
        --color-dark-khaki-900: #1f1c14;
        --color-dark-khaki-950: #15140e;

        --color-grey-olive-50: #f3f3f1;
        --color-grey-olive-100: #e8e7e3;
        --color-grey-olive-200: #d0cfc8;
        --color-grey-olive-300: #b9b7ac;
        --color-grey-olive-400: #a19f91;
        --color-grey-olive-500: #8a8775;
        --color-grey-olive-600: #6e6c5e;
        --color-grey-olive-700: #535146;
        --color-grey-olive-800: #37362f;
        --color-grey-olive-900: #1c1b17;
        --color-grey-olive-950: #131310;

        --color-spicy-paprika-50: #fceee9;
        --color-spicy-paprika-100: #f9ddd2;
        --color-spicy-paprika-200: #f3bba5;
        --color-spicy-paprika-300: #ed9978;
        --color-spicy-paprika-400: #e7774b;
        --color-spicy-paprika-500: #e0561f;
        --color-spicy-paprika-600: #b44418;
        --color-spicy-paprika-700: #873312;
        --color-spicy-paprika-800: #5a220c;
        --color-spicy-paprika-900: #2d1106;
        --color-spicy-paprika-950: #1f0c04;
    }

    html.dark {
        color-scheme: dark;
    }

    html.dark input,
    html.dark textarea,
    html.dark select {
        caret-color: var(--color-spicy-paprika-400);
        accent-color: var(--color-spicy-paprika-500);
    }

    html.dark select option {
        background-color: var(--color-charcoal-brown-900);
        color: var(--color-charcoal-brown-50);
    }

    html.dark :focus-visible {
        outline: 2px solid var(--color-spicy-paprika-400);
        outline-offset: 2px;
    }

    html.dark input:focus-visible,
    html.dark textarea:focus-visible,
    html.dark select:focus-visible {
        outline: none;
        box-shadow: 0 0 0 2px color-mix(in srgb, var(--color-spicy-paprika-500) 35%, transparent);
    }
</style>
