@extends('adminlte::master')

@section('adminlte_css')
    @stack('css')
    @yield('css')
@stop

@section('body_class', 'muvh-app')

@section('body')
    @php
        $authUser = auth()->user();
        $userInitials = 'U';
        if ($authUser && !empty($authUser->name)) {
            $parts = preg_split('/\s+/', trim($authUser->name));
            $userInitials = mb_strtoupper(mb_substr($parts[0] ?? 'U', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
        }
    @endphp

    <div class="muvh-shell">
        <header class="muvh-navbar">
            <div class="muvh-navbar-inner">
                <div style="display:flex; align-items:center; gap:24px;">
                    <a href="{{ url(config('adminlte.dashboard_url', 'home')) }}" class="muvh-brand">
                        <span class="muvh-brand-mark">
                            <i class="fa fa-building-o"></i>
                        </span>
                        <span class="muvh-brand-text">
                            <span class="muvh-brand-title">Tablero MUVH</span>
                            <span class="muvh-brand-sub">Seguimiento Gerencial de Obras</span>
                        </span>
                    </a>

                    <ul class="muvh-nav-links">
                        @each('adminlte::partials.menu-item-top-nav', $adminlte->menu(), 'item')
                    </ul>
                </div>

                <div class="muvh-nav-right">
                    @if($authUser)
                        <div class="muvh-user-pill" title="{{ $authUser->email }}">
                            <span class="muvh-user-avatar">{{ $userInitials }}</span>
                            <span class="muvh-user-name">{{ $authUser->name }}</span>
                        </div>
                    @endif

                    @if(config('adminlte.logout_method') == 'GET')
                        <a href="{{ url(config('adminlte.logout_url', 'logout')) }}" class="muvh-btn-logout">
                            <i class="fa fa-sign-out"></i>
                            <span>{{ trans('adminlte::adminlte.log_out') }}</span>
                        </a>
                    @else
                        <a href="#"
                           class="muvh-btn-logout"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fa fa-sign-out"></i>
                            <span>{{ trans('adminlte::adminlte.log_out') }}</span>
                        </a>
                        <form id="logout-form" action="{{ url(config('adminlte.logout_url', 'logout')) }}" method="POST" style="display: none;">
                            @if(config('adminlte.logout_method'))
                                {{ method_field(config('adminlte.logout_method')) }}
                            @endif
                            {{ csrf_field() }}
                        </form>
                    @endif
                </div>
            </div>
        </header>

        <main class="muvh-main">
            @yield('content_header')
            @yield('content')
        </main>

        <footer class="muvh-footer">
            <div class="muvh-footer-inner">
                <span><strong>MUVH</strong> — Ministerio de Urbanismo, Vivienda y Hábitat</span>
                <span>Tablero Gerencial de Proyectos</span>
            </div>
        </footer>
    </div>
@stop

@section('adminlte_js')
    @stack('js')
    @yield('js')
@stop
