
@if ($paginator->hasPages())
    <nav class="admin-pagination-inner" dir="rtl">

        {{-- تعداد نتایج --}}
        <div class="admin-pagination-info">
            نمایش
            {{ $paginator->firstItem() }}
            تا
            {{ $paginator->lastItem() }}
            از
            {{ $paginator->total() }}
            مورد
        </div>

        {{-- صفحه‌بندی --}}
        <ul class="pagination">

            {{-- قبلی --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">&lt;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}">&lt;</a>
                </li>
            @endif

            {{-- شماره صفحات --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- بعدی --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}">&gt;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">&gt;</span>
                </li>
            @endif

        </ul>
    </nav>
@endif
