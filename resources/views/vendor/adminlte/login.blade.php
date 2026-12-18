@extends('adminlte::master')

@section('adminlte_css')
    @yield('css')
@stop

@section('body_class', 'muvh-auth-body')

@section('body')
    <div class="muvh-auth-layout">
        <section class="muvh-auth-hero">
            <div class="muvh-brand">
                <span class="muvh-brand-mark">
                    <i class="fa fa-building-o"></i>
                </span>
                <span class="muvh-brand-text">
                    <span class="muvh-brand-title">Tablero MUVH</span>
                    <span class="muvh-brand-sub">Ministerio de Urbanismo, Vivienda y Hábitat</span>
                </span>
            </div>

            <div>
                <span class="muvh-auth-badge">
                    <i class="fa fa-line-chart"></i> Gestión Ejecutiva
                </span>
                <h1>Seguimiento integral de obras y expedientes</h1>
                <p>
                    Monitoreá el avance físico de proyectos habitacionales, consultá el historial de expedientes
                    y exportá reportes gerenciales en tiempo real.
                </p>

                <div class="muvh-auth-features">
                    <div class="muvh-auth-feature">
                        <i class="fa fa-filter"></i>
                        <span>Filtros combinados por programa y departamento</span>
                    </div>
                    <div class="muvh-auth-feature">
                        <i class="fa fa-map-marker"></i>
                        <span>Geolocalización de proyectos habitacionales</span>
                    </div>
                    <div class="muvh-auth-feature">
                        <i class="fa fa-folder-open-o"></i>
                        <span>Trazabilidad completa de expedientes</span>
                    </div>
                    <div class="muvh-auth-feature">
                        <i class="fa fa-file-excel-o"></i>
                        <span>Exportación directa a Excel (.xlsx)</span>
                    </div>
                </div>
            </div>

            <div style="font-size:12.5px; color:#94a3b8;">
                República del Paraguay · Tablero Gerencial MUVH
            </div>
        </section>

        <section class="muvh-auth-panel">
            <div class="muvh-auth-card">
                <h2>Iniciar sesión</h2>
                <p class="muvh-auth-desc">Ingresá tus credenciales institucionales para acceder al tablero.</p>

                <form action="{{ url(config('adminlte.login_url', 'login')) }}" method="post">
                    {!! csrf_field() !!}

                    <div class="muvh-input-group {{ $errors->has('email') ? 'has-error' : '' }}">
                        <label for="email">{{ trans('adminlte::adminlte.email') }}</label>
                        <div class="muvh-input-wrap">
                            <i class="fa fa-envelope-o muvh-input-icon"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   placeholder="usuario@muvh.gov.py" required autofocus>
                        </div>
                        @if ($errors->has('email'))
                            <span class="muvh-error-text">{{ $errors->first('email') }}</span>
                        @endif
                    </div>

                    <div class="muvh-input-group {{ $errors->has('password') ? 'has-error' : '' }}">
                        <label for="password">{{ trans('adminlte::adminlte.password') }}</label>
                        <div class="muvh-input-wrap">
                            <i class="fa fa-lock muvh-input-icon"></i>
                            <input id="password" type="password" name="password"
                                   placeholder="••••••••" required>
                        </div>
                        @if ($errors->has('password'))
                            <span class="muvh-error-text">{{ $errors->first('password') }}</span>
                        @endif
                    </div>

                    <div class="muvh-remember-row">
                        <label>
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>{{ trans('adminlte::adminlte.remember_me') }}</span>
                        </label>
                    </div>

                    <button type="submit" class="muvh-btn muvh-btn-primary muvh-btn-auth">
                        <i class="fa fa-sign-in"></i>
                        <span>{{ trans('adminlte::adminlte.sign_in') }}</span>
                    </button>
                </form>
            </div>
        </section>
    </div>
@stop

@section('adminlte_js')
    @yield('js')
@stop
