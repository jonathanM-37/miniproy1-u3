@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navegación de páginas" class="pagination-wrapper" style="display: flex; flex-direction: column; align-items: center; gap: 1rem; margin-top: 2rem;">
        
        <!-- Información de Resultados -->
        <div class="pagination-info" style="font-size: 0.9rem; color: var(--text-muted);">
            Mostrando 
            <span style="font-weight: 700; color: var(--text-main);">{{ $paginator->firstItem() }}</span> 
            a 
            <span style="font-weight: 700; color: var(--text-main);">{{ $paginator->lastItem() }}</span> 
            de 
            <span style="font-weight: 700; color: var(--text-main);">{{ $paginator->total() }}</span> 
            resultados
        </div>

        <!-- Botones de Navegación -->
        <ul class="pagination-list" style="display: flex; list-style: none; padding: 0; margin: 0; gap: 0.35rem; align-items: center; flex-wrap: wrap; justify-content: center;">
            {{-- Botón Anterior --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" style="opacity: 0.5;">
                    <span class="page-btn disabled" style="display: inline-flex; align-items: center; padding: 0.5rem 0.85rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-muted); font-size: 0.85rem; cursor: not-allowed;">
                        &laquo; Anterior
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="page-btn" style="display: inline-flex; align-items: center; padding: 0.5rem 0.85rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-main); font-size: 0.85rem; text-decoration: none; font-weight: 600; transition: all 0.2s;">
                        &laquo; Anterior
                    </a>
                </li>
            @endif

            {{-- Elementos de Página --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-btn" style="padding: 0.5rem 0.75rem; color: var(--text-muted); font-size: 0.85rem;">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array De Páginas --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-btn active" style="display: inline-flex; align-items: center; justify-content: center; min-width: 2.25rem; height: 2.25rem; padding: 0 0.5rem; border-radius: var(--radius-sm); border: 1px solid var(--primary); background: var(--primary); color: white; font-size: 0.85rem; font-weight: 700;">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $url }}" class="page-btn" style="display: inline-flex; align-items: center; justify-content: center; min-width: 2.25rem; height: 2.25rem; padding: 0 0.5rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-main); font-size: 0.85rem; text-decoration: none; font-weight: 600; transition: all 0.2s;">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Botón Siguiente --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="page-btn" style="display: inline-flex; align-items: center; padding: 0.5rem 0.85rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-main); font-size: 0.85rem; text-decoration: none; font-weight: 600; transition: all 0.2s;">
                        Siguiente &raquo;
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" style="opacity: 0.5;">
                    <span class="page-btn disabled" style="display: inline-flex; align-items: center; padding: 0.5rem 0.85rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-muted); font-size: 0.85rem; cursor: not-allowed;">
                        Siguiente &raquo;
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
