@if($paginator->hasPages())

    <div class="pagination-wrapper">

        <p class="muted">

            Menampilkan
            {{ $paginator->firstItem() }}
            -
            {{ $paginator->lastItem() }}

            dari
            {{ $paginator->total() }}
            data.

        </p>

        <div class="action-group">

            @if($paginator->onFirstPage())

                <span class="btn btn-outline btn-small disabled-button">
                    Sebelumnya
                </span>

            @else

                <a href="{{ $paginator->previousPageUrl() }}"
                   class="btn btn-outline btn-small">
                    Sebelumnya
                </a>

            @endif

            <span class="page-number">

                {{ $paginator->currentPage() }}
                /
                {{ $paginator->lastPage() }}

            </span>

            @if($paginator->hasMorePages())

                <a href="{{ $paginator->nextPageUrl() }}"
                   class="btn btn-outline btn-small">
                    Selanjutnya
                </a>

            @else

                <span class="btn btn-outline btn-small disabled-button">
                    Selanjutnya
                </span>

            @endif

        </div>

    </div>

@endif
