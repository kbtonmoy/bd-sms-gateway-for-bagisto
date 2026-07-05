{{-- Styles the SMS Gateway cards on the admin "Configure" screen. Shipped as an
     injected data-URI background so it matches the native 60x60 settings icons
     without depending on the Admin theme's Vite build. --}}
<style>
    .config-icon-textify {
        display: inline-block;
        flex-shrink: 0;
        width: 60px;
        height: 60px;
        background-image: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjNGI1NTYzIiBzdHJva2Utd2lkdGg9IjEuNSIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIj48cGF0aCBkPSJNMjEgMTEuNWE4LjM4IDguMzggMCAwIDEtLjkgMy44IDguNSA4LjUgMCAwIDEtNy42IDQuNyA4LjM4IDguMzggMCAwIDEtMy44LS45TDMgMjFsMS45LTUuN2E4LjM4IDguMzggMCAwIDEtLjktMy44IDguNSA4LjUgMCAwIDEgNC43LTcuNiA4LjM4IDguMzggMCAwIDEgMy44LS45aC41YTguNDggOC40OCAwIDAgMSA4IDh2LjV6Ii8+PHBhdGggZD0iTTggOS44aDhNOCAxMy4zaDUiLz48L3N2Zz4=");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 46px 46px;
    }

    html.dark .config-icon-textify {
        filter: invert(1);
    }
</style>
