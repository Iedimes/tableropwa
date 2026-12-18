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
                    <i class="fa fa-user-plus"></i> Registro de Acceso
                </span>
                <h1>Creá tu cuenta en el Tablero Gerencial</h1>
                <p>
                    Registrate con tu correo para consultar el avance de obras, expedientes y reportes
                    del Ministerio de Urbanismo, Vivienda y Hábitat.
                </p>
            </div>

            <div style="font-size:12.5px; color:#94a3b8;">
                República del Paraguay · Tablero Gerencial MUVH
            </div>
        </section>

        <section class="muvh-auth-panel">
            <div class="muvh-auth-card">
                <h2>Crear cuenta</h2>
                <p class="muvh-auth-desc">{{ trans('adminlte::adminlte.register_message') }}</p>

                <form action="{{ url(config('adminlte.register_url', 'register')) }}" method="post">
                    {!! csrf_field() !!}

                    <div class="muvh-input-group {{ $errors->has('name') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('adminlte::adminlte.full_name') }}</label>
                        <div class="muvh-input-wrap">
                            <i class="fa fa-user-o muvh-input-icon"></i>
                            <input id="name" type="text" name="name" value="{{ old('name') }}"
                                   placeholder="Nombre y apellido" required autofocus>
                        </div>
                        @if ($errors->has('name'))
                            <span class="muvh-error-text">{{ $errors->first('name') }}</span>
                        @endif
                    </div>

                    <div class="muvh-input-group {{ $errors->has('email') ? 'has-error' : '' }}">
                        <label for="email">{{ trans('adminlte::adminlte.email') }}</label>
                        <div class="muvh-input-wrap">
                            <i class="fa fa-envelope-o muvh-input-icon"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   placeholder="usuario@muvh.gov.py" required>
                        </div>
                        @if ($errors->has('email'))
                            <span class="muvh-error-text">{{ $errors->first('email') }}</span>
                        @endif
                    </div>

                    <div class="muvh-input-group {{ $errors->has('password') ? 'has-error' : '' }}">
                        <label for="password">{{ trans('adminlte::adminlte.password') }}</label>
                        <div class="muvh-input-wrap">
                            <i class="fa fa-lock muvh-input-icon"></i>
                            <input id="password" type="password" name="password" placeholder="Mínimo 8 caracteres" required>
                        </div>
                        @if ($errors->has('password'))
                            <span class="muvh-error-text">{{ $errors->first('password') }}</span>
                        @endif
                    </div>

                    <div class="muvh-input-group {{ $errors->has('password_confirmation') ? 'has-error' : '' }}">
                        <label for="password_confirmation">{{ trans('adminlte::adminlte.retype_password') }}</label>
                        <div class="muvh-input-wrap">
                            <i class="fa fa-check-circle-o muvh-input-icon"></i>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   placeholder="Repetí tu contraseña" required>
                        </div>
                        @if ($errors->has('password_confirmation'))
                            <span class="muvh-error-text">{{ $errors->first('password_confirmation') }}</span>
                        @endif
                    </div>

                    <button type="submit" class="muvh-btn muvh-btn-primary muvh-btn-auth">
                        <i class="fa fa-user-plus"></i>
                        <span>{{ trans('adminlte::adminlte.register') }}</span>
                    </button>
                </form>

                <div style="margin-top:18px; text-align:center; font-size:13px;">
                    <a href="{{ url(config('adminlte.login_url', 'login')) }}" style="color:var(--muvh-primary); font-weight:600;">
                        {{ trans('adminlte::adminlte.i_already_have_a_membership') }}
                    </a>
                </div>
            </div>
        </section>
    </div>
@stop

@section('adminlte_js')
    @yield('js')
@stop
