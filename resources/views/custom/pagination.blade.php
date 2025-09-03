@if ($paginator->hasPages())
    <nav aria-label="Navigation des pages">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Results info -->
            <div class="text-muted">
                <small>
                    Affichage de {{ $paginator->firstItem() }} à {{ $paginator->lastItem() }} 
                    sur {{ $paginator->total() }} résultats
                </small>
            </div>

            <!-- Pagination links -->
            <ul class="pagination pagination-sm mb-0">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link rounded-start border-0 bg-light text-muted">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link rounded-start border-0 bg-white text-primary" 
                           href="{{ $paginator->previousPageUrl() }}" 
                           rel="prev">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled">
                            <span class="page-link border-0 bg-light text-muted">{{ $element }}</span>
                        </li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active">
                                    <span class="page-link border-0 bg-primary text-white fw-semibold">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link border-0 bg-white text-primary fw-semibold" 
                                       href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link rounded-end border-0 bg-white text-primary" 
                           href="{{ $paginator->nextPageUrl() }}" 
                           rel="next">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link rounded-end border-0 bg-light text-muted">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>

    <style>
        .pagination .page-link {
            padding: 0.5rem 0.75rem;
            margin: 0 2px;
            border-radius: 8px !important;
            transition: all 0.2s ease;
            font-size: 0.875rem;
            min-width: 40px;
            text-align: center;
        }

        .pagination .page-link:hover {
            background-color: #f8f9fa !important;
            border-color: transparent !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .pagination .page-item.active .page-link {
            background-color: #0d6efd !important;
            border-color: transparent !important;
            box-shadow: 0 2px 8px rgba(13, 110, 253, 0.3);
        }

        .pagination .page-item.disabled .page-link {
            background-color: #f8f9fa !important;
            border-color: transparent !important;
        }

        .pagination .page-link:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
    </style>
@endif
