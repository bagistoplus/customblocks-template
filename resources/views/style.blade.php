{{-- blade-formatter-disable --}}
    {{
        Vite::useHotFile('vendor/customblocks/customblocks.hot')
            ->useBuildDirectory('vendor/customblocks')
            ->withEntryPoints(['resources/assets/css/index.css'])
    }}
{{-- blade-formatter-enable --}}
