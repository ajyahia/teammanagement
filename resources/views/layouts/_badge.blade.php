@if(($n ?? 0) > 0)
    <b class="nav-badge">{{ $n > 99 ? '99+' : $n }}</b>
@endif
