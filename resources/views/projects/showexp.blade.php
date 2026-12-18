@extends('adminlte::page')

@section('content')
@php
    $expRaw = (string) ($expediente->NroExp ?? '');
    $expFmt = strlen($expRaw) > 2 ? (substr($expRaw, 0, -2) . '-' . substr($expRaw, -2)) : $expRaw;
    $expSerie = $expediente->NroExpS ?? '';
    $historialCount = is_countable($historial) ? count($historial) : 0;

    $indexParams = [
        'progid'   => $progid,
        'dptoid'   => $dptoid,
        'estadoid' => $estadoid,
        'page'     => $page,
        'idtipo'   => '1',
        'proyname' => $proyname,
        'satname'  => $satname,
    ];

    $projectParams = array_merge($indexParams, [
        'id'           => $proy,
        'idexp'        => $expRaw,
        'adminid'      => $adminid,
        'metaid'       => $metaid,
        'porcentajeid' => $porcentajeid,
    ]);
@endphp

<!-- Page Header -->
<div class="muvh-page-header">
    <div>
        <div class="muvh-breadcrumb">
            <a href="{!! action('HomeController@index', $indexParams) !!}">
                <i class="fa fa-home"></i> Proyectos
            </a>
            <span class="muvh-breadcrumb-sep">/</span>
            <a href="{!! action('HomeController@show', $projectParams) !!}">Proyecto</a>
            <span class="muvh-breadcrumb-sep">/</span>
            <span>Expediente {{ $expFmt }}</span>
        </div>
        <h1 class="muvh-page-title">
            Expediente N° {{ $expFmt }}
            @if($expSerie !== '')
                <span class="muvh-pill blue" style="vertical-align:middle; margin-left:8px; font-size:13px;">
                    Serie {{ $expSerie }}
                </span>
            @endif
        </h1>
        <p class="muvh-page-subtitle">Trazabilidad completa de movimientos y dependencias del expediente.</p>
    </div>

    <div class="muvh-header-actions">
        @if($expediente)
            <a href="{!! action('HomeController@csvhistorial', ['NroExpS' => $expediente->NroExpS, 'idexp' => $expediente->NroExp]) !!}"
               class="muvh-btn muvh-btn-success">
                <i class="fa fa-file-excel-o"></i>
                <span>Exportar Historial</span>
            </a>
        @endif
        <a href="{!! action('HomeController@show', $projectParams) !!}" class="muvh-btn muvh-btn-secondary">
            <i class="fa fa-arrow-left"></i>
            <span>Volver al Proyecto</span>
        </a>
    </div>
</div>

<!-- Expediente Metadata Card -->
@if($expediente)
    <div class="muvh-card">
        <div class="muvh-card-header">
            <h2 class="muvh-card-title">
                <i class="fa fa-file-text-o"></i>
                <span>Datos del Expediente</span>
            </h2>
            <span class="muvh-pill neutral tabular-nums">
                <i class="fa fa-calendar-o"></i>
                {{ $expediente->NroExpFch ? date('d/m/Y H:i', strtotime($expediente->NroExpFch)) : '—' }}
            </span>
        </div>
        <div class="muvh-card-body">
            <div class="muvh-meta-list" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
                <div class="muvh-meta-item">
                    <div class="muvh-meta-label"><i class="fa fa-user-o"></i> Solicitante</div>
                    <div class="muvh-meta-value">{{ $expediente->NroExpsol ?: '—' }}</div>
                </div>

                <div class="muvh-meta-item">
                    <div class="muvh-meta-label"><i class="fa fa-check-square-o"></i> Recibido por</div>
                    <div class="muvh-meta-value">{{ $expediente->NUsuNombre ?: '—' }}</div>
                </div>

                <div class="muvh-meta-item">
                    <div class="muvh-meta-label"><i class="fa fa-tag"></i> Tipo de Expediente</div>
                    <div class="muvh-meta-value">{{ $expediente->TexCod ? ($expediente->tiposol->TexDes ?? '—') : '—' }}</div>
                </div>

                <div class="muvh-meta-item full">
                    <div class="muvh-meta-label"><i class="fa fa-align-left"></i> Solicitud / Concepto</div>
                    <div class="muvh-meta-value" style="font-weight:500;">{{ $expediente->NroExpCon ?: '—' }}</div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="muvh-card">
        <div class="muvh-empty-state">
            <i class="fa fa-folder-open-o"></i>
            <div style="font-weight:700; color:var(--muvh-text); margin-bottom:4px;">Expediente no encontrado</div>
            <div>No se encontraron datos de cabecera para este expediente.</div>
        </div>
    </div>
@endif

<!-- Historial & Timeline Tabs -->
<div class="muvh-card">
    <ul class="muvh-tabs">
        <li class="active">
            <a href="#activity" data-toggle="tab">
                <i class="fa fa-table"></i>
                <span>Historial del Expediente</span>
                <span class="muvh-tab-count tabular-nums">{{ $historialCount }}</span>
            </a>
        </li>
        <li>
            <a href="#timeline" data-toggle="tab">
                <i class="fa fa-clock-o"></i>
                <span>Línea de Tiempo</span>
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="active tab-pane" id="activity">
            @include('projects.tabs.historial')
        </div>
        <div class="tab-pane" id="timeline" style="padding:20px;">
            @include('projects.tabs.timeline')
        </div>
    </div>
</div>
@endsection

@section('javascript')
@stop
